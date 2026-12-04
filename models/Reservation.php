<?php
/**
 * Reservation Model
 * Boarding House Management System
 */

class Reservation {
    private $db;
    private $table = 'reservations';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new reservation
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get reservation by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get reservations by student ID
     */
    public function getByStudentId($studentId) {
        $sql = "SELECT r.*, 
                bh.name as boarding_house_name, bh.address as boarding_house_address,
                rm.room_number, rm.room_type
                FROM {$this->table} r
                LEFT JOIN boarding_houses bh ON r.boarding_house_id = bh.id
                LEFT JOIN rooms rm ON r.room_id = rm.id
                WHERE r.student_id = :student_id
                ORDER BY r.created_at DESC";
        
        $this->db->query($sql);
        $this->db->bind('student_id', $studentId);
        
        return $this->db->resultSet();
    }
    
    /**
     * Get reservations by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        return $this->getAll(['boarding_house_id' => $boardingHouseId]);
    }
    
    /**
     * Update reservation
     */
    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete reservation
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Get all reservations
     */
    public function getAll($filters = [], $limit = '', $offset = '') {
        $sql = "SELECT r.*, s.first_name as student_first_name, s.last_name as student_last_name, 
                s.student_id, s.student_id AS student_id_number,
                s.phone as student_phone, s.course, s.year_level,
                bh.name as boarding_house_name, bh.address as boarding_house_address,
                rm.room_number, rm.room_type, rm.price as room_price,
                u.email as student_email
                FROM {$this->table} r
                JOIN students s ON r.student_id = s.id
                JOIN users u ON s.user_id = u.id
                JOIN boarding_houses bh ON r.boarding_house_id = bh.id
                LEFT JOIN rooms rm ON r.room_id = rm.id
                WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND r.status = :status";
        }
        if (!empty($filters['student_id'])) {
            $sql .= " AND r.student_id = :student_id";
        }
        if (!empty($filters['boarding_house_id'])) {
            $sql .= " AND r.boarding_house_id = :boarding_house_id";
        }
        
        $sql .= " ORDER BY r.created_at DESC";
        
        if (!empty($limit)) {
            $sql .= " LIMIT :limit";
            if (!empty($offset)) {
                $sql .= " OFFSET :offset";
            }
        }
        
        $this->db->query($sql);
        
        if (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        if (!empty($filters['student_id'])) {
            $this->db->bind('student_id', $filters['student_id']);
        }
        if (!empty($filters['boarding_house_id'])) {
            $this->db->bind('boarding_house_id', $filters['boarding_house_id']);
        }
        
        if (!empty($limit)) {
            $this->db->bind('limit', (int)$limit, PDO::PARAM_INT);
            if (!empty($offset)) {
                $this->db->bind('offset', (int)$offset, PDO::PARAM_INT);
            }
        }
        
        return $this->db->resultSet();
    }
    
    /**
     * Count reservations
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} r WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND r.status = :status";
        }
        if (!empty($filters['student_id'])) {
            $sql .= " AND r.student_id = :student_id";
        }
        if (!empty($filters['boarding_house_id'])) {
            $sql .= " AND r.boarding_house_id = :boarding_house_id";
        }
        
        $this->db->query($sql);
        
        if (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        if (!empty($filters['student_id'])) {
            $this->db->bind('student_id', $filters['student_id']);
        }
        if (!empty($filters['boarding_house_id'])) {
            $this->db->bind('boarding_house_id', $filters['boarding_house_id']);
        }
        
        $result = $this->db->single();
        return $result['count'];
    }
    
    /**
     * Get pending reservations
     */
    public function getPending($boardingHouseId = '') {
        $filters = ['status' => 'pending'];
        if (!empty($boardingHouseId)) {
            $filters['boarding_house_id'] = $boardingHouseId;
        }
        return $this->getAll($filters);
    }
    
    /**
     * Get active reservations
     */
    public function getActive($boardingHouseId = '') {
        $filters = ['status' => 'approved'];
        if (!empty($boardingHouseId)) {
            $filters['boarding_house_id'] = $boardingHouseId;
        }
        return $this->getAll($filters);
    }
    
    /**
     * Approve reservation
     */
    public function approve($id, $adminId, $notes = '') {
        $this->db->beginTransaction();
        try {
            $this->db->query("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $reservation = $this->db->single();
            if (!$reservation || $reservation['status'] !== 'pending') {
                $this->db->rollBack();
                return false;
            }

            if (!empty($reservation['room_id'])) {
                $this->db->query("SELECT id, boarding_house_id, capacity, is_available
                                  FROM rooms WHERE id = :room_id FOR UPDATE");
                $this->db->bind('room_id', $reservation['room_id']);
                $room = $this->db->single();
                if (!$room || (int)$room['boarding_house_id'] !== (int)$reservation['boarding_house_id']
                    || !(int)$room['is_available']) {
                    $this->db->rollBack();
                    return false;
                }

                $this->db->query("SELECT COUNT(*) AS approved_count
                                  FROM {$this->table}
                                  WHERE room_id = :room_id AND status = 'approved'");
                $this->db->bind('room_id', $reservation['room_id']);
                $occupancy = $this->db->single();
                if ((int)($occupancy['approved_count'] ?? 0) >= (int)$room['capacity']) {
                    $this->db->rollBack();
                    return false;
                }
            }

            $this->db->query("UPDATE {$this->table}
                              SET status = 'approved', approved_by = :approved_by,
                                  approved_at = NOW(), admin_notes = :admin_notes
                              WHERE id = :id AND status = 'pending'");
            $this->db->bind('approved_by', $adminId);
            $this->db->bind('admin_notes', $notes);
            $this->db->bind('id', $id);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }

            if (!empty($reservation['room_id']) && !(new Room())->syncOccupancy($reservation['room_id'])) {
                $this->db->rollBack();
                return false;
            }

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS reservation approval failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Reject reservation
     */
    public function reject($id, $adminId, $notes = '') {
        $this->db->query("UPDATE {$this->table}
                          SET status = 'rejected', approved_by = :approved_by, admin_notes = :admin_notes
                          WHERE id = :id AND status = 'pending'");
        $this->db->bind('approved_by', $adminId);
        $this->db->bind('admin_notes', $notes);
        $this->db->bind('id', $id);
        return $this->db->execute() && $this->db->rowCount() === 1;
    }
    
    /** Admin-only immediate cancellation for non-termination cancellation workflows. */
    public function cancel($id, $studentId = null) {
        $this->db->beginTransaction();
        try {
            $this->db->query("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $reservation = $this->db->single();
            if (!$reservation || !in_array($reservation['status'], ['pending', 'approved'], true)
                || $studentId !== null) {
                $this->db->rollBack();
                return false;
            }
            $this->db->query('SELECT COALESCE(SUM(amount_paid), 0) AS total_paid FROM payments WHERE reservation_id = :reservation_id');
            $this->db->bind('reservation_id', $id);
            $paid = $this->db->single();
            if ((float)($paid['total_paid'] ?? 0) > 0) {
                $this->db->rollBack();
                return false;
            }
            if ($reservation['status'] === 'approved' && !empty($reservation['room_id'])) {
                $this->db->query("SELECT id FROM rooms WHERE id = :room_id FOR UPDATE");
                $this->db->bind('room_id', $reservation['room_id']);
                if (!$this->db->single()) {
                    $this->db->rollBack();
                    return false;
                }
            }
            $this->db->query("UPDATE {$this->table} SET status = 'cancelled' WHERE id = :id");
            $this->db->bind('id', $id);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            if ($reservation['status'] === 'approved' && !empty($reservation['room_id'])
                && !(new Room())->syncOccupancy($reservation['room_id'])) {
                $this->db->rollBack();
                return false;
            }
            $this->db->query("UPDATE payments SET status = 'cancelled', approval_status = 'cancelled',
                              review_notes = 'Reservation cancelled.' WHERE reservation_id = :reservation_id
                              AND amount_paid = 0 AND status <> 'cancelled'");
            $this->db->bind('reservation_id', $id);
            if (!$this->db->execute()) {
                $this->db->rollBack();
                return false;
            }
            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS reservation cancellation failed: ' . $e->getMessage());
            return false;
        }
    }

    public function requestTermination($id, $requestedBy, $reason) {
        if (!in_array($requestedBy, ['student', 'owner'], true) || trim((string)$reason) === '') {
            return false;
        }
        $this->db->query("UPDATE {$this->table}
                          SET termination_status = 'pending', termination_reason = :reason,
                              termination_requested_by = :requested_by, termination_requested_at = NOW(),
                              termination_reviewed_by = NULL, termination_reviewed_at = NULL
                          WHERE id = :id AND status IN ('pending', 'approved')
                            AND termination_status IN ('none', 'rejected')");
        $this->db->bind('reason', trim((string)$reason));
        $this->db->bind('requested_by', $requestedBy);
        $this->db->bind('id', $id);
        return $this->db->execute() && $this->db->rowCount() === 1;
    }

    public function reviewTermination($id, $decision, $adminId, $notes = '') {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return false;
        }
        return $this->finishTermination($id, $decision, $adminId, $notes);
    }

    public function terminateByAdmin($id, $adminId, $reason) {
        if (trim((string)$reason) === '') {
            return false;
        }
        return $this->finishTermination($id, 'approved', $adminId, $reason, true);
    }

    private function finishTermination($id, $decision, $adminId, $notes, $direct = false) {
        $this->db->beginTransaction();
        try {
            $this->db->query("SELECT * FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $reservation = $this->db->single();
            if (!$reservation || !in_array($reservation['status'], ['pending', 'approved'], true)
                || (!$direct && $reservation['termination_status'] !== 'pending')) {
                $this->db->rollBack();
                return false;
            }

            if ($decision === 'approved') {
                if ($reservation['status'] === 'approved' && !empty($reservation['room_id'])) {
                    $this->db->query("SELECT id FROM rooms WHERE id = :room_id FOR UPDATE");
                    $this->db->bind('room_id', $reservation['room_id']);
                    if (!$this->db->single()) {
                        $this->db->rollBack();
                        return false;
                    }
                }
                $reason = $direct ? trim((string)$notes) : (string)$reservation['termination_reason'];
                $this->db->query("UPDATE {$this->table}
                                  SET status = 'terminated', termination_status = 'approved',
                                      termination_reason = :reason, termination_reviewed_by = :admin_id,
                                      termination_reviewed_at = NOW(), admin_notes = :notes
                                  WHERE id = :id");
                $this->db->bind('reason', $reason);
                $this->db->bind('admin_id', $adminId);
                $this->db->bind('notes', trim((string)$notes));
                $this->db->bind('id', $id);
                if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                    $this->db->rollBack();
                    return false;
                }
                if ($reservation['status'] === 'approved' && !empty($reservation['room_id'])
                    && !(new Room())->syncOccupancy($reservation['room_id'])) {
                    $this->db->rollBack();
                    return false;
                }
                $this->db->query("UPDATE payments SET status = 'cancelled', approval_status = 'cancelled',
                                  review_notes = 'Reservation terminated by administrator.'
                                  WHERE reservation_id = :reservation_id AND amount_paid = 0
                                    AND status <> 'cancelled'");
                $this->db->bind('reservation_id', $id);
                if (!$this->db->execute()) {
                    $this->db->rollBack();
                    return false;
                }
            } else {
                $this->db->query("UPDATE {$this->table}
                                  SET termination_status = 'rejected', termination_reviewed_by = :admin_id,
                                      termination_reviewed_at = NOW(), admin_notes = :notes
                                  WHERE id = :id AND termination_status = 'pending'");
                $this->db->bind('admin_id', $adminId);
                $this->db->bind('notes', trim((string)$notes));
                $this->db->bind('id', $id);
                if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                    $this->db->rollBack();
                    return false;
                }
            }
            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS reservation termination failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get statistics
     */
    public function getStats($boardingHouseId = '') {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
                FROM {$this->table}";
        
        if (!empty($boardingHouseId)) {
            $sql .= " WHERE boarding_house_id = :boarding_house_id";
            $this->db->query($sql);
            $this->db->bind('boarding_house_id', $boardingHouseId);
        } else {
            $this->db->query($sql);
        }
        
        return $this->db->single();
    }
}
