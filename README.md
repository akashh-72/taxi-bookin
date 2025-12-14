# Passenger Booking Dashboard

A full-stack ride-sharing application with a passenger booking dashboard, real-time ride tracking, and fare estimation.

## Features

### Passenger Dashboard
- **Booking Form**: Select pickup and dropoff locations, vehicle type, and scheduled time
- **Map Integration**: Leaflet + OpenStreetMap for location selection
- **Fare Estimation**: Real-time fare calculation based on distance
- **Form Validation**: Error handling and success feedback

### Ride Tracking
- **Live Status Updates**: Polls ride status via Fetch API
- **Driver Information**: Display driver name and contact details
- **Map Markers**: Visual representation of driver, pickup, and dropoff locations
- **Mock GPS Tracking**: Simulated driver movement updates

### Rides History
- **Ride List**: View all passenger's previous and current rides
- **Ride Details**: Click on a ride to view tracking information
- **Status Badges**: Visual indicators for ride status (pending, accepted, completed, cancelled)

## Tech Stack

### Backend
- **Node.js** with Express.js
- **SQLite3** for data persistence
- **RESTful API** endpoints

### Frontend
- **HTML5** with semantic markup
- **CSS3** with responsive design
- **Vanilla JavaScript** (no frameworks)
- **Leaflet.js** for mapping
- **OpenStreetMap** for tile data

## Installation

1. Install dependencies:
```bash
npm install
```

2. Start the server:
```bash
npm start
```

The application will be available at `http://localhost:3000`

## API Endpoints

### Create a Ride
```
POST /api/rides
Body: {
  passenger_id: string,
  pickup_lat: number,
  pickup_lng: number,
  dropoff_lat: number,
  dropoff_lng: number,
  vehicle_type: string,
  scheduled_time: string (ISO 8601)
}
Response: Ride object with estimated fare
```

### Get Passenger Rides
```
GET /api/rides?passenger_id=passenger_1
Response: Array of ride objects
```

### Get Ride Details
```
GET /api/rides/:id
Response: Single ride object with current driver location
```

### Update Ride Status
```
PATCH /api/rides/:id
Body: {
  status?: string,
  driver_lat?: number,
  driver_lng?: number
}
Response: Updated ride object
```

## Usage

1. **Book a Ride**:
   - Click on the dashboard map to select pickup location
   - Click on the map again to select dropoff location
   - Select vehicle type and scheduled time
   - Fare estimate appears automatically
   - Click "Book Ride" to confirm

2. **Track a Ride**:
   - Ride tracking starts automatically after booking
   - View driver details and live location
   - Monitor ride status updates

3. **View Ride History**:
   - Click "Rides" in the navigation bar
   - See all your previous rides with status
   - Click on any ride to view tracking information

## Fare Calculation

Fare = Base Fare ($2.50) + (Distance in km × $1.50)

Distance is calculated using the Haversine formula.

## Mock Data

The application uses mock driver data for demonstration purposes:
- Driver names and phone numbers are randomly generated
- Driver location updates are simulated with small random movements
- All data is stored in SQLite in-memory database

## Development

For development with auto-reload:
```bash
npm run dev
```

Run linting:
```bash
npm run lint
```

Format code:
```bash
npm run format
```

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## License

ISC
