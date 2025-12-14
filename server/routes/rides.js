const express = require('express');
const jwt = require('jsonwebtoken');
const router = express.Router();

// Middleware to authenticate token
const authenticateToken = (req, res, next) => {
  const authHeader = req.headers['authorization'];
  const token = authHeader && authHeader.split(' ')[1];

  if (!token) {
    return res.status(401).json({
      success: false,
      message: 'Access token required'
    });
  }

  jwt.verify(token, process.env.JWT_SECRET || 'your-secret-key', (err, user) => {
    if (err) {
      return res.status(403).json({
        success: false,
        message: 'Invalid or expired token'
      });
    }
    req.user = user;
    next();
  });
};

// Create a new ride request
router.post('/', authenticateToken, (req, res) => {
  try {
    const { pickupLocation, dropoffLocation, paymentMethod } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Validation
    if (!pickupLocation || !dropoffLocation || !paymentMethod) {
      return res.status(400).json({
        success: false,
        message: 'Pickup location, destination, and payment method are required'
      });
    }

    if (!['card', 'cash'].includes(paymentMethod)) {
      return res.status(400).json({
        success: false,
        message: 'Payment method must be card or cash'
      });
    }

    // Mock coordinates generation (in real app, use geocoding service)
    const pickupLat = 40.7128 + (Math.random() - 0.5) * 0.1;
    const pickupLng = -74.0060 + (Math.random() - 0.5) * 0.1;
    const dropoffLat = 40.7128 + (Math.random() - 0.5) * 0.1;
    const dropoffLng = -74.0060 + (Math.random() - 0.5) * 0.1;

    // Mock fare calculation
    const distance = Math.random() * 10 + 1; // 1-11 km
    const duration = Math.round(distance * 3 + Math.random() * 10); // minutes
    const baseFare = 5.00;
    const fare = baseFare + (distance * 1.5);

    db.run(
      `INSERT INTO rides (
        passenger_id, pickup_lat, pickup_lng, pickup_address, 
        dropoff_lat, dropoff_lng, dropoff_address, 
        distance, duration, fare, payment_method
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
      [
        userId, pickupLat, pickupLng, pickupLocation,
        dropoffLat, dropoffLng, dropoffLocation,
        distance, duration, fare, paymentMethod
      ],
      function(err) {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Failed to create ride request'
          });
        }

        const rideId = this.lastID;

        // Get the created ride with user info
        db.get(
          `SELECT r.*, 
                  u1.name as passenger_name, u1.rating as passenger_rating,
                  u2.name as driver_name, u2.rating as driver_rating
           FROM rides r
           LEFT JOIN users u1 ON r.passenger_id = u1.id
           LEFT JOIN users u2 ON r.driver_id = u2.id
           WHERE r.id = ?`,
          [rideId],
          (err, ride) => {
            if (err) {
              return res.status(500).json({
                success: false,
                message: 'Failed to fetch ride details'
              });
            }

            // Format the ride data to match frontend expectations
            const formattedRide = {
              id: ride.id,
              passengerId: ride.passenger_id,
              driverId: ride.driver_id,
              pickupLocation: {
                lat: ride.pickup_lat,
                lng: ride.pickup_lng,
                address: ride.pickup_address
              },
              dropoffLocation: {
                lat: ride.dropoff_lat,
                lng: ride.dropoff_lng,
                address: ride.dropoff_address
              },
              status: ride.status,
              fare: ride.fare,
              distance: ride.distance,
              duration: ride.duration,
              paymentMethod: ride.payment_method,
              paymentStatus: ride.payment_status,
              createdAt: ride.created_at,
              completedAt: ride.completed_at,
              passenger: {
                name: ride.passenger_name,
                rating: ride.passenger_rating
              },
              driver: ride.driver_name ? {
                name: ride.driver_name,
                rating: ride.driver_rating
              } : null
            };

            res.status(201).json({
              success: true,
              data: formattedRide,
              message: 'Ride request created successfully'
            });
          }
        );
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Get ride by ID
router.get('/:rideId', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.params;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    db.get(
      `SELECT r.*, 
              u1.name as passenger_name, u1.rating as passenger_rating,
              u2.name as driver_name, u2.rating as driver_rating
       FROM rides r
       LEFT JOIN users u1 ON r.passenger_id = u1.id
       LEFT JOIN users u2 ON r.driver_id = u2.id
       WHERE r.id = ? AND (r.passenger_id = ? OR r.driver_id = ?)`,
      [rideId, userId, userId],
      (err, ride) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        if (!ride) {
          return res.status(404).json({
            success: false,
            message: 'Ride not found'
          });
        }

        // Format the ride data
        const formattedRide = {
          id: ride.id,
          passengerId: ride.passenger_id,
          driverId: ride.driver_id,
          pickupLocation: {
            lat: ride.pickup_lat,
            lng: ride.pickup_lng,
            address: ride.pickup_address
          },
          dropoffLocation: {
            lat: ride.dropoff_lat,
            lng: ride.dropoff_lng,
            address: ride.dropoff_address
          },
          status: ride.status,
          fare: ride.fare,
          distance: ride.distance,
          duration: ride.duration,
          paymentMethod: ride.payment_method,
          paymentStatus: ride.payment_status,
          createdAt: ride.created_at,
          completedAt: ride.completed_at,
          passenger: {
            id: ride.passenger_id,
            name: ride.passenger_name,
            rating: ride.passenger_rating
          },
          driver: ride.driver_id ? {
            id: ride.driver_id,
            name: ride.driver_name,
            rating: ride.driver_rating
          } : null
        };

        res.json({
          success: true,
          data: formattedRide
        });
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Get user's ride history
router.get('/user/history', authenticateToken, (req, res) => {
  try {
    const userId = req.user.userId;
    const db = req.app.locals.db;

    db.all(
      `SELECT r.*, 
              u1.name as passenger_name, u1.rating as passenger_rating,
              u2.name as driver_name, u2.rating as driver_rating
       FROM rides r
       LEFT JOIN users u1 ON r.passenger_id = u1.id
       LEFT JOIN users u2 ON r.driver_id = u2.id
       WHERE r.passenger_id = ? OR r.driver_id = ?
       ORDER BY r.created_at DESC`,
      [userId, userId],
      (err, rides) => {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Database error'
          });
        }

        // Format rides data
        const formattedRides = rides.map(ride => ({
          id: ride.id,
          pickupLocation: {
            address: ride.pickup_address
          },
          dropoffLocation: {
            address: ride.dropoff_address
          },
          fare: ride.fare,
          status: ride.status,
          createdAt: ride.created_at,
          completedAt: ride.completed_at,
          driver: ride.driver_id ? {
            name: ride.driver_name,
            rating: ride.driver_rating
          } : null,
          passenger: ride.passenger_id !== userId ? {
            name: ride.passenger_name,
            rating: ride.passenger_rating
          } : null
        }));

        res.json({
          success: true,
          data: formattedRides
        });
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Update ride status (for drivers)
router.patch('/:rideId/status', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.params;
    const { status } = req.body;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    if (!['accepted', 'in_progress', 'completed', 'cancelled'].includes(status)) {
      return res.status(400).json({
        success: false,
        message: 'Invalid status'
      });
    }

    // Check if user is the driver of this ride
    db.get('SELECT driver_id FROM rides WHERE id = ?', [rideId], (err, ride) => {
      if (err) {
        return res.status(500).json({
          success: false,
          message: 'Database error'
        });
      }

      if (!ride) {
        return res.status(404).json({
          success: false,
          message: 'Ride not found'
        });
      }

      if (ride.driver_id !== userId) {
        return res.status(403).json({
          success: false,
          message: 'Not authorized to update this ride'
        });
      }

      const updateFields = ['status = ?'];
      const updateValues = [status];

      // Add completed_at timestamp if completing the ride
      if (status === 'completed') {
        updateFields.push('completed_at = CURRENT_TIMESTAMP');
      }

      db.run(
        `UPDATE rides SET ${updateFields.join(', ')} WHERE id = ?`,
        [...updateValues, rideId],
        function(err) {
          if (err) {
            return res.status(500).json({
              success: false,
              message: 'Failed to update ride status'
            });
          }

          res.json({
            success: true,
            message: 'Ride status updated successfully'
          });
        }
      );
    });
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

// Mock endpoint to simulate driver accepting ride
router.post('/:rideId/accept', authenticateToken, (req, res) => {
  try {
    const { rideId } = req.params;
    const userId = req.user.userId;
    const db = req.app.locals.db;

    // Check if user is a driver
    if (req.user.role !== 'driver') {
      return res.status(403).json({
        success: false,
        message: 'Only drivers can accept rides'
      });
    }

    // Update ride with driver and status
    db.run(
      'UPDATE rides SET driver_id = ?, status = ? WHERE id = ? AND status = ?',
      [userId, 'accepted', rideId, 'requested'],
      function(err) {
        if (err) {
          return res.status(500).json({
            success: false,
            message: 'Failed to accept ride'
          });
        }

        if (this.changes === 0) {
          return res.status(404).json({
            success: false,
            message: 'Ride not found or already accepted'
          });
        }

        res.json({
          success: true,
          message: 'Ride accepted successfully'
        });
      }
    );
  } catch (error) {
    res.status(500).json({
      success: false,
      message: 'Server error'
    });
  }
});

module.exports = router;
