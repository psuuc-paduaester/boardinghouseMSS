-- Run once on installations with the payment review migration already applied.
-- Back up the database before applying. Fresh installs already have these fields in schema.sql.
ALTER TABLE payments
    ADD COLUMN penalty_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER amount_paid,
    ADD COLUMN penalty_note VARCHAR(500) NULL AFTER penalty_amount,
    ADD COLUMN penalty_applied_by INT NULL AFTER penalty_note,
    ADD COLUMN penalty_applied_at TIMESTAMP NULL AFTER penalty_applied_by,
    ADD COLUMN penalty_cancelled_by INT NULL AFTER penalty_applied_at,
    ADD COLUMN penalty_cancelled_at TIMESTAMP NULL AFTER penalty_cancelled_by,
    ADD COLUMN penalty_cancel_reason VARCHAR(500) NULL AFTER penalty_cancelled_at,
    ADD CONSTRAINT fk_payment_penalty_applied_by FOREIGN KEY (penalty_applied_by) REFERENCES users(id) ON DELETE SET NULL,
    ADD CONSTRAINT fk_payment_penalty_cancelled_by FOREIGN KEY (penalty_cancelled_by) REFERENCES users(id) ON DELETE SET NULL;
