// Global state
let bookingMap;
let trackingMap;
let currentRideId = null;
let trackingInterval = null;
let pickupMarker = null;
let dropoffMarker = null;
let driverMarker = null;
let mapMode = 'pickup'; // 'pickup' or 'dropoff'

// Initialize application
document.addEventListener('DOMContentLoaded', () => {
  initializeApp();
});

function initializeApp() {
  setupNavigationListeners();
  setupFormListeners();
  setupModalListeners();
  initializeBookingMap();
  loadRides();
}

// Navigation and view switching
function setupNavigationListeners() {
  const dashboardBtn = document.getElementById('dashboardBtn');
  const rideHistoryBtn = document.getElementById('rideHistoryBtn');

  dashboardBtn.addEventListener('click', () => switchView('dashboard'));
  rideHistoryBtn.addEventListener('click', () => switchView('rides'));
}

function switchView(view) {
  const dashboardView = document.getElementById('dashboardView');
  const ridesHistoryView = document.getElementById('ridesHistoryView');
  const dashboardBtn = document.getElementById('dashboardBtn');
  const rideHistoryBtn = document.getElementById('rideHistoryBtn');

  if (view === 'dashboard') {
    dashboardView.classList.add('active');
    ridesHistoryView.classList.remove('active');
    dashboardBtn.classList.add('active');
    rideHistoryBtn.classList.remove('active');
  } else {
    dashboardView.classList.remove('active');
    ridesHistoryView.classList.add('active');
    dashboardBtn.classList.remove('active');
    rideHistoryBtn.classList.add('active');
    loadRides();
  }
}

// Booking Form Setup
function setupFormListeners() {
  const form = document.getElementById('bookingForm');
  const pickupInput = document.getElementById('pickupInput');
  const dropoffInput = document.getElementById('dropoffInput');
  const scheduledTime = document.getElementById('scheduledTime');

  form.addEventListener('submit', handleBookingSubmit);
  pickupInput.addEventListener('focus', () => {
    mapMode = 'pickup';
    showToast('Click on the map to select pickup location', 'info');
  });
  dropoffInput.addEventListener('focus', () => {
    mapMode = 'dropoff';
    showToast('Click on the map to select dropoff location', 'info');
  });

  // Set minimum datetime to now
  const now = new Date();
  now.setMinutes(now.getMinutes() + 30);
  scheduledTime.min = now.toISOString().slice(0, 16);
  scheduledTime.value = now.toISOString().slice(0, 16);

  // Calculate fare on location change
  ['pickupLat', 'pickupLng', 'dropoffLat', 'dropoffLng'].forEach(id => {
    const input = document.getElementById(id);
    if (input) {
      input.addEventListener('change', updateFareEstimate);
    }
  });
}

// Map initialization
function initializeBookingMap() {
  bookingMap = L.map('bookingMap').setView([40.7128, -74.0060], 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
  }).addTo(bookingMap);

  bookingMap.on('click', handleMapClick);
}

function handleMapClick(e) {
  const { lat, lng } = e.latlng;

  if (mapMode === 'pickup') {
    setPickupLocation(lat, lng);
  } else if (mapMode === 'dropoff') {
    setDropoffLocation(lat, lng);
  }
}

function setPickupLocation(lat, lng) {
  document.getElementById('pickupLat').value = lat;
  document.getElementById('pickupLng').value = lng;
  document.getElementById('pickupInput').value = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
  document.getElementById('pickupInput').classList.add('success');

  if (pickupMarker) bookingMap.removeLayer(pickupMarker);
  pickupMarker = L.marker([lat, lng], {
    icon: L.icon({
      iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
      shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41]
    })
  }).addTo(bookingMap).bindPopup('Pickup Location');

  updateFareEstimate();
}

function setDropoffLocation(lat, lng) {
  document.getElementById('dropoffLat').value = lat;
  document.getElementById('dropoffLng').value = lng;
  document.getElementById('dropoffInput').value = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
  document.getElementById('dropoffInput').classList.add('success');

  if (dropoffMarker) bookingMap.removeLayer(dropoffMarker);
  dropoffMarker = L.marker([lat, lng], {
    icon: L.icon({
      iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
      shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41]
    })
  }).addTo(bookingMap).bindPopup('Dropoff Location');

  updateFareEstimate();
}

function updateFareEstimate() {
  const pickupLat = parseFloat(document.getElementById('pickupLat').value);
  const pickupLng = parseFloat(document.getElementById('pickupLng').value);
  const dropoffLat = parseFloat(document.getElementById('dropoffLat').value);
  const dropoffLng = parseFloat(document.getElementById('dropoffLng').value);

  if (!pickupLat || !pickupLng || !dropoffLat || !dropoffLng) {
    document.getElementById('fareEstimate').style.display = 'none';
    return;
  }

  const distance = calculateDistance(pickupLat, pickupLng, dropoffLat, dropoffLng);
  const fare = 2.5 + (distance * 1.5);

  document.getElementById('estimatedFareAmount').textContent = `$${fare.toFixed(2)}`;
  document.getElementById('estimatedDistance').textContent = `${distance.toFixed(2)} km`;
  document.getElementById('fareEstimate').style.display = 'block';
}

function calculateDistance(lat1, lng1, lat2, lng2) {
  const R = 6371;
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLng = (lng2 - lng1) * Math.PI / 180;
  const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLng / 2) * Math.sin(dLng / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

// Booking form submission
async function handleBookingSubmit(e) {
  e.preventDefault();

  const pickupLat = parseFloat(document.getElementById('pickupLat').value);
  const pickupLng = parseFloat(document.getElementById('pickupLng').value);
  const dropoffLat = parseFloat(document.getElementById('dropoffLat').value);
  const dropoffLng = parseFloat(document.getElementById('dropoffLng').value);
  const vehicleType = document.getElementById('vehicleType').value;
  const scheduledTime = document.getElementById('scheduledTime').value;

  if (!pickupLat || !pickupLng || !dropoffLat || !dropoffLng || !vehicleType || !scheduledTime) {
    showToast('Please fill all fields and select locations', 'error');
    return;
  }

  const btn = e.target.querySelector('button[type="submit"]');
  btn.disabled = true;
  btn.textContent = 'Booking...';

  try {
    const response = await fetch('/api/rides', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        passenger_id: 'passenger_1',
        pickup_lat: pickupLat,
        pickup_lng: pickupLng,
        dropoff_lat: dropoffLat,
        dropoff_lng: dropoffLng,
        vehicle_type: vehicleType,
        scheduled_time: scheduledTime
      })
    });

    if (!response.ok) {
      throw new Error('Failed to book ride');
    }

    const ride = await response.json();
    showToast('Ride booked successfully!', 'success');

    // Reset form
    document.getElementById('bookingForm').reset();
    document.getElementById('pickupInput').classList.remove('success');
    document.getElementById('dropoffInput').classList.remove('success');
    document.getElementById('fareEstimate').style.display = 'none';

    // Clear markers
    if (pickupMarker) bookingMap.removeLayer(pickupMarker);
    if (dropoffMarker) bookingMap.removeLayer(dropoffMarker);
    pickupMarker = null;
    dropoffMarker = null;

    // Show ride tracking
    setTimeout(() => {
      showRideTracking(ride.id);
    }, 500);
  } catch (error) {
    showToast('Error booking ride: ' + error.message, 'error');
  } finally {
    btn.disabled = false;
    btn.textContent = 'Book Ride';
  }
}

// Rides list loading
async function loadRides() {
  const ridesList = document.getElementById('ridesList');
  ridesList.innerHTML = '<p class="loading">Loading rides...</p>';

  try {
    const response = await fetch('/api/rides?passenger_id=passenger_1');
    if (!response.ok) {
      throw new Error('Failed to load rides');
    }

    const rides = await response.json();

    if (rides.length === 0) {
      ridesList.innerHTML = '<p class="loading">No rides yet. Book your first ride!</p>';
      return;
    }

    ridesList.innerHTML = rides.map(ride => `
      <div class="ride-card ${ride.status}" onclick="handleRideCardClick(${ride.id})">
        <div class="ride-card-header">
          <div class="ride-card-title">Ride #${ride.id}</div>
          <span class="ride-status-badge ${ride.status}">${formatStatus(ride.status)}</span>
        </div>
        <div class="ride-card-body">
          <div class="ride-info-row">
            <span class="ride-info-label">Vehicle:</span>
            <span class="ride-info-value">${ride.vehicle_type.charAt(0).toUpperCase() + ride.vehicle_type.slice(1)}</span>
          </div>
          <div class="ride-info-row">
            <span class="ride-info-label">Fare:</span>
            <span class="ride-info-value">$${ride.estimated_fare.toFixed(2)}</span>
          </div>
          <div class="ride-info-row">
            <span class="ride-info-label">Driver:</span>
            <span class="ride-info-value">${ride.driver_name || 'Pending'}</span>
          </div>
          <div class="ride-info-row">
            <span class="ride-info-label">Scheduled:</span>
            <span class="ride-info-value">${formatDateTime(ride.scheduled_time)}</span>
          </div>
        </div>
      </div>
    `).join('');
  } catch (error) {
    ridesList.innerHTML = `<p class="loading">Error loading rides: ${error.message}</p>`;
    showToast('Error loading rides', 'error');
  }
}

function handleRideCardClick(rideId) {
  showRideTracking(rideId);
}

// Ride tracking
async function showRideTracking(rideId) {
  currentRideId = rideId;
  const modal = document.getElementById('rideTrackingModal');
  modal.classList.add('show');

  // Initialize tracking map if not exists
  if (!trackingMap) {
    setTimeout(() => {
      trackingMap = L.map('trackingMap').setView([40.7128, -74.0060], 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
      }).addTo(trackingMap);
    }, 100);
  }

  // Start polling ride status
  startRideTracking(rideId);
}

async function startRideTracking(rideId) {
  // Clear existing interval
  if (trackingInterval) {
    clearInterval(trackingInterval);
  }

  // Update immediately
  await updateRideTrackingInfo(rideId);

  // Poll every 2 seconds
  trackingInterval = setInterval(() => {
    updateRideTrackingInfo(rideId);
  }, 2000);
}

async function updateRideTrackingInfo(rideId) {
  try {
    const response = await fetch(`/api/rides/${rideId}`);
    if (!response.ok) {
      throw new Error('Failed to fetch ride details');
    }

    const ride = await response.json();

    // Update driver info
    const driverInfo = document.getElementById('driverInfo');
    driverInfo.innerHTML = `
      <h3>Driver Information</h3>
      <div class="driver-detail">
        <span class="driver-detail-label">Name:</span>
        <span class="driver-detail-value">${ride.driver_name || 'Pending'}</span>
      </div>
      <div class="driver-detail">
        <span class="driver-detail-label">Phone:</span>
        <span class="driver-detail-value">${ride.driver_phone || 'N/A'}</span>
      </div>
      <div class="driver-detail">
        <span class="driver-detail-label">Status:</span>
        <span class="driver-detail-value">${formatStatus(ride.status)}</span>
      </div>
    `;

    // Update ride status
    const rideStatus = document.getElementById('rideStatus');
    rideStatus.innerHTML = `
      <h3>Ride Details</h3>
      <div class="status-row">
        <span class="status-label">Fare:</span>
        <span class="status-value">$${ride.estimated_fare.toFixed(2)}</span>
      </div>
      <div class="status-row">
        <span class="status-label">Vehicle:</span>
        <span class="status-value">${ride.vehicle_type.charAt(0).toUpperCase() + ride.vehicle_type.slice(1)}</span>
      </div>
      <div class="status-row">
        <span class="status-label">Scheduled:</span>
        <span class="status-value">${formatDateTime(ride.scheduled_time)}</span>
      </div>
    `;

    // Update map
    if (trackingMap && ride.driver_lat && ride.driver_lng) {
      if (driverMarker) {
        trackingMap.removeLayer(driverMarker);
      }

      driverMarker = L.marker([ride.driver_lat, ride.driver_lng], {
        icon: L.icon({
          iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
          shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
          iconSize: [25, 41],
          iconAnchor: [12, 41],
          popupAnchor: [1, -34],
          shadowSize: [41, 41]
        })
      }).addTo(trackingMap).bindPopup(`Driver: ${ride.driver_name}`);

      // Add pickup and dropoff markers
      L.marker([ride.pickup_lat, ride.pickup_lng], {
        icon: L.icon({
          iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
          shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
          iconSize: [25, 41],
          iconAnchor: [12, 41],
          popupAnchor: [1, -34],
          shadowSize: [41, 41]
        })
      }).addTo(trackingMap).bindPopup('Pickup Location');

      L.marker([ride.dropoff_lat, ride.dropoff_lng], {
        icon: L.icon({
          iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
          shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
          iconSize: [25, 41],
          iconAnchor: [12, 41],
          popupAnchor: [1, -34],
          shadowSize: [41, 41]
        })
      }).addTo(trackingMap).bindPopup('Dropoff Location');

      // Fit bounds
      const bounds = L.latLngBounds([
        [ride.pickup_lat, ride.pickup_lng],
        [ride.dropoff_lat, ride.dropoff_lng],
        [ride.driver_lat, ride.driver_lng]
      ]);
      trackingMap.fitBounds(bounds, { padding: [50, 50] });
    }

    // Simulate driver movement if ride is accepted
    if (ride.status === 'accepted' && ride.driver_lat && ride.driver_lng) {
      const newLat = ride.driver_lat + (Math.random() - 0.5) * 0.001;
      const newLng = ride.driver_lng + (Math.random() - 0.5) * 0.001;
      await fetch(`/api/rides/${rideId}`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          driver_lat: newLat,
          driver_lng: newLng
        })
      });
    }
  } catch (error) {
    console.error('Error updating ride tracking:', error);
  }
}

function stopRideTracking() {
  if (trackingInterval) {
    clearInterval(trackingInterval);
    trackingInterval = null;
  }
  currentRideId = null;
}

// Modal listeners
function setupModalListeners() {
  const trackingModal = document.getElementById('rideTrackingModal');
  const closeButtons = document.querySelectorAll('.close');
  const closeTrackingBtn = document.getElementById('closeTrackingBtn');

  closeButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      const modal = e.target.closest('.modal');
      modal.classList.remove('show');
      if (modal === trackingModal) {
        stopRideTracking();
      }
    });
  });

  closeTrackingBtn.addEventListener('click', () => {
    trackingModal.classList.remove('show');
    stopRideTracking();
  });

  // Close modal when clicking outside
  window.addEventListener('click', (e) => {
    const trackingModal = document.getElementById('rideTrackingModal');
    if (e.target === trackingModal) {
      trackingModal.classList.remove('show');
      stopRideTracking();
    }
  });
}

// Toast notifications
function showToast(message, type = 'info') {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;

  const icons = {
    success: '✓',
    error: '✕',
    info: 'ℹ'
  };

  toast.innerHTML = `
    <span class="toast-icon">${icons[type]}</span>
    <span class="toast-message">${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.remove();
  }, 4000);
}

// Utility functions
function formatStatus(status) {
  const statuses = {
    pending: 'Pending',
    accepted: 'Accepted',
    completed: 'Completed',
    cancelled: 'Cancelled'
  };
  return statuses[status] || status;
}

function formatDateTime(dateTime) {
  const date = new Date(dateTime);
  return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {
    hour: '2-digit',
    minute: '2-digit'
  });
}
