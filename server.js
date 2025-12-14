const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');
const path = require('path');
const sqlite3 = require('sqlite3').verbose();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));
app.use(express.static('public'));

// Database setup
const db = new sqlite3.Database(':memory:', (err) => {
  if (err) {
    console.error('Database connection error:', err);
  } else {
    console.log('Connected to SQLite database');
    initializeDatabase();
  }
});

function initializeDatabase() {
  db.serialize(() => {
    // Create rides table
    db.run(`
      CREATE TABLE IF NOT EXISTS rides (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        passenger_id TEXT NOT NULL,
        pickup_lat REAL NOT NULL,
        pickup_lng REAL NOT NULL,
        dropoff_lat REAL NOT NULL,
        dropoff_lng REAL NOT NULL,
        vehicle_type TEXT NOT NULL,
        status TEXT DEFAULT 'pending',
        estimated_fare REAL NOT NULL,
        scheduled_time TEXT NOT NULL,
        driver_id TEXT,
        driver_name TEXT,
        driver_phone TEXT,
        driver_lat REAL,
        driver_lng REAL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Create passengers table
    db.run(`
      CREATE TABLE IF NOT EXISTS passengers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id TEXT UNIQUE NOT NULL,
        name TEXT NOT NULL,
        phone TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    console.log('Database tables created');
  });
}

// Helper functions
function calculateDistance(lat1, lng1, lat2, lng2) {
  const R = 6371; // Earth's radius in km
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLng = (lng2 - lng1) * Math.PI / 180;
  const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLng / 2) * Math.sin(dLng / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

function estimateFare(distance) {
  const baseFare = 2.5;
  const perKmRate = 1.5;
  return Math.round((baseFare + (distance * perKmRate)) * 100) / 100;
}

function generateMockDriver() {
  const drivers = [
    { name: 'John Smith', phone: '555-0101' },
    { name: 'Maria Garcia', phone: '555-0102' },
    { name: 'Ahmed Hassan', phone: '555-0103' },
    { name: 'Sarah Johnson', phone: '555-0104' }
  ];
  return drivers[Math.floor(Math.random() * drivers.length)];
}

// Routes

// Get passenger rides
app.get('/api/rides', (req, res) => {
  const passengerId = req.query.passenger_id || 'passenger_1';
  db.all('SELECT * FROM rides WHERE passenger_id = ? ORDER BY created_at DESC', [passengerId], (err, rows) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    res.json(rows || []);
  });
});

// Get single ride details
app.get('/api/rides/:id', (req, res) => {
  const rideId = req.params.id;
  db.get('SELECT * FROM rides WHERE id = ?', [rideId], (err, row) => {
    if (err) {
      return res.status(500).json({ error: 'Database error' });
    }
    if (!row) {
      return res.status(404).json({ error: 'Ride not found' });
    }
    res.json(row);
  });
});

// Create a new ride
app.post('/api/rides', (req, res) => {
  const {
    passenger_id = 'passenger_1',
    pickup_lat,
    pickup_lng,
    dropoff_lat,
    dropoff_lng,
    vehicle_type,
    scheduled_time
  } = req.body;

  // Validation
  if (!pickup_lat || !pickup_lng || !dropoff_lat || !dropoff_lng || !vehicle_type || !scheduled_time) {
    return res.status(400).json({ error: 'Missing required fields' });
  }

  const distance = calculateDistance(pickup_lat, pickup_lng, dropoff_lat, dropoff_lng);
  const estimatedFare = estimateFare(distance);
  const driver = generateMockDriver();

  db.run(
    `INSERT INTO rides (
      passenger_id, pickup_lat, pickup_lng, dropoff_lat, dropoff_lng,
      vehicle_type, status, estimated_fare, scheduled_time,
      driver_id, driver_name, driver_phone,
      driver_lat, driver_lng
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
    [
      passenger_id,
      pickup_lat,
      pickup_lng,
      dropoff_lat,
      dropoff_lng,
      vehicle_type,
      'pending',
      estimatedFare,
      scheduled_time,
      `driver_${Math.random().toString(36).substr(2, 9)}`,
      driver.name,
      driver.phone,
      pickup_lat + (Math.random() - 0.5) * 0.05,
      pickup_lng + (Math.random() - 0.5) * 0.05
    ],
    function(err) {
      if (err) {
        return res.status(500).json({ error: 'Failed to create ride' });
      }
      db.get('SELECT * FROM rides WHERE id = ?', [this.lastID], (err, row) => {
        if (err) {
          return res.status(500).json({ error: 'Database error' });
        }
        res.status(201).json(row);
      });
    }
  );
});

// Update ride status and driver location
app.patch('/api/rides/:id', (req, res) => {
  const rideId = req.params.id;
  const { status, driver_lat, driver_lng } = req.body;

  db.run(
    'UPDATE rides SET status = ?, driver_lat = ?, driver_lng = ? WHERE id = ?',
    [status || null, driver_lat || null, driver_lng || null, rideId],
    function(err) {
      if (err) {
        return res.status(500).json({ error: 'Failed to update ride' });
      }
      if (this.changes === 0) {
        return res.status(404).json({ error: 'Ride not found' });
      }
      db.get('SELECT * FROM rides WHERE id = ?', [rideId], (err, row) => {
        if (err) {
          return res.status(500).json({ error: 'Database error' });
        }
        res.json(row);
      });
    }
  );
});

// Serve the main page
app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

app.listen(PORT, () => {
  console.log(`Server running on http://localhost:${PORT}`);
});
