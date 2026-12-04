<?php
/**
 * Feedback Model
 * Boarding House Management System
 */

class Feedback {
    private $db;
    private $table = 'feedback';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new feedback
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get feedback by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get feedback by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        $this->db->query("SELECT f.*, s.first_name, s.last_name, s.student_id
                          FROM {$this->table} f
                          JOIN students s ON f.student_id = s.id
                          WHERE f.boarding_house_id = :bh_id AND f.status = 'approved'
                          ORDER BY f.created_at DESC");
        $this->db->bind('bh_id', $boardingHouseId);
        return $this->db->resultSet();
    }
    
    /**
     * Get feedback by student ID
     */
    public function getByStudentId($studentId) {
        $this->db->query("SELECT f.*, bh.name AS boarding_house_name
                          FROM {$this->table} f
                          LEFT JOIN boarding_houses bh ON f.boarding_house_id = bh.id
                          WHERE f.student_id = :student_id
                          ORDER BY f.created_at DESC");
        $this->db->bind('student_id', $studentId);
        return $this->db->resultSet();
    }
    
    /**
     * Update feedback
     */
    public function update($id, $data) {
        $feedback = $this->getById($id);
        if (!$feedback || !$this->db->update($this->table, $data, ['id' => $id])) {
            return false;
        }
        if ($feedback['status'] === 'approved') {
            return (new BoardingHouse())->updateRating($feedback['boarding_house_id']);
        }
        return true;
    }
    
    /**
     * Delete feedback
     */
    public function delete($id) {
        $feedback = $this->getById($id);
        if (!$feedback || !$this->db->delete($this->table, ['id' => $id])) {
            return false;
        }
        if ($feedback['status'] === 'approved') {
            return (new BoardingHouse())->updateRating($feedback['boarding_house_id']);
        }
        return true;
    }
    
    /**
     * Get all feedback
     */
    public function getAll($filters = [], $limit = '', $offset = '') {
        $sql = "SELECT f.*, s.first_name, s.last_name, s.student_id, bh.name as boarding_house_name
                FROM {$this->table} f
                JOIN students s ON f.student_id = s.id
                JOIN boarding_houses bh ON f.boarding_house_id = bh.id
                WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND f.status = :status";
        }
        if (!empty($filters['boarding_house_id'])) {
            $sql .= " AND f.boarding_house_id = :boarding_house_id";
        }
        
        $sql .= " ORDER BY f.created_at DESC";
        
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
     * Count feedback
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} f WHERE 1=1";
        
        if (!empty($filters['status'])) {
            $sql .= " AND f.status = :status";
        }
        
        $this->db->query($sql);
        
        if (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        
        $result = $this->db->single();
        return $result['count'];
    }
    
    /**
     * Approve feedback
     */
    public function approve($id) {
        $this->db->query("UPDATE {$this->table} SET status = 'approved' WHERE id = :id AND status = 'pending'");
        $this->db->bind('id', $id);
        if (!$this->db->execute() || $this->db->rowCount() !== 1) {
            return false;
        }
        $feedback = $this->getById($id);
        return $feedback && (new BoardingHouse())->updateRating($feedback['boarding_house_id']);
    }
    
    /**
     * Hide feedback
     */
    public function hide($id) {
        $feedback = $this->getById($id);
        if (!$feedback || $feedback['status'] !== 'approved'
            || !$this->db->update($this->table, ['status' => 'hidden'], ['id' => $id])) {
            return false;
        }
        return (new BoardingHouse())->updateRating($feedback['boarding_house_id']);
    }
    
    /**
     * Check if student already reviewed
     */
    public function hasReviewed($studentId, $boardingHouseId) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE student_id = :student_id AND boarding_house_id = :bh_id";
        $this->db->query($sql);
        $this->db->bind('student_id', $studentId);
        $this->db->bind('bh_id', $boardingHouseId);
        $result = $this->db->single();
        return $result['count'] > 0;
    }
    
    /**
     * Get pending feedback
     */
    public function getPending() {
        return $this->getAll(['status' => 'pending']);
    }
    
    /**
     * Get average rating for boarding house
     */
    public function getAverageRating($boardingHouseId) {
        $this->db->query("SELECT AVG(rating) as avg_rating FROM {$this->table} 
                          WHERE boarding_house_id = :bh_id AND status = 'approved' AND rating IS NOT NULL");
        $this->db->bind('bh_id', $boardingHouseId);
        $result = $this->db->single();
        return $result['avg_rating'] ?? 0;
    }
}
