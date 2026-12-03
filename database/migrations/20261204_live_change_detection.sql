-- Application-wide live refresh version marker.
-- Run once on existing installations after backing up the database.
CREATE TABLE IF NOT EXISTS app_change_version (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    version BIGINT UNSIGNED NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO app_change_version (id, version) VALUES (1, 1);

DROP TRIGGER IF EXISTS bhmss_live_users_insert;
CREATE TRIGGER bhmss_live_users_insert AFTER INSERT ON users FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_users_update;
CREATE TRIGGER bhmss_live_users_update AFTER UPDATE ON users FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_users_delete;
CREATE TRIGGER bhmss_live_users_delete AFTER DELETE ON users FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_students_insert;
CREATE TRIGGER bhmss_live_students_insert AFTER INSERT ON students FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_students_update;
CREATE TRIGGER bhmss_live_students_update AFTER UPDATE ON students FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_students_delete;
CREATE TRIGGER bhmss_live_students_delete AFTER DELETE ON students FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_owners_insert;
CREATE TRIGGER bhmss_live_owners_insert AFTER INSERT ON owners FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_owners_update;
CREATE TRIGGER bhmss_live_owners_update AFTER UPDATE ON owners FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_owners_delete;
CREATE TRIGGER bhmss_live_owners_delete AFTER DELETE ON owners FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_boarding_houses_insert;
CREATE TRIGGER bhmss_live_boarding_houses_insert AFTER INSERT ON boarding_houses FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_boarding_houses_update;
CREATE TRIGGER bhmss_live_boarding_houses_update AFTER UPDATE ON boarding_houses FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_boarding_houses_delete;
CREATE TRIGGER bhmss_live_boarding_houses_delete AFTER DELETE ON boarding_houses FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_rooms_insert;
CREATE TRIGGER bhmss_live_rooms_insert AFTER INSERT ON rooms FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_rooms_update;
CREATE TRIGGER bhmss_live_rooms_update AFTER UPDATE ON rooms FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_rooms_delete;
CREATE TRIGGER bhmss_live_rooms_delete AFTER DELETE ON rooms FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_reservations_insert;
CREATE TRIGGER bhmss_live_reservations_insert AFTER INSERT ON reservations FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_reservations_update;
CREATE TRIGGER bhmss_live_reservations_update AFTER UPDATE ON reservations FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_reservations_delete;
CREATE TRIGGER bhmss_live_reservations_delete AFTER DELETE ON reservations FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_payments_insert;
CREATE TRIGGER bhmss_live_payments_insert AFTER INSERT ON payments FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_payments_update;
CREATE TRIGGER bhmss_live_payments_update AFTER UPDATE ON payments FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_payments_delete;
CREATE TRIGGER bhmss_live_payments_delete AFTER DELETE ON payments FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_feedback_insert;
CREATE TRIGGER bhmss_live_feedback_insert AFTER INSERT ON feedback FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_feedback_update;
CREATE TRIGGER bhmss_live_feedback_update AFTER UPDATE ON feedback FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_feedback_delete;
CREATE TRIGGER bhmss_live_feedback_delete AFTER DELETE ON feedback FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_notifications_insert;
CREATE TRIGGER bhmss_live_notifications_insert AFTER INSERT ON notifications FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_notifications_update;
CREATE TRIGGER bhmss_live_notifications_update AFTER UPDATE ON notifications FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_notifications_delete;
CREATE TRIGGER bhmss_live_notifications_delete AFTER DELETE ON notifications FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_emergency_broadcasts_insert;
CREATE TRIGGER bhmss_live_emergency_broadcasts_insert AFTER INSERT ON emergency_broadcasts FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_emergency_broadcasts_update;
CREATE TRIGGER bhmss_live_emergency_broadcasts_update AFTER UPDATE ON emergency_broadcasts FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_emergency_broadcasts_delete;
CREATE TRIGGER bhmss_live_emergency_broadcasts_delete AFTER DELETE ON emergency_broadcasts FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_inspections_insert;
CREATE TRIGGER bhmss_live_inspections_insert AFTER INSERT ON inspections FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_inspections_update;
CREATE TRIGGER bhmss_live_inspections_update AFTER UPDATE ON inspections FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_inspections_delete;
CREATE TRIGGER bhmss_live_inspections_delete AFTER DELETE ON inspections FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_activity_logs_insert;
CREATE TRIGGER bhmss_live_activity_logs_insert AFTER INSERT ON activity_logs FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_activity_logs_update;
CREATE TRIGGER bhmss_live_activity_logs_update AFTER UPDATE ON activity_logs FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_activity_logs_delete;
CREATE TRIGGER bhmss_live_activity_logs_delete AFTER DELETE ON activity_logs FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;

DROP TRIGGER IF EXISTS bhmss_live_settings_insert;
CREATE TRIGGER bhmss_live_settings_insert AFTER INSERT ON settings FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_settings_update;
CREATE TRIGGER bhmss_live_settings_update AFTER UPDATE ON settings FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
DROP TRIGGER IF EXISTS bhmss_live_settings_delete;
CREATE TRIGGER bhmss_live_settings_delete AFTER DELETE ON settings FOR EACH ROW UPDATE app_change_version SET version = version + 1 WHERE id = 1;
