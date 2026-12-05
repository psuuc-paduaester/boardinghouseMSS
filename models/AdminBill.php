<?php
/**
 * Administrator-issued bills payable to the administration.
 */

class AdminBill {
    private $db;
    private $table = 'admin_bills';

    public function __construct() {
        $this->db = getDB();
    }

    public function getBillableUsers() {
        $sql = "SELECT u.id, u.role, u.email,
                       COALESCE(NULLIF(CONCAT_WS(' ', s.first_name, s.last_name), ''),
                                NULLIF(CONCAT_WS(' ', o.first_name, o.last_name), ''),
                                u.email) AS display_name
                FROM users u
                LEFT JOIN students s ON s.user_id = u.id
                LEFT JOIN owners o ON o.user_id = u.id
                WHERE u.status = 'active' AND u.role IN ('student', 'owner')
                ORDER BY u.role, display_name";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function getByUserId($userId) {
        $this->db->query("SELECT b.*,
                                 CASE WHEN b.status = 'unpaid' AND b.due_date < CURDATE()
                                      THEN 'overdue' ELSE b.status END AS display_status
                          FROM {$this->table} b
                          JOIN users recipient ON recipient.id = b.recipient_user_id
                          WHERE b.recipient_user_id = :user_id
                            AND recipient.status = 'active'
                            AND recipient.role IN ('student', 'owner')
                          ORDER BY b.created_at DESC");
        $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getForUser($id, $userId) {
        $this->db->query("SELECT b.*,
                                 CASE WHEN b.status = 'unpaid' AND b.due_date < CURDATE()
                                      THEN 'overdue' ELSE b.status END AS display_status
                          FROM {$this->table} b
                          JOIN users recipient ON recipient.id = b.recipient_user_id
                          WHERE b.id = :id AND b.recipient_user_id = :user_id
                            AND recipient.status = 'active'
                            AND recipient.role IN ('student', 'owner')
                          LIMIT 1");
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
        return $this->db->single() ?: null;
    }

    public function getById($id) {
        $this->db->query("SELECT b.*,
                                 CASE WHEN b.status = 'unpaid' AND b.due_date < CURDATE()
                                      THEN 'overdue' ELSE b.status END AS display_status,
                                 recipient.role AS recipient_role, recipient.email AS recipient_email,
                                 COALESCE(NULLIF(CONCAT_WS(' ', s.first_name, s.last_name), ''),
                                          NULLIF(CONCAT_WS(' ', o.first_name, o.last_name), ''),
                                          recipient.email) AS recipient_name
                          FROM {$this->table} b
                          JOIN users recipient ON recipient.id = b.recipient_user_id
                          LEFT JOIN students s ON s.user_id = recipient.id
                          LEFT JOIN owners o ON o.user_id = recipient.id
                          WHERE b.id = :id
                          LIMIT 1");
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->single() ?: null;
    }

    public function getAll() {
        $this->db->query("SELECT b.*,
                                 CASE WHEN b.status = 'unpaid' AND b.due_date < CURDATE()
                                      THEN 'overdue' ELSE b.status END AS display_status,
                                 recipient.role AS recipient_role, recipient.email AS recipient_email,
                                 COALESCE(NULLIF(CONCAT_WS(' ', s.first_name, s.last_name), ''),
                                          NULLIF(CONCAT_WS(' ', o.first_name, o.last_name), ''),
                                          recipient.email) AS recipient_name
                          FROM {$this->table} b
                          JOIN users recipient ON recipient.id = b.recipient_user_id
                          LEFT JOIN students s ON s.user_id = recipient.id
                          LEFT JOIN owners o ON o.user_id = recipient.id
                          ORDER BY (b.proof_status = 'submitted') DESC, b.created_at DESC");
        return $this->db->resultSet();
    }

    public function createBatch($recipientUserIds, $recipientScope, $batchToken, $adminUserId, $title, $description, $amount, $dueDate) {
        $title = trim((string)$title);
        $description = trim((string)$description);
        if (!in_array($recipientScope, ['all', 'students', 'owners', 'selected'], true)) {
            return false;
        }
        $amountCents = (int)round((float)$amount * 100);
        $due = DateTime::createFromFormat('!Y-m-d', (string)$dueDate);
        $dateErrors = DateTime::getLastErrors();
        if (!preg_match('/\A[a-f0-9]{32}\z/', (string)$batchToken)
            || $title === '' || strlen($title) > 150 || strlen($description) > 2000
            || $amountCents < 1 || $amountCents > 1000000000
            || !$due || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count']))
            || $due->format('Y-m-d') !== $dueDate || $dueDate < date('Y-m-d')) {
            return false;
        }

        $normalizedRecipientIds = [];
        foreach (is_array($recipientUserIds) ? $recipientUserIds : [] as $recipientUserId) {
            if (!is_scalar($recipientUserId)) {
                return false;
            }
            $recipientUserId = filter_var($recipientUserId, FILTER_VALIDATE_INT);
            if ($recipientUserId === false || $recipientUserId < 1) {
                return false;
            }
            $normalizedRecipientIds[] = (int)$recipientUserId;
        }
        $recipientUserIds = array_values(array_unique($normalizedRecipientIds));
        if ($recipientScope === 'selected' && empty($recipientUserIds)) {
            return false;
        }

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT id FROM users
                              WHERE id = :admin_id AND role = 'admin' AND status = 'active'
                              FOR UPDATE");
            $this->db->bind('admin_id', (int)$adminUserId, PDO::PARAM_INT);
            if (!$this->db->single()) {
                $this->db->rollBack();
                return false;
            }

            if ($recipientScope === 'all') {
                $this->db->query("SELECT id, role FROM users
                                  WHERE status = 'active' AND role IN ('student', 'owner')
                                  ORDER BY id FOR UPDATE");
            } elseif (in_array($recipientScope, ['students', 'owners'], true)) {
                $this->db->query("SELECT id, role FROM users
                                  WHERE status = 'active' AND role = :recipient_role
                                  ORDER BY id FOR UPDATE");
                $this->db->bind('recipient_role', $recipientScope === 'students' ? 'student' : 'owner');
            } else {
                $placeholders = [];
                foreach ($recipientUserIds as $index => $userId) {
                    $placeholders[] = ':recipient_' . $index;
                }
                $this->db->query("SELECT id, role FROM users
                                  WHERE id IN (" . implode(', ', $placeholders) . ")
                                    AND status = 'active' AND role IN ('student', 'owner')
                                  ORDER BY id FOR UPDATE");
                foreach ($recipientUserIds as $index => $userId) {
                    $this->db->bind('recipient_' . $index, $userId, PDO::PARAM_INT);
                }
            }
            $recipients = $this->db->resultSet();
            if (empty($recipients)
                || ($recipientScope === 'selected' && count($recipients) !== count($recipientUserIds))) {
                $this->db->rollBack();
                return false;
            }

            $this->db->query("SELECT id FROM {$this->table}
                              WHERE batch_token = :batch_token LIMIT 1 FOR UPDATE");
            $this->db->bind('batch_token', $batchToken);
            if ($this->db->single()) {
                $this->db->rollBack();
                return false;
            }

            $amountValue = number_format($amountCents / 100, 2, '.', '');
            foreach (array_chunk($recipients, 400) as $chunk) {
                $valueSql = [];
                foreach ($chunk as $index => $recipient) {
                    $valueSql[] = '(:batch_' . $index . ', :recipient_' . $index
                        . ', :admin_' . $index . ', :title_' . $index
                        . ', :description_' . $index . ', :amount_' . $index
                        . ', :due_date_' . $index . ')';
                }
                $this->db->query("INSERT INTO {$this->table}
                                  (batch_token, recipient_user_id, created_by, title, description, amount, due_date)
                                  VALUES " . implode(', ', $valueSql));
                foreach ($chunk as $index => $recipient) {
                    $this->db->bind('batch_' . $index, $batchToken);
                    $this->db->bind('recipient_' . $index, (int)$recipient['id'], PDO::PARAM_INT);
                    $this->db->bind('admin_' . $index, (int)$adminUserId, PDO::PARAM_INT);
                    $this->db->bind('title_' . $index, $title);
                    $this->db->bind('description_' . $index, $description);
                    $this->db->bind('amount_' . $index, $amountValue);
                    $this->db->bind('due_date_' . $index, $dueDate);
                }
                if (!$this->db->execute() || $this->db->rowCount() !== count($chunk)) {
                    $error = $this->db->getError();
                    $this->db->rollBack();
                    error_log('BHMSS admin bill batch insert failed: ' . $error);
                    return false;
                }
            }

            if (!$this->db->commit()) {
                return false;
            }
            return ['count' => count($recipients), 'recipients' => $recipients];
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS admin bill batch failed: ' . $e->getMessage());
            return false;
        }
    }

    public function submitProof($id, $userId, $method, $otherMethod, $reference, $proofImage) {
        $allowedMethods = ['Cash', 'GCash', 'Bank Transfer', 'Other'];
        $otherMethod = trim((string)$otherMethod);
        $reference = trim((string)$reference);
        if (!in_array($method, $allowedMethods, true)
            || ($method === 'Other' && ($otherMethod === '' || strlen($otherMethod) > 100))
            || strlen($reference) > 100
            || !preg_match('/\A[a-f0-9]{32}\.(pdf|jpg|png|webp)\z/', (string)$proofImage)) {
            return false;
        }

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT id FROM users
                              WHERE id = :user_id AND status = 'active'
                                AND role IN ('student', 'owner')
                              FOR UPDATE");
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            if (!$this->db->single()) {
                $this->db->rollBack();
                return false;
            }

            $this->db->query("UPDATE {$this->table}
                              SET payment_method = :method,
                                  payment_method_other = :other_method,
                                  reference_number = :reference,
                                  proof_image = :proof_image,
                                  proof_status = 'submitted',
                                  reviewed_by = NULL,
                                  reviewed_at = NULL,
                                  review_notes = NULL
                              WHERE id = :id AND recipient_user_id = :user_id
                                AND status IN ('unpaid', 'overdue')
                                AND proof_status IN ('none', 'rejected')");
            $this->db->bind('method', $method);
            $this->db->bind('other_method', $method === 'Other' ? $otherMethod : null);
            $this->db->bind('reference', $reference);
            $this->db->bind('proof_image', $proofImage);
            $this->db->bind('id', (int)$id, PDO::PARAM_INT);
            $this->db->bind('user_id', (int)$userId, PDO::PARAM_INT);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS admin bill proof submission failed: ' . $e->getMessage());
            return false;
        }
    }

    public function reviewProof($id, $decision, $adminUserId, $notes = '') {
        if (!in_array($decision, ['approved', 'rejected'], true)
            || !is_string($notes) || strlen($notes) > 2000) {
            return false;
        }
        $notes = trim($notes);

        try {
            $this->db->beginTransaction();
            $this->db->query("SELECT id FROM users
                              WHERE id = :admin_id AND role = 'admin' AND status = 'active'
                              FOR UPDATE");
            $this->db->bind('admin_id', (int)$adminUserId, PDO::PARAM_INT);
            if (!$this->db->single()) {
                $this->db->rollBack();
                return false;
            }

            $this->db->query("SELECT amount, status, proof_status
                              FROM {$this->table} WHERE id = :id FOR UPDATE");
            $this->db->bind('id', (int)$id, PDO::PARAM_INT);
            $bill = $this->db->single();
            if (!$bill || $bill['proof_status'] !== 'submitted'
                || in_array($bill['status'], ['paid', 'cancelled'], true)) {
                $this->db->rollBack();
                return false;
            }

            if ($decision === 'approved') {
                $this->db->query("UPDATE {$this->table}
                                  SET amount_paid = amount, status = 'paid', paid_date = CURDATE(),
                                      proof_status = 'approved', reviewed_by = :admin_id,
                                      reviewed_at = NOW(), review_notes = :notes
                                  WHERE id = :id AND proof_status = 'submitted'");
            } else {
                $this->db->query("UPDATE {$this->table}
                                  SET proof_status = 'rejected', reviewed_by = :admin_id,
                                      reviewed_at = NOW(), review_notes = :notes
                                  WHERE id = :id AND proof_status = 'submitted'");
            }
            $this->db->bind('admin_id', (int)$adminUserId, PDO::PARAM_INT);
            $this->db->bind('notes', trim((string)$notes));
            $this->db->bind('id', (int)$id, PDO::PARAM_INT);
            if (!$this->db->execute() || $this->db->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            return $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->getConnection()->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('BHMSS admin bill proof review failed: ' . $e->getMessage());
            return false;
        }
    }
}
