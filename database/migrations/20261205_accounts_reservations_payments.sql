-- Run once on existing BHMSS databases. Back up the database before applying.
ALTER TABLE users
    ADD COLUMN account_code VARCHAR(20) NULL AFTER role,
    ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER status;

CREATE TABLE account_sequences (
    role ENUM('student', 'owner', 'admin') PRIMARY KEY,
    last_value INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

SET @student_sequence = 0;
UPDATE users SET account_code = CONCAT('SB', LPAD(@student_sequence := @student_sequence + 1, 5, '0'))
WHERE role = 'student' ORDER BY id;
SET @owner_sequence = 0;
UPDATE users SET account_code = CONCAT('LL', LPAD(@owner_sequence := @owner_sequence + 1, 5, '0'))
WHERE role = 'owner' ORDER BY id;
SET @admin_sequence = 0;
UPDATE users SET account_code = CONCAT('ADMIN', LPAD(@admin_sequence := @admin_sequence + 1, 2, '0'))
WHERE role = 'admin' ORDER BY id;

ALTER TABLE users
    MODIFY account_code VARCHAR(20) NOT NULL,
    ADD UNIQUE KEY uq_users_account_code (account_code);

INSERT INTO account_sequences (role, last_value)
SELECT 'student', COUNT(*) FROM users WHERE role = 'student';
INSERT INTO account_sequences (role, last_value)
SELECT 'owner', COUNT(*) FROM users WHERE role = 'owner';
INSERT INTO account_sequences (role, last_value)
SELECT 'admin', COUNT(*) FROM users WHERE role = 'admin';

ALTER TABLE students
    MODIFY student_id VARCHAR(9),
    MODIFY year_level VARCHAR(20) NULL;

ALTER TABLE reservations
    MODIFY status ENUM('pending', 'approved', 'rejected', 'cancelled', 'terminated', 'completed', 'expired') DEFAULT 'pending',
    ADD COLUMN termination_status ENUM('none', 'pending', 'approved', 'rejected') NOT NULL DEFAULT 'none' AFTER admin_notes,
    ADD COLUMN termination_reason TEXT NULL AFTER termination_status,
    ADD COLUMN termination_requested_by ENUM('student', 'owner') NULL AFTER termination_reason,
    ADD COLUMN termination_requested_at TIMESTAMP NULL AFTER termination_requested_by,
    ADD COLUMN termination_reviewed_by INT NULL AFTER termination_requested_at,
    ADD COLUMN termination_reviewed_at TIMESTAMP NULL AFTER termination_reviewed_by,
    ADD CONSTRAINT fk_reservation_termination_reviewer FOREIGN KEY (termination_reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    ADD INDEX idx_termination_status (termination_status);

ALTER TABLE boarding_houses
    ADD COLUMN gcash_qr_image VARCHAR(255) NULL AFTER images,
    ADD COLUMN bank_qr_image VARCHAR(255) NULL AFTER gcash_qr_image;

ALTER TABLE payments
    ADD COLUMN scheduled_date DATE NULL AFTER due_date,
    ADD COLUMN schedule_status ENUM('none', 'pending', 'approved', 'rejected') NOT NULL DEFAULT 'none' AFTER scheduled_date,
    ADD COLUMN schedule_reviewed_by INT NULL AFTER schedule_status,
    ADD COLUMN schedule_reviewed_at TIMESTAMP NULL AFTER schedule_reviewed_by,
    ADD COLUMN payment_method_other VARCHAR(100) NULL AFTER payment_method,
    ADD COLUMN proof_image VARCHAR(255) NULL AFTER receipt_image,
    ADD COLUMN proof_status ENUM('none', 'submitted', 'approved', 'rejected') NOT NULL DEFAULT 'none' AFTER proof_image,
    ADD INDEX idx_payment_proof_status (proof_status),
    ADD CONSTRAINT fk_payment_schedule_reviewer FOREIGN KEY (schedule_reviewed_by) REFERENCES users(id) ON DELETE SET NULL;

UPDATE settings
SET setting_value = '3'
WHERE setting_key = 'max_login_attempts';
