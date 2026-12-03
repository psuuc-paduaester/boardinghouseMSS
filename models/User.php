<?php
/**
 * User Model
 * Boarding House Management System
 */

class User {
    private $db;
    private $table = 'users';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get user by email
     */
    public function getByEmail($email) {
        $result = $this->db->select($this->table, ['email' => $email]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($email, $password) {
        $user = $this->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    /**
     * Get all users
     */
    public function getAll($role = '', $status = '', $limit = '') {
        $conditions = [];
        if (!empty($role)) $conditions['role'] = $role;
        if (!empty($status)) $conditions['status'] = $status;
        
        return $this->db->select($this->table, $conditions, 'created_at DESC', $limit);
    }
    
    /**
     * Count users
     */
    public function count($role = '', $status = '') {
        $conditions = [];
        if (!empty($role)) $conditions['role'] = $role;
        if (!empty($status)) $conditions['status'] = $status;
        
        return $this->db->count($this->table, $conditions);
    }
    
    /**
     * Update status
     */
    public function updateStatus($id, $status) {
        return $this->db->update($this->table, ['status' => $status], ['id' => $id]);
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        $conditions = ['email' => $email];
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email AND id != :excludeId";
            $this->db->query($sql);
            $this->db->bind('email', $email);
            $this->db->bind('excludeId', $excludeId);
            $result = $this->db->single();
            return $result['count'] > 0;
        }
        return $this->db->exists($this->table, $conditions);
    }
    
    /**
     * Get users by role
     */
    public function getByRole($role) {
        $this->db->query("SELECT * FROM {$this->table} WHERE role = :role ORDER BY created_at DESC");
        $this->db->bind('role', $role);
        return $this->db->resultSet();
    }
}
