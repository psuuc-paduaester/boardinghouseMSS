<?php
/**
 * Student Model
 * Boarding House Management System
 */

class Student {
    private $db;
    private $table = 'students';
    private $userTable = 'users';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new student
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get student by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get student by user ID
     */
    public function getByUserId($userId) {
        $result = $this->db->select($this->table, ['user_id' => $userId]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get student by student ID
     */
    public function getByStudentId($studentId) {
        $result = $this->db->select($this->table, ['student_id' => $studentId]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Update student
     */
    public function update($id, $data) {
        unset($data['student_id']);
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete student
     */
    public function delete($id) {
        $student = $this->getById($id);
        if ($student) {
            // Delete associated user
            $this->db->delete($this->userTable, ['id' => $student['user_id']]);
            return $this->db->delete($this->table, ['id' => $id]);
        }
        return false;
    }
    
    /**
     * Get all students
     */
    public function getAll($search = '', $limit = '', $offset = '') {
        $sql = "SELECT s.*, u.email, u.status as user_status, u.created_at as registered_at 
                FROM {$this->table} s 
                JOIN {$this->userTable} u ON s.user_id = u.id";
        
        $conditions = [];
        if (!empty($search)) {
            $conditions[] = "(s.first_name LIKE :search OR s.last_name LIKE :search2 OR s.student_id LIKE :search3 OR u.email LIKE :search4)";
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $sql .= " ORDER BY s.created_at DESC";
        
        if (!empty($limit)) {
            $sql .= " LIMIT :limit";
            if (!empty($offset)) {
                $sql .= " OFFSET :offset";
            }
        }
        
        $this->db->query($sql);
        
        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $this->db->bind('search', $searchTerm);
            $this->db->bind('search2', $searchTerm);
            $this->db->bind('search3', $searchTerm);
            $this->db->bind('search4', $searchTerm);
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
     * Count students
     */
    public function count($search = '') {
        if (!empty($search)) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} s 
                    JOIN {$this->userTable} u ON s.user_id = u.id
                    WHERE s.first_name LIKE :search OR s.last_name LIKE :search2 OR s.student_id LIKE :search3 OR u.email LIKE :search4";
            
            $this->db->query($sql);
            $searchTerm = "%{$search}%";
            $this->db->bind('search', $searchTerm);
            $this->db->bind('search2', $searchTerm);
            $this->db->bind('search3', $searchTerm);
            $this->db->bind('search4', $searchTerm);
        } else {
            $sql = "SELECT COUNT(*) as count FROM {$this->table}";
            $this->db->query($sql);
        }
        
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }
    
    /**
     * Get UniFAST scholars
     */
    public function getUnifastScholars() {
        $this->db->query("SELECT s.*, u.email FROM {$this->table} s 
                          JOIN {$this->userTable} u ON s.user_id = u.id 
                          WHERE s.is_unifast_scholar = 1 
                          ORDER BY s.last_name ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Get verified residents
     */
    public function getVerifiedResidents() {
        $this->db->query("SELECT s.*, u.email FROM {$this->table} s 
                          JOIN {$this->userTable} u ON s.user_id = u.id 
                          WHERE s.residency_verified = 1 
                          ORDER BY s.last_name ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Verify residency
     */
    public function verifyResidency($id) {
        return $this->db->update($this->table, [
            'residency_verified' => 1,
            'verified_at' => date('Y-m-d')
        ], ['id' => $id]);
    }
    
    /**
     * Get students with active reservations
     */
    public function getStudentsWithReservations() {
        $this->db->query("SELECT DISTINCT s.*, u.email, r.status as reservation_status,
                          bh.name as boarding_house_name
                          FROM {$this->table} s 
                          JOIN {$this->userTable} u ON s.user_id = u.id
                          JOIN reservations r ON s.id = r.student_id
                          JOIN boarding_houses bh ON r.boarding_house_id = bh.id
                          WHERE r.status = 'approved'
                          ORDER BY s.last_name ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Update profile
     */
    public function updateProfile($id, $data) {
        unset($data['student_id']);
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Check if student ID exists
     */
    public function studentIdExists($studentId, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE student_id = :student_id AND id != :exclude_id";
            $this->db->query($sql);
            $this->db->bind('student_id', $studentId);
            $this->db->bind('exclude_id', $excludeId);
            $result = $this->db->single();
            return $result['count'] > 0;
        }
        
        $result = $this->db->select($this->table, ['student_id' => $studentId]);
        return !empty($result);
    }
}
