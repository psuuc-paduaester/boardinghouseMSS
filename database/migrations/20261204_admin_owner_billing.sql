-- Run once after the payment penalty migration on existing databases.
-- Back up the database before applying. Fresh installs already have these fields in schema.sql.
ALTER TABLE payments
    DROP FOREIGN KEY payments_ibfk_1,
    DROP FOREIGN KEY payments_ibfk_2,
    MODIFY COLUMN reservation_id INT NULL,
    MODIFY COLUMN student_id INT NULL,
    ADD COLUMN target_role ENUM('student', 'owner') NOT NULL DEFAULT 'student' AFTER id,
    ADD COLUMN owner_id INT NULL AFTER student_id,
    ADD CONSTRAINT fk_payment_owner_recipient FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
    ADD INDEX idx_payment_recipient (target_role, student_id, owner_id);
