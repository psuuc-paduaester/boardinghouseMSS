<?php
/**
 * One-time password recovery codes.
 */
class PasswordReset {
    private $db;
    private $table = 'password_reset_tokens';

    public function __construct() {
        $this->db = getDB();
    }

    public function issueCode($userId, $code) {
        if ((int)$userId < 1 || !preg_match('/\A[0-9]{6}\z/', (string)$code)) {
            return false;
        }

        try {
            $this->db->query("INSERT INTO {$this->table} (user_id, token_hash, expires_at, attempts)
                              VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)
                              ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash),
                                  expires_at = VALUES(expires_at), attempts = 0, created_at = CURRENT_TIMESTAMP");
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            $this->db->bind('token_hash', password_hash((string)$code, PASSWORD_DEFAULT));
            $stored = $this->db->execute();
            if (!$stored) {
                error_log('BHMSS password reset code could not be stored.');
            }
            return $stored;
        } catch (Throwable $e) {
            error_log('BHMSS password reset code could not be stored: ' . $e->getMessage());
            return false;
        }
    }

    public function resetPassword($userId, $code, $password) {
        if ((int)$userId < 1 || !preg_match('/\A[0-9]{6}\z/', (string)$code) || !is_string($password)) {
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $connection = $this->db->getConnection();

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT t.token_hash, t.expires_at, t.attempts, (t.expires_at > NOW()) AS is_fresh
                              FROM {$this->table} t
                              JOIN users u ON u.id = t.user_id
                              WHERE t.user_id = :user_id AND u.status = 'active'
                              FOR UPDATE");
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            $reset = $this->db->single();
            if (!$reset) {
                $this->db->rollBack();
                return false;
            }

            if ((int)$reset['attempts'] >= 5 || empty($reset['is_fresh'])) {
                $this->db->query("DELETE FROM {$this->table} WHERE user_id = :user_id");
                $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
                $this->db->execute();
                $this->db->commit();
                return false;
            }

            if (!password_verify((string)$code, $reset['token_hash'])) {
                $this->db->query("UPDATE {$this->table} SET attempts = attempts + 1 WHERE user_id = :user_id");
                $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
                if (!$this->db->execute()) {
                    throw new RuntimeException('Failed password reset attempt could not be recorded.');
                }
                $this->db->commit();
                return false;
            }

            $this->db->query("UPDATE users SET password = :password WHERE id = :user_id AND status = 'active'");
            $this->db->bind('password', $passwordHash);
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                throw new RuntimeException('User password could not be updated.');
            }

            $this->db->query("DELETE FROM {$this->table} WHERE user_id = :user_id");
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            if (!$this->db->execute()) {
                throw new RuntimeException('Password reset code could not be consumed.');
            }
            return $this->db->commit();
        } catch (Throwable $e) {
            if ($connection->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS password reset failed: ' . $e->getMessage());
            return false;
        }
    }

    public function invalidateCode($userId) {
        if ((int)$userId < 1) {
            return false;
        }
        return $this->db->delete($this->table, ['user_id' => (int)$userId]);
    }
}
