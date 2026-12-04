-- Run once on existing BHMSS databases. Back up the database before applying.
SET @drop_reservation_status_index = (
    SELECT IF(COUNT(*) > 0,
        'ALTER TABLE reservations DROP INDEX idx_status',
        'SELECT 1')
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'reservations'
      AND index_name = 'idx_status'
);
PREPARE drop_reservation_status_index FROM @drop_reservation_status_index;
EXECUTE drop_reservation_status_index;
DEALLOCATE PREPARE drop_reservation_status_index;

SET @add_reservation_status_room_index = (
    SELECT IF(COUNT(*) = 0,
        'ALTER TABLE reservations ADD INDEX idx_status_room (status, room_id)',
        'SELECT 1')
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'reservations'
      AND index_name = 'idx_status_room'
);
PREPARE add_reservation_status_room_index FROM @add_reservation_status_room_index;
EXECUTE add_reservation_status_room_index;
DEALLOCATE PREPARE add_reservation_status_room_index;
