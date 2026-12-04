-- Run once on existing BHMSS databases. Back up the database before applying.
ALTER TABLE payments
    ADD COLUMN proof_amount DECIMAL(10,2) NULL AFTER proof_image;
