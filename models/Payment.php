<?php
/**
 * Payment Model
 * Boarding House Management System
 */

class Payment {
    private $db;
    private $table = 'payments';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new payment
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get payment by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get payments by reservation ID
     */
    public function getByReservationId($reservationId) {
        return $this->db->select($this->table, ['reservation_id' => $reservationId], 'due_date DESC');
    }
    
    /**
     * Get payments by student ID
     */
    public function getByStudentId($studentId) {
        $this->db->query("SELECT p.*, bh.name AS boarding_house_name
                          FROM {$this->table} p
                          JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                          WHERE p.student_id = :student_id
                          ORDER BY p.due_date DESC");
        $this->db->bind('student_id', $studentId);
        return $this->db->resultSet();
    }
    
    /**
     * Get payments by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        $this->db->query("SELECT p.*, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                          s.student_id AS student_id_number
                          FROM {$this->table} p
                          JOIN students s ON p.student_id = s.id
                          WHERE p.boarding_house_id = :boarding_house_id
                          ORDER BY p.due_date DESC");
        $this->db->bind('boarding_house_id', $boardingHouseId);
        return $this->db->resultSet();
    }
    
    /**
     * Update payment
     */
    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete payment
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Get all payments
     */
    public function getAll($filters = [], $limit = '', $offset = '') {
        $sql = "SELECT p.*, s.first_name as student_first_name, s.last_name as student_last_name, 
                s.student_id, bh.name as boarding_house_name, r.move_in_date
                FROM {$this->table} p
                JOIN students s ON p.student_id = s.id
                JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                LEFT JOIN reservations r ON p.reservation_id = r.id
                WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
        }
        if (!empty($filters['student_id'])) {
            $sql .= " AND p.student_id = :student_id";
        }
        if (!empty($filters['boarding_house_id'])) {
            $sql .= " AND p.boarding_house_id = :boarding_house_id";
        }
        if (!empty($filters['month'])) {
            $sql .= " AND p.month_covered = :month";
        }
        if (!empty($filters['year'])) {
            $sql .= " AND YEAR(p.due_date) = :year";
        }
        
        $sql .= " ORDER BY p.due_date DESC";
        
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
        if (!empty($filters['month'])) {
            $this->db->bind('month', $filters['month']);
        }
        if (!empty($filters['year'])) {
            $this->db->bind('year', $filters['year']);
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
     * Count payments
     */
    public function count($filters = []) {
        // Handle string status parameter
        $status = '';
        if (is_string($filters) && !empty($filters)) {
            $status = $filters;
            $filters = [];
        }
        
        $sql = "SELECT COUNT(*) as count FROM {$this->table} p WHERE 1=1";
        
        if (!empty($status)) {
            $sql .= " AND p.status = :status";
        } elseif (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
        }
        
        $this->db->query($sql);
        
        if (!empty($status)) {
            $this->db->bind('status', $status);
        } elseif (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }
    
    /**
     * Record payment
     */
    public function recordPayment($id, $amount, $method, $reference = '', $notes = '') {
        $amountCents = (int)round((float)$amount * 100);
        if ($amountCents <= 0 || !in_array($method, ['Cash', 'GCash', 'Bank Transfer', 'Other'], true)) {
            return false;
        }

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT amount, amount_paid, status FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $payment = $this->db->single();
            if (!$payment || $payment['status'] === 'paid') {
                $this->db->rollBack();
                return false;
            }

            $dueCents = (int)round((float)$payment['amount'] * 100);
            $paidCents = (int)round((float)($payment['amount_paid'] ?? 0) * 100);
            $newPaidCents = $paidCents + $amountCents;
            if ($amountCents > $dueCents - $paidCents) {
                $this->db->rollBack();
                return false;
            }

            $isPaid = $newPaidCents >= $dueCents;
            $updated = $this->db->update($this->table, [
                'amount_paid' => number_format($newPaidCents / 100, 2, '.', ''),
                'paid_date' => $isPaid ? date('Y-m-d') : null,
                'status' => $isPaid ? 'paid' : 'partial',
                'payment_method' => $method,
                'reference_number' => $reference,
                'notes' => $notes
            ], ['id' => $id]);

            if (!$updated) {
                $this->db->rollBack();
                return false;
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS payment recording failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get overdue payments
     */
    public function getOverdue() {
        $this->db->query("SELECT p.*, s.first_name, s.last_name, bh.name as bh_name
                          FROM {$this->table} p
                          JOIN students s ON p.student_id = s.id
                          JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                          WHERE p.status IN ('unpaid', 'partial') AND p.due_date < CURDATE()
                          ORDER BY p.due_date ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Update overdue status
     */
    public function updateOverdueStatus() {
        $this->db->query("UPDATE {$this->table} 
                          SET status = 'overdue' 
                          WHERE status IN ('unpaid', 'partial') AND due_date < CURDATE()");
        return $this->db->execute();
    }
    
    /**
     * Get statistics
     */
    public function getStats($boardingHouseId = '', $year = '') {
        $sql = "SELECT 
                SUM(amount_paid) as total_collected,
                SUM(CASE WHEN status = 'overdue' THEN amount - amount_paid ELSE 0 END) as total_overdue,
                SUM(CASE WHEN status IN ('unpaid', 'partial') THEN amount - amount_paid ELSE 0 END) as total_unpaid,
                COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_count,
                COUNT(CASE WHEN status = 'overdue' THEN 1 END) as overdue_count,
                COUNT(CASE WHEN status IN ('unpaid', 'partial') THEN 1 END) as unpaid_count
                FROM {$this->table} p
                WHERE 1=1";
        
        if (!empty($boardingHouseId)) {
            $sql .= " AND p.boarding_house_id = :boarding_house_id";
        }
        if (!empty($year)) {
            $sql .= " AND YEAR(p.due_date) = :year";
        }
        
        $this->db->query($sql);
        
        if (!empty($boardingHouseId)) {
            $this->db->bind('boarding_house_id', $boardingHouseId);
        }
        if (!empty($year)) {
            $this->db->bind('year', $year);
        }
        
        return $this->db->single();
    }
    
    /**
     * Get monthly summary
     */
    public function getMonthlySummary($year) {
        $this->db->query("SELECT 
                          MONTH(due_date) as month,
                          SUM(amount_paid) as collected,
                          SUM(CASE WHEN status = 'overdue' THEN amount - amount_paid ELSE 0 END) as overdue,
                          SUM(CASE WHEN status IN ('unpaid', 'partial') THEN amount - amount_paid ELSE 0 END) as unpaid
                          FROM {$this->table}
                          WHERE YEAR(due_date) = :year
                          GROUP BY MONTH(due_date)
                          ORDER BY month", ['year' => $year]);
        return $this->db->resultSet();
    }
    
    /**
     * Get balance for student
     */
    public function getStudentBalance($studentId) {
        $this->db->query("SELECT 
                          SUM(GREATEST(amount - amount_paid, 0)) as balance
                          FROM {$this->table}
                          WHERE student_id = :student_id");
        $this->db->bind('student_id', $studentId);
        $result = $this->db->single();
        return $result['balance'] ?? 0;
    }
}
