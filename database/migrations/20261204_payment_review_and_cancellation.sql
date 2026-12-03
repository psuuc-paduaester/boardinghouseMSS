-- Run once on installations already migrated through 20261204_finalize_runtime_fields.sql.
-- Back up the database before applying. Fresh databases get these fields from schema.sql.
ALTER TABLE payments
    MODIFY status ENUM('paid', 'partial', 'overdue', 'unpaid', 'cancelled') DEFAULT 'unpaid',
    ADD COLUMN approval_status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'approved' AFTER status,
    ADD COLUMN reviewed_by INT NULL AFTER recorded_by,
    ADD COLUMN reviewed_at TIMESTAMP NULL AFTER reviewed_by,
    ADD COLUMN review_notes TEXT NULL AFTER reviewed_at,
    ADD INDEX idx_payment_approval (approval_status),
    ADD CONSTRAINT fk_payment_reviewed_by FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL;
