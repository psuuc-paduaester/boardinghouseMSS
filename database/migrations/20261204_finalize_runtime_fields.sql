-- Run once against an existing BHMSS database before deploying this revision.
-- Fresh installations should import database/schema.sql instead.
ALTER TABLE payments
    ADD COLUMN amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER amount;

UPDATE payments
SET amount_paid = CASE WHEN status = 'paid' THEN amount ELSE 0.00 END;

ALTER TABLE emergency_broadcasts
    MODIFY target_type ENUM('all', 'location', 'boarding_house', 'student', 'owner') DEFAULT 'all';

INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
    ('session_lifetime', '3600', 'integer', 'Session inactivity lifetime in seconds'),
    ('max_login_attempts', '5', 'integer', 'Maximum login failures before lockout'),
    ('lockout_duration', '900', 'integer', 'Login lockout duration in seconds'),
    ('password_min_length', '8', 'integer', 'Minimum password length')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);
