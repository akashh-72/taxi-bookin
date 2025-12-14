<?php
/**
 * Driver Dashboard Controller
 */

namespace Controllers;

class DriverDashboardController extends Controller {
    public function index() {
        // Check authentication
        auth();
        role('driver');
        
        $driverId = $_SESSION['user_id'];
        
        // Get driver's upcoming and active rides
        $upcomingRides = $this->getUpcomingRides($driverId);
        $activeRides = $this->getActiveRides($driverId);
        $completedRides = $this->getCompletedRides($driverId, 5); // Last 5 completed rides
        $driverStats = $this->getDriverStats($driverId);
        
        return $this->view('driver/dashboard', [
            'upcomingRides' => $upcomingRides,
            'activeRides' => $activeRides,
            'completedRides' => $completedRides,
            'driverStats' => $driverStats,
            'title' => 'Driver Dashboard'
        ]);
    }
    
    public function getUpcomingRides($driverId) {
        $sql = "
            SELECT r.*, u.name as customer_name, u.phone as customer_phone,
                   v.make, v.model, v.license_plate, v.color,
                   rs.status_name, rs.display_name
            FROM rides r
            JOIN users u ON r.customer_id = u.id
            JOIN vehicles v ON r.vehicle_id = v.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
            WHERE r.driver_id = ? 
            AND r.scheduled_at > NOW()
            AND rs.status_name IN ('pending', 'confirmed')
            ORDER BY r.scheduled_at ASC
            LIMIT 10
        ";
        
        try {
            $result = db()->fetchAll($sql, [$driverId]);
            return $result ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching upcoming rides: " . $e->getMessage());
            return [];
        }
    }
    
    public function getActiveRides($driverId) {
        $sql = "
            SELECT r.*, u.name as customer_name, u.phone as customer_phone,
                   v.make, v.model, v.license_plate, v.color,
                   rs.status_name, rs.display_name
            FROM rides r
            JOIN users u ON r.customer_id = u.id
            JOIN vehicles v ON r.vehicle_id = v.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
            WHERE r.driver_id = ? 
            AND rs.status_name IN ('in_progress', 'arriving')
            ORDER BY r.started_at DESC
            LIMIT 5
        ";
        
        try {
            $result = db()->fetchAll($sql, [$driverId]);
            return $result ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching active rides: " . $e->getMessage());
            return [];
        }
    }
    
    public function getCompletedRides($driverId, $limit = 5) {
        $sql = "
            SELECT r.*, u.name as customer_name,
                   rs.status_name, rs.display_name
            FROM rides r
            JOIN users u ON r.customer_id = u.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
            WHERE r.driver_id = ? 
            AND rs.status_name = 'completed'
            ORDER BY r.completed_at DESC
            LIMIT ?
        ";
        
        try {
            $result = db()->fetchAll($sql, [$driverId, $limit]);
            return $result ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching completed rides: " . $e->getMessage());
            return [];
        }
    }
    
    public function getDriverStats($driverId) {
        try {
            // Today's stats
            $todaySql = "
                SELECT 
                    COUNT(*) as today_rides,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN 1 ELSE 0 END) as completed_rides,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN r.driver_earnings ELSE 0 END) as today_earnings
                FROM rides r
                JOIN ride_status rs ON r.ride_status_id = rs.id
                WHERE r.driver_id = ? 
                AND DATE(r.created_at) = CURDATE()
            ";
            
            $todayStats = db()->fetch($todaySql, [$driverId]) ?: [
                'today_rides' => 0,
                'completed_rides' => 0,
                'today_earnings' => 0
            ];
            
            // This week's stats
            $weekSql = "
                SELECT 
                    SUM(CASE WHEN rs.status_name = 'completed' THEN r.driver_earnings ELSE 0 END) as week_earnings,
                    AVG(CASE WHEN rs.status_name = 'completed' AND r.actual_distance > 0 
                        THEN r.driver_earnings / r.actual_distance ELSE NULL END) as avg_earnings_per_km
                FROM rides r
                JOIN ride_status rs ON r.ride_status_id = rs.id
                WHERE r.driver_id = ? 
                AND r.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            ";
            
            $weekStats = db()->fetch($weekSql, [$driverId]) ?: [
                'week_earnings' => 0,
                'avg_earnings_per_km' => 0
            ];
            
            // Current location
            $locationSql = "
                SELECT latitude, longitude, updated_at
                FROM driver_location_tracking
                WHERE driver_id = ?
                ORDER BY updated_at DESC
                LIMIT 1
            ";
            
            $location = db()->fetch($locationSql, [$driverId]);
            
            return [
                'today_rides' => (int)($todayStats['today_rides'] ?: 0),
                'completed_rides' => (int)($todayStats['completed_rides'] ?: 0),
                'today_earnings' => (float)($todayStats['today_earnings'] ?: 0),
                'week_earnings' => (float)($weekStats['week_earnings'] ?: 0),
                'avg_earnings_per_km' => (float)($weekStats['avg_earnings_per_km'] ?: 0),
                'current_location' => $location ? [
                    'latitude' => (float)$location['latitude'],
                    'longitude' => (float)$location['longitude'],
                    'updated_at' => $location['updated_at']
                ] : null
            ];
        } catch (\Exception $e) {
            error_log("Error fetching driver stats: " . $e->getMessage());
            return [
                'today_rides' => 0,
                'completed_rides' => 0,
                'today_earnings' => 0,
                'week_earnings' => 0,
                'avg_earnings_per_km' => 0,
                'current_location' => null
            ];
        }
    }
    
    public function updateLocation() {
        auth();
        role('driver');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        rateLimit(30, 60); // Max 30 updates per minute
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        $validation = Middleware::validate($input, [
            'latitude:required|numeric',
            'longitude:required|numeric',
            'altitude:numeric',
            'speed:numeric',
            'heading:numeric',
            'accuracy:numeric'
        ]);
        
        if (!empty($validation)) {
            return $this->json(['error' => 'Validation failed', 'details' => $validation], 400);
        }
        
        try {
            $data = [
                'driver_id' => $_SESSION['user_id'],
                'latitude' => $input['latitude'],
                'longitude' => $input['longitude'],
                'altitude' => $input['altitude'] ?? null,
                'speed' => $input['speed'] ?? null,
                'heading' => $input['heading'] ?? null,
                'accuracy' => $input['accuracy'] ?? null
            ];
            
            db()->insert('driver_location_tracking', $data);
            
            return $this->json([
                'success' => true,
                'message' => 'Location updated successfully'
            ]);
            
        } catch (\Exception $e) {
            error_log("Error updating location: " . $e->getMessage());
            return $this->json(['error' => 'Failed to update location'], 500);
        }
    }
    
    public function acceptRide($rideId) {
        auth();
        role('driver');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        
        try {
            db()->beginTransaction();
            
            // Check if ride exists and is pending
            $ride = db()->fetch(
                "SELECT * FROM rides WHERE id = ? AND ride_status_id = 1", 
                [$rideId]
            );
            
            if (!$ride) {
                db()->rollback();
                return $this->json(['error' => 'Ride not found or already processed'], 404);
            }
            
            // Check if ride is assigned to this driver
            if ($ride['driver_id'] != $_SESSION['user_id']) {
                db()->rollback();
                return $this->json(['error' => 'Ride not assigned to you'], 403);
            }
            
            // Update ride status to confirmed (status_id = 2)
            $updated = db()->update(
                'rides',
                ['ride_status_id' => 2],
                'id = ?',
                [$rideId]
            );
            
            if ($updated) {
                db()->commit();
                
                // Log admin action if needed
                $this->logAdminAction('ride_accepted', 'ride', $rideId, [
                    'driver_id' => $_SESSION['user_id']
                ]);
                
                return $this->json([
                    'success' => true,
                    'message' => 'Ride accepted successfully'
                ]);
            } else {
                db()->rollback();
                return $this->json(['error' => 'Failed to accept ride'], 500);
            }
            
        } catch (\Exception $e) {
            db()->rollback();
            error_log("Error accepting ride: " . $e->getMessage());
            return $this->json(['error' => 'Internal server error'], 500);
        }
    }
    
    public function startRide($rideId) {
        auth();
        role('driver');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        
        try {
            db()->beginTransaction();
            
            // Check if ride exists and is confirmed
            $ride = db()->fetch(
                "SELECT * FROM rides WHERE id = ? AND ride_status_id = 2", 
                [$rideId]
            );
            
            if (!$ride) {
                db()->rollback();
                return $this->json(['error' => 'Ride not found or not in confirmed status'], 404);
            }
            
            // Check if ride is assigned to this driver
            if ($ride['driver_id'] != $_SESSION['user_id']) {
                db()->rollback();
                return $this->json(['error' => 'Ride not assigned to you'], 403);
            }
            
            // Update ride status to in_progress (status_id = 3) and set started_at
            $updated = db()->update(
                'rides',
                ['ride_status_id' => 3, 'started_at' => date('Y-m-d H:i:s')],
                'id = ?',
                [$rideId]
            );
            
            if ($updated) {
                db()->commit();
                
                $this->logAdminAction('ride_started', 'ride', $rideId, [
                    'driver_id' => $_SESSION['user_id']
                ]);
                
                return $this->json([
                    'success' => true,
                    'message' => 'Ride started successfully'
                ]);
            } else {
                db()->rollback();
                return $this->json(['error' => 'Failed to start ride'], 500);
            }
            
        } catch (\Exception $e) {
            db()->rollback();
            error_log("Error starting ride: " . $e->getMessage());
            return $this->json(['error' => 'Internal server error'], 500);
        }
    }
    
    public function completeRide($rideId) {
        auth();
        role('driver');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        $validation = Middleware::validate($input, [
            'actual_distance:required|numeric',
            'actual_duration:required|numeric',
            'total_fare:required|numeric'
        ]);
        
        if (!empty($validation)) {
            return $this->json(['error' => 'Validation failed', 'details' => $validation], 400);
        }
        
        try {
            db()->beginTransaction();
            
            // Check if ride exists and is in progress
            $ride = db()->fetch(
                "SELECT * FROM rides WHERE id = ? AND ride_status_id = 3", 
                [$rideId]
            );
            
            if (!$ride) {
                db()->rollback();
                return $this->json(['error' => 'Ride not found or not in progress'], 404);
            }
            
            // Check if ride is assigned to this driver
            if ($ride['driver_id'] != $_SESSION['user_id']) {
                db()->rollback();
                return $this->json(['error' => 'Ride not assigned to you'], 403);
            }
            
            // Calculate driver earnings
            $driverEarnings = $input['total_fare'] * (1 - $ride['commission_rate']);
            
            // Update ride with completion details
            $updateData = [
                'ride_status_id' => 4, // completed
                'completed_at' => date('Y-m-d H:i:s'),
                'actual_distance' => $input['actual_distance'],
                'actual_duration' => $input['actual_duration'],
                'total_fare' => $input['total_fare'],
                'driver_earnings' => $driverEarnings
            ];
            
            $updated = db()->update(
                'rides',
                $updateData,
                'id = ?',
                [$rideId]
            );
            
            if ($updated) {
                db()->commit();
                
                $this->logAdminAction('ride_completed', 'ride', $rideId, [
                    'driver_id' => $_SESSION['user_id'],
                    'total_fare' => $input['total_fare'],
                    'driver_earnings' => $driverEarnings
                ]);
                
                return $this->json([
                    'success' => true,
                    'message' => 'Ride completed successfully',
                    'driver_earnings' => $driverEarnings
                ]);
            } else {
                db()->rollback();
                return $this->json(['error' => 'Failed to complete ride'], 500);
            }
            
        } catch (\Exception $e) {
            db()->rollback();
            error_log("Error completing ride: " . $e->getMessage());
            return $this->json(['error' => 'Internal server error'], 500);
        }
    }
    
    private function logAdminAction($action, $targetType, $targetId, $details = []) {
        if (isset($_SESSION['user_id'])) {
            try {
                $logData = [
                    'admin_id' => $_SESSION['user_id'],
                    'action' => $action,
                    'target_type' => $targetType,
                    'target_id' => $targetId,
                    'details' => json_encode($details),
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
                ];
                
                db()->insert('admin_logs', $logData);
            } catch (\Exception $e) {
                error_log("Failed to log admin action: " . $e->getMessage());
            }
        }
    }
    
    private function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}