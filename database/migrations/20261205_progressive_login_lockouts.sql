-- Run once after 20261205_per_user_login_lockout.sql on existing databases.
-- Fresh installations should import database/schema.sql instead.
ALTER TABLE users
    ADD COLUMN login_lockout_level TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER login_locked_until;
