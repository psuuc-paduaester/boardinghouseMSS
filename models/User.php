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
        return $this->verifyUserPassword($user, $password);
    }

    /**
     * Verify a password against a previously loaded user.
     */
    public function verifyUserPassword($user, $password) {
        $passwordHash = is_array($user) ? ($user['password'] ?? null) : null;
        if (is_string($password) && is_string($passwordHash) && $passwordHash !== ''
            && password_verify($password, $passwordHash)) {
            return $user;
        }
        return false;
    }

    /**
     * Return the remaining lockout time for a user, or zero when unlocked.
     */
    public function getLoginLockRemainingSeconds($userId) {
        $this->db->query("SELECT GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), login_locked_until)) AS remaining_seconds
                          FROM {$this->table}
                          WHERE id = :id AND login_locked_until IS NOT NULL AND login_locked_until > NOW()");
        $this->db->bind('id', $userId);
        $result = $this->db->single();
        return max(0, (int)($result['remaining_seconds'] ?? 0));
    }

    /**
     * Atomically record a failed password attempt for one account.
     */
    public function recordFailedLoginAttempt($userId) {
        $connection = $this->db->getConnection();
        $this->db->beginTransaction();

        try {
            $this->db->query("SELECT failed_login_attempts, login_lockout_level, login_locked_until,
                                     (login_locked_until IS NOT NULL AND login_locked_until > NOW()) AS is_locked,
                                     (login_locked_until IS NOT NULL AND login_locked_until <= NOW()) AS lock_expired
                              FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', $userId);
            $user = $this->db->single();
            if (!$user) {
                $this->db->rollBack();
                return false;
            }

            if ((int)$user['is_locked'] === 1) {
                return $this->db->commit();
            }

            $attempts = (int)$user['lock_expired'] === 1
                ? 1
                : min(MAX_LOGIN_ATTEMPTS, (int)$user['failed_login_attempts'] + 1);
            $shouldLock = $attempts >= MAX_LOGIN_ATTEMPTS;
            $lockoutLevel = $shouldLock
                ? min(
                    (int)(LOGIN_LOCKOUT_MAX_SECONDS / LOGIN_LOCKOUT_STEP_SECONDS),
                    (int)$user['login_lockout_level'] + 1
                )
                : (int)$user['login_lockout_level'];
            $duration = $shouldLock ? $lockoutLevel * LOGIN_LOCKOUT_STEP_SECONDS : 0;

            $this->db->query("UPDATE {$this->table}
                              SET failed_login_attempts = :attempts,
                                  login_lockout_level = :lockout_level,
                                  login_locked_until = CASE
                                      WHEN :has_duration = 1 THEN DATE_ADD(NOW(), INTERVAL :duration SECOND)
                                      ELSE NULL
                                  END
                              WHERE id = :id");
            $this->db->bind('attempts', $attempts);
            $this->db->bind('lockout_level', $lockoutLevel);
            $this->db->bind('has_duration', $duration > 0 ? 1 : 0);
            $this->db->bind('duration', $duration);
            $this->db->bind('id', $userId);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                throw new RuntimeException('Failed to persist login attempt state.');
            }

            return $this->db->commit();
        } catch (Throwable $e) {
            if ($connection->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Clear failed login state after a valid password.
     */
    public function clearLoginAttempts($userId) {
        $this->db->query("UPDATE {$this->table}
                          SET failed_login_attempts = 0,
                              login_lockout_level = 0,
                              login_locked_until = NULL
                          WHERE id = :id");
        $this->db->bind('id', $userId);
        return $this->db->execute();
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
