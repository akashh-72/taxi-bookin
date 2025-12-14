<?php
/**
 * Admin Panel Controller
 */

namespace Controllers;

class AdminController extends Controller {
    public function index() {
        // Check authentication and admin role
        auth();
        role('admin');
        
        $dashboardStats = $this->getDashboardStats();
        $recentRides = $this->getRecentRides(10);
        $activeDrivers = $this->getActiveDrivers();
        $systemHealth = $this->getSystemHealth();
        
        return $this->view('admin/dashboard', [
            'dashboardStats' => $dashboardStats,
            'recentRides' => $recentRides,
            'activeDrivers' => $activeDrivers,
            'systemHealth' => $systemHealth,
            'title' => 'Admin Dashboard'
        ]);
    }
    
    public function users() {
        auth();
        role('admin');
        
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $role = $_GET['role'] ?? '';
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $users = $this->getUsers($search, $role, $limit, $offset);
        $totalUsers = $this->getUsersCount($search, $role);
        $totalPages = ceil($totalUsers / $limit);
        
        return $this->view('admin/users', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'role' => $role,
            'title' => 'User Management'
        ]);
    }
    
    public function rides() {
        auth();
        role('admin');
        
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $rides = $this->getRides($search, $status, $dateFrom, $dateTo, $limit, $offset);
        $totalRides = $this->getRidesCount($search, $status, $dateFrom, $dateTo);
        $totalPages = ceil($totalRides / $limit);
        $rideStatuses = $this->getRideStatuses();
        
        return $this->view('admin/rides', [
            'rides' => $rides,
            'totalRides' => $totalRides,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'rideStatuses' => $rideStatuses,
            'title' => 'Ride Management'
        ]);
    }
    
    public function payments() {
        auth();
        role('admin');
        
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $payments = $this->getPayments($search, $status, $dateFrom, $dateTo, $limit, $offset);
        $totalPayments = $this->getPaymentsCount($search, $status, $dateFrom, $dateTo);
        $totalPages = ceil($totalPayments / $limit);
        $paymentStatuses = $this->getPaymentStatuses();
        
        return $this->view('admin/payments', [
            'payments' => $payments,
            'totalPayments' => $totalPayments,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'paymentStatuses' => $paymentStatuses,
            'title' => 'Payment Management'
        ]);
    }
    
    public function reviews() {
        auth();
        role('admin');
        
        $page = (int)($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $rating = $_GET['rating'] ?? '';
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $reviews = $this->getReviews($search, $rating, $limit, $offset);
        $totalReviews = $this->getReviewsCount($search, $rating);
        $totalPages = ceil($totalReviews / $limit);
        
        return $this->view('admin/reviews', [
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'rating' => $rating,
            'title' => 'Review Management'
        ]);
    }
    
    public function metrics() {
        auth();
        role('admin');
        
        $period = $_GET['period'] ?? '7days'; // 7days, 30days, 90days
        
        $metrics = $this->getMetrics($period);
        
        return $this->view('admin/metrics', [
            'metrics' => $metrics,
            'period' => $period,
            'title' => 'System Metrics'
        ]);
    }
    
    public function updateRideStatus($rideId) {
        auth();
        role('admin');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        $validation = Middleware::validate($input, [
            'status_id:required|numeric',
            'reason:max:500'
        ]);
        
        if (!empty($validation)) {
            return $this->json(['error' => 'Validation failed', 'details' => $validation], 400);
        }
        
        try {
            db()->beginTransaction();
            
            // Check if ride exists
            $ride = db()->fetch("SELECT * FROM rides WHERE id = ?", [$rideId]);
            
            if (!$ride) {
                db()->rollback();
                return $this->json(['error' => 'Ride not found'], 404);
            }
            
            // Validate status transition
            $validTransition = $this->validateStatusTransition($ride['ride_status_id'], $input['status_id']);
            
            if (!$validTransition) {
                db()->rollback();
                return $this->json(['error' => 'Invalid status transition'], 400);
            }
            
            $updateData = ['ride_status_id' => $input['status_id']];
            
            // Set completion timestamp if marking as completed
            if ($input['status_id'] == 4) { // completed status
                $updateData['completed_at'] = date('Y-m-d H:i:s');
            }
            
            // Add cancellation reason if cancelling
            if ($input['status_id'] == 5 && !empty($input['reason'])) { // cancelled status
                $updateData['cancellation_reason'] = $input['reason'];
            }
            
            $updated = db()->update('rides', $updateData, 'id = ?', [$rideId]);
            
            if ($updated) {
                db()->commit();
                
                $this->logAdminAction('ride_status_updated', 'ride', $rideId, [
                    'admin_id' => $_SESSION['user_id'],
                    'old_status' => $ride['ride_status_id'],
                    'new_status' => $input['status_id'],
                    'reason' => $input['reason'] ?? ''
                ]);
                
                return $this->json([
                    'success' => true,
                    'message' => 'Ride status updated successfully'
                ]);
            } else {
                db()->rollback();
                return $this->json(['error' => 'Failed to update ride status'], 500);
            }
            
        } catch (\Exception $e) {
            db()->rollback();
            error_log("Error updating ride status: " . $e->getMessage());
            return $this->json(['error' => 'Internal server error'], 500);
        }
    }
    
    public function refundPayment($paymentId) {
        auth();
        role('admin');
        
        if (!$this->isAjax()) {
            return $this->json(['error' => 'Invalid request'], 400);
        }
        
        csrf();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        $validation = Middleware::validate($input, [
            'refund_amount:required|numeric|min:0',
            'reason:required|max:500'
        ]);
        
        if (!empty($validation)) {
            return $this->json(['error' => 'Validation failed', 'details' => $validation], 400);
        }
        
        try {
            db()->beginTransaction();
            
            // Check if payment exists and can be refunded
            $payment = db()->fetch(
                "SELECT * FROM payments WHERE id = ? AND status = 'completed'", 
                [$paymentId]
            );
            
            if (!$payment) {
                db()->rollback();
                return $this->json(['error' => 'Payment not found or cannot be refunded'], 404);
            }
            
            if ($input['refund_amount'] > $payment['amount']) {
                db()->rollback();
                return $this->json(['error' => 'Refund amount cannot exceed original payment amount'], 400);
            }
            
            // Update payment with refund details
            $updateData = [
                'status' => 'refunded',
                'refund_amount' => $input['refund_amount'],
                'refund_reason' => $input['reason'],
                'refunded_at' => date('Y-m-d H:i:s')
            ];
            
            $updated = db()->update('payments', $updateData, 'id = ?', [$paymentId]);
            
            if ($updated) {
                db()->commit();
                
                $this->logAdminAction('payment_refunded', 'payment', $paymentId, [
                    'admin_id' => $_SESSION['user_id'],
                    'original_amount' => $payment['amount'],
                    'refund_amount' => $input['refund_amount'],
                    'reason' => $input['reason']
                ]);
                
                return $this->json([
                    'success' => true,
                    'message' => 'Payment refunded successfully'
                ]);
            } else {
                db()->rollback();
                return $this->json(['error' => 'Failed to process refund'], 500);
            }
            
        } catch (\Exception $e) {
            db()->rollback();
            error_log("Error processing refund: " . $e->getMessage());
            return $this->json(['error' => 'Internal server error'], 500);
        }
    }
    
    private function getDashboardStats() {
        try {
            $today = date('Y-m-d');
            $thisWeek = date('Y-m-d', strtotime('-7 days'));
            $thisMonth = date('Y-m-d', strtotime('-30 days'));
            
            // Total users by role
            $usersByRole = db()->fetchAll("
                SELECT role, COUNT(*) as count 
                FROM users 
                GROUP BY role
            ");
            
            $usersStats = [];
            foreach ($usersByRole as $row) {
                $usersStats[$row['role']] = (int)$row['count'];
            }
            
            // Today's stats
            $todayStats = db()->fetch("
                SELECT 
                    COUNT(*) as total_rides,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN 1 ELSE 0 END) as completed_rides,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN r.total_fare ELSE 0 END) as total_revenue,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN r.driver_earnings ELSE 0 END) as driver_payouts
                FROM rides r
                JOIN ride_status rs ON r.ride_status_id = rs.id
                WHERE DATE(r.created_at) = ?
            ", [$today]) ?: ['total_rides' => 0, 'completed_rides' => 0, 'total_revenue' => 0, 'driver_payouts' => 0];
            
            // Active drivers (drivers with rides in the last hour)
            $activeDrivers = db()->fetchOne("
                SELECT COUNT(DISTINCT driver_id) as count
                FROM rides r
                JOIN ride_status rs ON r.ride_status_id = rs.id
                WHERE rs.status_name IN ('confirmed', 'in_progress', 'arriving')
                AND r.updated_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
            ") ?: ['count' => 0];
            
            // Weekly revenue trend
            $weeklyRevenue = db()->fetchAll("
                SELECT 
                    DATE(created_at) as date,
                    SUM(CASE WHEN rs.status_name = 'completed' THEN total_fare ELSE 0 END) as revenue
                FROM rides r
                JOIN ride_status rs ON r.ride_status_id = rs.id
                WHERE r.created_at >= ?
                GROUP BY DATE(r.created_at)
                ORDER BY date ASC
            ", [$thisWeek]);
            
            return [
                'users' => [
                    'total' => array_sum($usersStats),
                    'customers' => $usersStats['customer'] ?? 0,
                    'drivers' => $usersStats['driver'] ?? 0,
                    'admins' => $usersStats['admin'] ?? 0
                ],
                'today' => [
                    'total_rides' => (int)$todayStats['total_rides'],
                    'completed_rides' => (int)$todayStats['completed_rides'],
                    'total_revenue' => (float)$todayStats['total_revenue'],
                    'driver_payouts' => (float)$todayStats['driver_payouts']
                ],
                'active_drivers' => (int)$activeDrivers['count'],
                'weekly_revenue' => $weeklyRevenue ?: []
            ];
            
        } catch (\Exception $e) {
            error_log("Error fetching dashboard stats: " . $e->getMessage());
            return [
                'users' => ['total' => 0, 'customers' => 0, 'drivers' => 0, 'admins' => 0],
                'today' => ['total_rides' => 0, 'completed_rides' => 0, 'total_revenue' => 0, 'driver_payouts' => 0],
                'active_drivers' => 0,
                'weekly_revenue' => []
            ];
        }
    }
    
    private function getUsers($search = '', $role = '', $limit = 20, $offset = 0) {
        $sql = "
            SELECT u.*, 
                   COUNT(r.id) as total_rides,
                   SUM(CASE WHEN rs.status_name = 'completed' THEN 1 ELSE 0 END) as completed_rides
            FROM users u
            LEFT JOIN rides r ON u.id = r.customer_id
            LEFT JOIN ride_status rs ON r.ride_status_id = rs.id
        ";
        
        $params = [];
        $conditions = [];
        
        if (!empty($search)) {
            $conditions[] = "(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($role)) {
            $conditions[] = "u.role = ?";
            $params[] = $role;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $sql .= " GROUP BY u.id ORDER BY u.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            return db()->fetchAll($sql, $params) ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching users: " . $e->getMessage());
            return [];
        }
    }
    
    private function getUsersCount($search = '', $role = '') {
        $sql = "SELECT COUNT(*) as count FROM users u";
        $params = [];
        $conditions = [];
        
        if (!empty($search)) {
            $conditions[] = "(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($role)) {
            $conditions[] = "u.role = ?";
            $params[] = $role;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        try {
            $result = db()->fetch($sql, $params);
            return (int)($result['count'] ?? 0);
        } catch (\Exception $e) {
            error_log("Error counting users: " . $e->getMessage());
            return 0;
        }
    }
    
    private function getRides($search = '', $status = '', $dateFrom = '', $dateTo = '', $limit = 20, $offset = 0) {
        $sql = "
            SELECT r.*, 
                   c.name as customer_name, c.email as customer_email,
                   d.name as driver_name,
                   v.make, v.model, v.license_plate,
                   rs.status_name, rs.display_name
            FROM rides r
            JOIN users c ON r.customer_id = c.id
            LEFT JOIN users d ON r.driver_id = d.id
            LEFT JOIN vehicles v ON r.vehicle_id = v.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
        ";
        
        $params = [];
        $conditions = [];
        
        if (!empty($search)) {
            $conditions[] = "(c.name LIKE ? OR c.email LIKE ? OR d.name LIKE ? OR r.pickup_address LIKE ? OR r.destination_address LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($status)) {
            $conditions[] = "rs.status_name = ?";
            $params[] = $status;
        }
        
        if (!empty($dateFrom)) {
            $conditions[] = "DATE(r.scheduled_at) >= ?";
            $params[] = $dateFrom;
        }
        
        if (!empty($dateTo)) {
            $conditions[] = "DATE(r.scheduled_at) <= ?";
            $params[] = $dateTo;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $sql .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            return db()->fetchAll($sql, $params) ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching rides: " . $e->getMessage());
            return [];
        }
    }
    
    private function getRidesCount($search = '', $status = '', $dateFrom = '', $dateTo = '') {
        $sql = "
            SELECT COUNT(*) as count 
            FROM rides r
            JOIN users c ON r.customer_id = c.id
            LEFT JOIN users d ON r.driver_id = d.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
        ";
        
        $params = [];
        $conditions = [];
        
        if (!empty($search)) {
            $conditions[] = "(c.name LIKE ? OR c.email LIKE ? OR d.name LIKE ? OR r.pickup_address LIKE ? OR r.destination_address LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($status)) {
            $conditions[] = "rs.status_name = ?";
            $params[] = $status;
        }
        
        if (!empty($dateFrom)) {
            $conditions[] = "DATE(r.scheduled_at) >= ?";
            $params[] = $dateFrom;
        }
        
        if (!empty($dateTo)) {
            $conditions[] = "DATE(r.scheduled_at) <= ?";
            $params[] = $dateTo;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        try {
            $result = db()->fetch($sql, $params);
            return (int)($result['count'] ?? 0);
        } catch (\Exception $e) {
            error_log("Error counting rides: " . $e->getMessage());
            return 0;
        }
    }
    
    private function getRecentRides($limit = 10) {
        $sql = "
            SELECT r.*, 
                   c.name as customer_name,
                   d.name as driver_name,
                   rs.display_name as status_display
            FROM rides r
            JOIN users c ON r.customer_id = c.id
            LEFT JOIN users d ON r.driver_id = d.id
            JOIN ride_status rs ON r.ride_status_id = rs.id
            ORDER BY r.created_at DESC
            LIMIT ?
        ";
        
        try {
            return db()->fetchAll($sql, [$limit]) ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching recent rides: " . $e->getMessage());
            return [];
        }
    }
    
    private function getActiveDrivers() {
        $sql = "
            SELECT u.id, u.name, u.email, u.phone,
                   COUNT(r.id) as active_rides,
                   dlt.latitude, dlt.longitude, dlt.updated_at as location_updated
            FROM users u
            LEFT JOIN rides r ON u.id = r.driver_id
            LEFT JOIN ride_status rs ON r.ride_status_id = rs.id
            LEFT JOIN driver_location_tracking dlt ON u.id = dlt.driver_id
            WHERE u.role = 'driver'
            AND rs.status_name IN ('confirmed', 'in_progress', 'arriving')
            AND (dlt.updated_at IS NULL OR dlt.updated_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE))
            GROUP BY u.id
            ORDER BY u.name
        ";
        
        try {
            return db()->fetchAll($sql) ?: [];
        } catch (\Exception $e) {
            error_log("Error fetching active drivers: " . $e->getMessage());
            return [];
        }
    }
    
    private function getSystemHealth() {
        try {
            $dbSize = db()->fetch("
                SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS 'DB Size in MB' 
                FROM information_schema.tables 
                WHERE table_schema = DATABASE()
            ");
            
            $tableStats = db()->fetchAll("
                SELECT table_name, table_rows 
                FROM information_schema.tables 
                WHERE table_schema = DATABASE()
                ORDER BY table_rows DESC
            ");
            
            return [
                'database_size' => $dbSize['DB Size in MB'] ?? 'Unknown',
                'table_stats' => $tableStats ?: []
            ];
        } catch (\Exception $e) {
            error_log("Error fetching system health: " . $e->getMessage());
            return [
                'database_size' => 'Unknown',
                'table_stats' => []
            ];
        }
    }
    
    private function getRideStatuses() {
        try {
            return db()->fetchAll("SELECT * FROM ride_status ORDER BY id");
        } catch (\Exception $e) {
            error_log("Error fetching ride statuses: " . $e->getMessage());
            return [];
        }
    }
    
    private function getPaymentStatuses() {
        return [
            ['name' => 'pending', 'display_name' => 'Pending'],
            ['name' => 'completed', 'display_name' => 'Completed'],
            ['name' => 'failed', 'display_name' => 'Failed'],
            ['name' => 'refunded', 'display_name' => 'Refunded'],
            ['name' => 'cancelled', 'display_name' => 'Cancelled']
        ];
    }
    
    private function getReviews($search = '', $rating = '', $limit = 20, $offset = 0) {
        // Simplified for now - would need proper JOINs in real implementation
        return [];
    }
    
    private function getReviewsCount($search = '', $rating = '') {
        return 0;
    }
    
    private function getPayments($search = '', $status = '', $dateFrom = '', $dateTo = '', $limit = 20, $offset = 0) {
        // Simplified for now - would need proper implementation
        return [];
    }
    
    private function getPaymentsCount($search = '', $status = '', $dateFrom = '', $dateTo = '') {
        return 0;
    }
    
    private function getMetrics($period) {
        // Simplified for now - would need proper analytics implementation
        return [
            'period' => $period,
            'data' => []
        ];
    }
    
    private function validateStatusTransition($fromStatus, $toStatus) {
        $validTransitions = [
            1 => [2, 5], // pending -> confirmed, cancelled
            2 => [3, 5], // confirmed -> in_progress, cancelled
            3 => [4, 5], // in_progress -> completed, cancelled
            4 => [],     // completed -> no transitions
            5 => []      // cancelled -> no transitions
        ];
        
        return in_array($toStatus, $validTransitions[$fromStatus] ?? []);
    }
    
    private function logAdminAction($action, $targetType, $targetId, $details = []) {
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
    
    private function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}