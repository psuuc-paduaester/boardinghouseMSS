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
                          WHERE p.target_role = 'student' AND p.student_id = :student_id AND p.approval_status = 'approved'
                          ORDER BY p.due_date DESC");
        $this->db->bind('student_id', $studentId);
        return $this->db->resultSet();
    }
    
    /**
     * Get payments by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        $this->db->query("SELECT p.*, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                          s.student_id AS student_id_number,
                          CONCAT(o.first_name, ' ', o.last_name) AS owner_name,
                          CASE WHEN p.target_role = 'owner' THEN CONCAT(o.first_name, ' ', o.last_name)
                               ELSE CONCAT(s.first_name, ' ', s.last_name) END AS recipient_name
                          FROM {$this->table} p
                          LEFT JOIN students s ON p.student_id = s.id
                          LEFT JOIN owners o ON p.owner_id = o.id
                                                    WHERE p.boarding_house_id = :boarding_house_id AND p.target_role = 'student'
                          ORDER BY p.due_date DESC");
        $this->db->bind('boarding_house_id', $boardingHouseId);
        return $this->db->resultSet();
    }

    /** List approved owner-addressed charges for the authenticated owner. */
    public function getByOwnerId($ownerId) {
        $this->db->query("SELECT p.*, bh.name AS boarding_house_name,
                          CONCAT(o.first_name, ' ', o.last_name) AS owner_name
                          FROM {$this->table} p
                          JOIN owners o ON p.owner_id = o.id
                          JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                          WHERE p.target_role = 'owner' AND p.owner_id = :owner_id
                            AND p.approval_status = 'approved'
                          ORDER BY p.due_date DESC");
        $this->db->bind('owner_id', $ownerId);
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

    /** Return the full charge including any active penalty. */
    public function getTotalDue($payment) {
        return max(0, (float)($payment['amount'] ?? 0) + (float)($payment['penalty_amount'] ?? 0));
    }
    
    /**
     * Get all payments
     */
    public function getAll($filters = [], $limit = '', $offset = '') {
        $sql = "SELECT p.*, s.first_name as student_first_name, s.last_name as student_last_name,
            s.student_id, CONCAT(o.first_name, ' ', o.last_name) AS owner_name,
            CASE WHEN p.target_role = 'owner' THEN CONCAT(o.first_name, ' ', o.last_name)
                 ELSE CONCAT(s.first_name, ' ', s.last_name) END AS recipient_name,
            u.email AS owner_email, bh.name as boarding_house_name, r.move_in_date
                FROM {$this->table} p
            LEFT JOIN students s ON p.student_id = s.id
            LEFT JOIN owners o ON p.owner_id = o.id
            LEFT JOIN users u ON o.user_id = u.id
                JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                LEFT JOIN reservations r ON p.reservation_id = r.id
                WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
        }
        if (!empty($filters['student_id'])) {
            $sql .= " AND p.student_id = :student_id";
        }
        if (!empty($filters['owner_id'])) {
            $sql .= " AND p.owner_id = :owner_id";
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
        if (!empty($filters['approval_status'])) {
            $sql .= " AND p.approval_status = :approval_status";
        }
        
        $sql .= " ORDER BY (p.approval_status = 'pending') DESC, p.created_at DESC";
        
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
        if (!empty($filters['owner_id'])) {
            $this->db->bind('owner_id', $filters['owner_id']);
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
        if (!empty($filters['approval_status'])) {
            $this->db->bind('approval_status', $filters['approval_status']);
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
            $this->db->query("SELECT amount, amount_paid, penalty_amount, status, approval_status FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $payment = $this->db->single();
            if (!$payment || $payment['status'] === 'paid' || $payment['approval_status'] !== 'approved') {
                $this->db->rollBack();
                return false;
            }

            $dueCents = (int)round(((float)$payment['amount'] + (float)($payment['penalty_amount'] ?? 0)) * 100);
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

    /** Create a payment/charge request that is hidden from students until approved. */
    public function createOwnerSubmission($data) {
        $data['target_role'] = 'student';
        $data['amount_paid'] = 0;
        $data['status'] = 'unpaid';
        $data['approval_status'] = 'pending';
        return $this->db->insert($this->table, $data);
    }

    /** Create an immediately payable charge issued directly by an administrator. */
    public function createAdminCharge($data) {
        if (!in_array($data['target_role'] ?? '', ['student', 'owner'], true)) {
            return false;
        }
        $data['amount_paid'] = 0;
        $data['penalty_amount'] = 0;
        $data['status'] = 'unpaid';
        $data['approval_status'] = 'approved';
        $data['reviewed_by'] = null;
        $data['reviewed_at'] = null;
        return $this->db->insert($this->table, $data);
    }

    /** Approve or reject an owner-submitted payment request exactly once. */
    public function reviewSubmission($id, $decision, $adminId, $notes = '') {
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return false;
        }
        $this->db->query("UPDATE {$this->table}
                          SET approval_status = :approval_status, reviewed_by = :reviewed_by,
                              reviewed_at = NOW(), review_notes = :review_notes
                          WHERE id = :id AND approval_status = 'pending'");
        $this->db->bind('approval_status', $decision);
        $this->db->bind('reviewed_by', $adminId);
        $this->db->bind('review_notes', $notes);
        $this->db->bind('id', $id);
        return $this->db->execute() && $this->db->rowCount() === 1;
    }

    /** Apply one administrator-approved flat penalty to an unsettled payment. */
    public function applyPenalty($id, $amount, $reason, $adminId) {
        $penaltyCents = (int)round((float)$amount * 100);
        $reason = trim((string)$reason);
        if ($penaltyCents < 1 || $penaltyCents > 100000000 || $reason === '' || strlen($reason) > 500) {
            return false;
        }

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT amount, amount_paid, penalty_amount, status, approval_status, due_date
                              FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $payment = $this->db->single();
            if (!$payment || $payment['approval_status'] !== 'approved'
                || in_array($payment['status'], ['paid', 'cancelled'], true)
                || (float)($payment['penalty_amount'] ?? 0) > 0) {
                $this->db->rollBack();
                return false;
            }

            $this->db->query("UPDATE {$this->table}
                              SET penalty_amount = :penalty_amount, penalty_note = :penalty_note,
                                  penalty_applied_by = :admin_id, penalty_applied_at = NOW(),
                                  penalty_cancelled_by = NULL, penalty_cancelled_at = NULL,
                                  penalty_cancel_reason = NULL,
                                  status = CASE WHEN due_date < CURDATE() THEN 'overdue'
                                      WHEN amount_paid > 0 THEN 'partial' ELSE 'unpaid' END
                              WHERE id = :id AND approval_status = 'approved'
                                AND status NOT IN ('paid', 'cancelled') AND penalty_amount = 0");
            $this->db->bind('penalty_amount', number_format($penaltyCents / 100, 2, '.', ''));
            $this->db->bind('penalty_note', $reason);
            $this->db->bind('admin_id', $adminId);
            $this->db->bind('id', $id);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS penalty application failed: ' . $e->getMessage());
            return false;
        }
    }

    /** Cancel a penalty only before any payment has been allocated to it. */
    public function cancelPenalty($id, $reason, $adminId) {
        $reason = trim((string)$reason);
        if ($reason === '' || strlen($reason) > 500) {
            return false;
        }

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT amount, amount_paid, penalty_amount, status, approval_status
                              FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $id);
            $payment = $this->db->single();
            if (!$payment || $payment['approval_status'] !== 'approved'
                || (float)($payment['penalty_amount'] ?? 0) <= 0
                || in_array($payment['status'], ['cancelled'], true)
                || (float)$payment['amount_paid'] > (float)$payment['amount']) {
                $this->db->rollBack();
                return false;
            }

            $basePaid = (float)$payment['amount_paid'] >= (float)$payment['amount'];
            $status = $basePaid ? 'paid' : ((strtotime($payment['due_date'] ?? '') < strtotime(date('Y-m-d')))
                ? 'overdue' : ((float)$payment['amount_paid'] > 0 ? 'partial' : 'unpaid'));
            $this->db->query("UPDATE {$this->table}
                              SET penalty_amount = 0, penalty_cancelled_by = :admin_id,
                                  penalty_cancelled_at = NOW(), penalty_cancel_reason = :reason,
                                  status = :status,
                                  paid_date = CASE WHEN :is_paid = 1 THEN COALESCE(paid_date, CURDATE()) ELSE paid_date END
                              WHERE id = :id AND approval_status = 'approved' AND penalty_amount > 0
                                AND status <> 'cancelled' AND amount_paid <= amount");
            $this->db->bind('admin_id', $adminId);
            $this->db->bind('reason', $reason);
            $this->db->bind('status', $status);
            $this->db->bind('is_paid', $basePaid ? 1 : 0, PDO::PARAM_INT);
            $this->db->bind('id', $id);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS penalty cancellation failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get overdue payments
     */
    public function getOverdue() {
        $this->db->query("SELECT p.*, s.first_name, s.last_name, o.first_name AS owner_first_name,
                  o.last_name AS owner_last_name, bh.name as bh_name
                          FROM {$this->table} p
                  LEFT JOIN students s ON p.student_id = s.id
                  LEFT JOIN owners o ON p.owner_id = o.id
                          JOIN boarding_houses bh ON p.boarding_house_id = bh.id
                          WHERE p.approval_status = 'approved' AND p.status IN ('unpaid', 'partial') AND p.due_date < CURDATE()
                          ORDER BY p.due_date ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Update overdue status
     */
    public function updateOverdueStatus() {
        $this->db->query("UPDATE {$this->table} 
                          SET status = 'overdue' 
                          WHERE approval_status = 'approved' AND status IN ('unpaid', 'partial') AND due_date < CURDATE()");
        return $this->db->execute();
    }
    
    /**
     * Get statistics
     */
    public function getStats($boardingHouseId = '', $year = '') {
        $sql = "SELECT 
                SUM(CASE WHEN target_role = 'student' THEN amount_paid ELSE 0 END) as total_collected,
                SUM(CASE WHEN target_role = 'student' AND status = 'overdue' THEN amount + penalty_amount - amount_paid ELSE 0 END) as total_overdue,
                SUM(CASE WHEN target_role = 'student' AND status IN ('unpaid', 'partial') THEN amount + penalty_amount - amount_paid ELSE 0 END) as total_unpaid,
                COUNT(CASE WHEN target_role = 'student' AND status = 'paid' THEN 1 END) as paid_count,
                COUNT(CASE WHEN target_role = 'student' AND status = 'overdue' THEN 1 END) as overdue_count,
                COUNT(CASE WHEN target_role = 'student' AND status IN ('unpaid', 'partial') THEN 1 END) as unpaid_count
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
                          SUM(CASE WHEN target_role = 'student' THEN amount_paid ELSE 0 END) as collected,
                          SUM(CASE WHEN target_role = 'student' AND status = 'overdue' THEN amount + penalty_amount - amount_paid ELSE 0 END) as overdue,
                          SUM(CASE WHEN target_role = 'student' AND status IN ('unpaid', 'partial') THEN amount + penalty_amount - amount_paid ELSE 0 END) as unpaid
                          FROM {$this->table}
                          WHERE target_role = 'student' AND YEAR(due_date) = :year
                          GROUP BY MONTH(due_date)
                          ORDER BY month", ['year' => $year]);
        return $this->db->resultSet();
    }
    
    /**
     * Get balance for student
     */
    public function getStudentBalance($studentId) {
        $this->db->query("SELECT 
                          SUM(GREATEST(amount + penalty_amount - amount_paid, 0)) as balance
                          FROM {$this->table}
                          WHERE target_role = 'student' AND student_id = :student_id AND approval_status = 'approved'");
        $this->db->bind('student_id', $studentId);
        $result = $this->db->single();
        return $result['balance'] ?? 0;
    }
}
