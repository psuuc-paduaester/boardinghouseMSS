-- Run once on existing BHMSS databases. Back up the database before applying.
ALTER TABLE payments
    ADD COLUMN proof_reviewed_by INT NULL AFTER proof_status,
    ADD COLUMN proof_reviewed_at TIMESTAMP NULL AFTER proof_reviewed_by,
    ADD COLUMN proof_review_notes TEXT NULL AFTER proof_reviewed_at,
    ADD CONSTRAINT fk_payment_proof_reviewer
        FOREIGN KEY (proof_reviewed_by) REFERENCES users(id) ON DELETE SET NULL;
