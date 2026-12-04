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
        return $this->createWithPasswordHash($data);
    }

    public function createWithPasswordHash($data) {
        if (empty($data['password']) || !password_get_info($data['password'])['algo']) {
            return false;
        }
        $role = $data['role'] ?? '';
        $prefix = ['student' => 'SB', 'owner' => 'LL', 'admin' => 'ADMIN'];
        if (!isset($prefix[$role])) {
            return false;
        }

        $connection = $this->db->getConnection();
        $ownsTransaction = !$connection->inTransaction();
        try {
            if ($ownsTransaction) {
                $this->db->beginTransaction();
            }
            $this->db->query("SELECT last_value FROM account_sequences WHERE role = :role FOR UPDATE");
            $this->db->bind('role', $role);
            $sequence = $this->db->single();
            if (!$sequence) {
                throw new RuntimeException('Account ID sequence is missing for role ' . $role);
            }
            $nextValue = (int)$sequence['last_value'] + 1;
            $this->db->query('UPDATE account_sequences SET last_value = :last_value WHERE role = :role');
            $this->db->bind('last_value', $nextValue);
            $this->db->bind('role', $role);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                throw new RuntimeException('Account ID sequence could not be advanced.');
            }
            $data['account_code'] = $prefix[$role] . str_pad((string)$nextValue, $role === 'admin' ? 2 : 5, '0', STR_PAD_LEFT);
            $userId = $this->db->insert($this->table, $data);
            if (!$userId) {
                throw new RuntimeException('User row could not be created.');
            }
            if ($ownsTransaction) {
                $this->db->commit();
            }
            return $userId;
        } catch (Throwable $e) {
            if ($ownsTransaction && $connection->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS account creation failed: ' . $e->getMessage());
            return false;
        }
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
        $this->db->query("SELECT * FROM {$this->table} WHERE email = :email OR account_code = :account_code LIMIT 1");
        $this->db->bind('email', $email);
        $this->db->bind('account_code', $email);
        $result = $this->db->single();
        return $result ?: null;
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
