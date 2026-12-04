<?php
/**
 * AutoUpdater - Automatic Data Synchronization Service
 * Boarding House Management System
 * 
 * This service handles automatic data updates including:
 * - Payment overdue status
 * - Room occupancy synchronization
 * - Boarding house rating calculations
 * - Reservation status updates
 */

class AutoUpdater {
    private $db;
    private $lastUpdate;
    private $updateInterval = 60;
    
    public function __construct() {
        $this->db = getDB();
        $this->lastUpdate = $_SESSION['last_auto_update'] ?? 0;
    }
    
    /**
     * Check if update is needed
     */
    public function needsUpdate() {
        return (time() - (int)$this->lastUpdate) >= $this->updateInterval;
    }
    
    /**
     * Run all automatic updates
     */
    public function runAllUpdates() {
        if (!$this->needsUpdate()) {
            return false;
        }
        
        $results = [
            'payments' => $this->updateOverduePayments(),
            'occupancy' => $this->syncRoomOccupancy(),
            'ratings' => $this->updateBoardingHouseRatings(),
            'reservations' => $this->updateExpiredReservations()
        ];
        
        // Update last update time
        $_SESSION['last_auto_update'] = time();
        $this->lastUpdate = $_SESSION['last_auto_update'];
        
        return $results;
    }
    
    /**
     * Force run updates - bypass interval check
     */
    public function forceUpdate() {
        $_SESSION['last_auto_update'] = 0;
        $this->lastUpdate = 0;
        return $this->runAllUpdates();
    }
    
    /**
     * Update overdue payment status
     */
    public function updateOverduePayments() {
        try {
            $sql = "UPDATE payments 
                    SET status = 'overdue' 
                    WHERE status IN ('unpaid', 'partial') 
                    AND due_date < CURDATE()";
            
            $this->db->query($sql);
            $this->db->execute();
            
            return [
                'success' => true,
                'message' => 'Overdue payments updated'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Synchronize room occupancy based on approved reservations
     */
    public function syncRoomOccupancy() {
        try {
            $sql = "UPDATE rooms r
                    LEFT JOIN (
                        SELECT room_id, COUNT(*) AS approved_count
                        FROM reservations
                        WHERE status = 'approved'
                        GROUP BY room_id
                    ) occupancy ON occupancy.room_id = r.id
                    SET r.current_occupancy = COALESCE(occupancy.approved_count, 0),
                        r.is_available = CASE
                            WHEN COALESCE(occupancy.approved_count, 0) < r.capacity THEN 1
                            ELSE 0
                        END";
            $this->db->query($sql);
            if (!$this->db->execute()) {
                throw new RuntimeException('Room occupancy synchronization failed.');
            }
            
            return [
                'success' => true,
                'message' => 'Room occupancy synchronized'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Update boarding house ratings based on feedback
     */
    public function updateBoardingHouseRatings() {
        try {
            $sql = "UPDATE boarding_houses bh 
                    SET 
                        bh.rating = (
                            SELECT AVG(f.rating) 
                            FROM feedback f 
                            WHERE f.boarding_house_id = bh.id 
                            AND f.status = 'approved'
                        ),
                        bh.total_ratings = (
                            SELECT COUNT(*) 
                            FROM feedback f 
                            WHERE f.boarding_house_id = bh.id 
                            AND f.status = 'approved'
                        )";
            
            $this->db->query($sql);
            $this->db->execute();
            
            return [
                'success' => true,
                'message' => 'Boarding house ratings updated'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Update expired reservations
     */
    public function updateExpiredReservations() {
        try {
            $sql = "UPDATE reservations 
                    SET status = 'expired' 
                    WHERE status = 'approved' 
                    AND move_out_date < CURDATE()";
            
            $this->db->query($sql);
            $this->db->execute();
            
            return [
                'success' => true,
                'message' => 'Expired reservations updated'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Get system statistics (refreshed data)
     */
    public function getSystemStats() {
        $stats = [];
        
        $result = $this->db->single("SELECT COUNT(*) as count FROM students");
        $stats['total_students'] = $result['count'] ?? 0;
        
        $result = $this->db->single("SELECT COUNT(*) as count FROM boarding_houses WHERE accreditation_status = 'approved'");
        $stats['total_boarding_houses'] = $result['count'] ?? 0;
        
        $result = $this->db->single("SELECT COUNT(*) as count FROM reservations WHERE status = 'approved'");
        $stats['active_reservations'] = $result['count'] ?? 0;
        
        $result = $this->db->single("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'");
        $stats['pending_reservations'] = $result['count'] ?? 0;
        
        $result = $this->db->single("SELECT COUNT(*) as count FROM payments WHERE status = 'overdue'");
        $stats['overdue_payments'] = $result['count'] ?? 0;
        
        $result = $this->db->single("SELECT
            COALESCE(SUM(capacity), 0) AS total_capacity,
            (SELECT COUNT(*)
             FROM reservations res
             JOIN rooms occupied_room ON occupied_room.id = res.room_id
             WHERE res.status = 'approved') AS total_occupancy
            FROM rooms");
        $stats['total_capacity'] = $result['total_capacity'] ?? 0;
        $stats['total_occupancy'] = $result['total_occupancy'] ?? 0;
        $stats['occupancy_rate'] = $stats['total_capacity'] > 0 ? round(($stats['total_occupancy'] / $stats['total_capacity']) * 100) : 0;
        
        return $stats;
    }
}

/**
 * Quick function to run auto-update
 */
function runAutoUpdate() {
    $updater = new AutoUpdater();
    return $updater->runAllUpdates();
}

/**
 * Get fresh system stats
 */
function getFreshStats() {
    $updater = new AutoUpdater();
    return $updater->getSystemStats();
}

/**
 * Get Admin Dashboard Stats (API)
 */
function getAdminStatsAPI() {
    $db = getDB();
    $stats = [];
    
    $result = $db->single("SELECT COUNT(*) as count FROM students");
    $stats['total_students'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM boarding_houses WHERE accreditation_status = 'approved'");
    $stats['total_boarding_houses'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM boarding_houses WHERE accreditation_status = 'pending'");
    $stats['pending_accreditations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations");
    $stats['total_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'");
    $stats['pending_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE status = 'approved'");
    $stats['active_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM payments");
    $stats['total_payments'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM payments WHERE status = 'overdue'");
    $stats['overdue_payments'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM rooms");
    $stats['total_rooms'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT
        COALESCE(SUM(capacity), 0) AS total_capacity,
        (SELECT COUNT(*)
         FROM reservations res
         JOIN rooms occupied_room ON occupied_room.id = res.room_id
         WHERE res.status = 'approved') AS total_occupancy
        FROM rooms");
    $stats['total_capacity'] = $result['total_capacity'] ?? 0;
    $stats['total_occupancy'] = $result['total_occupancy'] ?? 0;
    $stats['occupancy_rate'] = $stats['total_capacity'] > 0 ? round(($stats['total_occupancy'] / $stats['total_capacity']) * 100) : 0;
    
    return $stats;
}

/**
 * Get Owner Dashboard Stats (API)
 */
function getOwnerStatsAPI($boardingHouseId) {
    $db = getDB();
    $stats = [];
    
    if (!$boardingHouseId) {
        return $stats;
    }
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE boarding_house_id = :bh_id AND status = 'pending'", ['bh_id' => $boardingHouseId]);
    $stats['pending_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) AS count
                           FROM rooms r
                           WHERE r.boarding_house_id = :bh_id AND r.is_available = 1
                             AND (SELECT COUNT(*) FROM reservations res
                                  WHERE res.room_id = r.id AND res.status = 'approved') < r.capacity",
                          ['bh_id' => $boardingHouseId]);
    $stats['available_rooms'] = $result['count'] ?? 0;

    $result = $db->single("SELECT
                               COUNT(*) AS total_rooms,
                               COALESCE(SUM(capacity), 0) AS total_capacity,
                               (SELECT COUNT(*)
                                FROM reservations res
                                JOIN rooms occupied_room ON occupied_room.id = res.room_id
                                WHERE occupied_room.boarding_house_id = :occupancy_bh_id
                                  AND res.status = 'approved') AS total_occupancy
                           FROM rooms
                           WHERE boarding_house_id = :bh_id",
                          ['occupancy_bh_id' => $boardingHouseId, 'bh_id' => $boardingHouseId]);
    $stats['total_rooms'] = $result['total_rooms'] ?? 0;
    $stats['total_capacity'] = $result['total_capacity'] ?? 0;
    $stats['active_tenants'] = $result['total_occupancy'] ?? 0;
    $stats['occupancy_rate'] = $stats['total_capacity'] > 0
        ? round(($stats['active_tenants'] / $stats['total_capacity']) * 100)
        : 0;
    
    $result = $db->single("SELECT COALESCE(SUM(amount_paid), 0) as total FROM payments WHERE boarding_house_id = :bh_id AND target_role = 'student' AND status = 'paid' AND YEAR(paid_date) = YEAR(CURDATE()) AND MONTH(paid_date) = MONTH(CURDATE())", ['bh_id' => $boardingHouseId]);
    $stats['monthly_revenue'] = $result['total'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM payments WHERE boarding_house_id = :bh_id AND target_role = 'student' AND status IN ('unpaid', 'partial', 'overdue')", ['bh_id' => $boardingHouseId]);
    $stats['pending_payments'] = $result['count'] ?? 0;
    
    return $stats;
}

/**
 * Get Student Dashboard Stats (API)
 */
function getStudentStatsAPI($studentId) {
    $db = getDB();
    $stats = [];
    
    if (!$studentId) {
        return $stats;
    }
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE student_id = :student_id", ['student_id' => $studentId]);
    $stats['total_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE student_id = :student_id AND status = 'approved'", ['student_id' => $studentId]);
    $stats['active_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM reservations WHERE student_id = :student_id AND status = 'pending'", ['student_id' => $studentId]);
    $stats['pending_reservations'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM payments WHERE student_id = :student_id AND approval_status = 'approved'", ['student_id' => $studentId]);
    $stats['total_payments'] = $result['count'] ?? 0;
    
    $result = $db->single("SELECT COALESCE(SUM(GREATEST(amount + penalty_amount - amount_paid, 0)), 0) as total FROM payments WHERE student_id = :student_id AND approval_status = 'approved' AND status IN ('unpaid', 'partial', 'overdue')", ['student_id' => $studentId]);
    $stats['balance'] = $result['total'] ?? 0;
    
    $result = $db->single("SELECT COUNT(*) as count FROM payments WHERE student_id = :student_id AND approval_status = 'approved' AND status = 'overdue'", ['student_id' => $studentId]);
    $stats['overdue_payments'] = $result['count'] ?? 0;
    
    return $stats;
}

/**
 * Get Notifications (API)
 */
function getNotificationsAPI($userId, $limit = 10) {
    $db = getDB();
    $db->query("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit");
    $db->bind('user_id', $userId);
    $db->bind('limit', $limit, PDO::PARAM_INT);
    return $db->resultSet();
}

/**
 * Get Unread Notification Count (API)
 */
function getUnreadNotificationCountAPI($userId) {
    $db = getDB();
    $result = $db->single("SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0", ['user_id' => $userId]);
    return $result['count'] ?? 0;
}

