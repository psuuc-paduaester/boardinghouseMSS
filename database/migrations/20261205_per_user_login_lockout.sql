-- Run once against an existing BHMSS database before deploying this revision.
-- Fresh installations should import database/schema.sql instead.
ALTER TABLE users
    ADD COLUMN failed_login_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER status,
    ADD COLUMN login_locked_until DATETIME NULL AFTER failed_login_attempts;

UPDATE settings
SET setting_value = '3'
WHERE setting_key = 'max_login_attempts';
