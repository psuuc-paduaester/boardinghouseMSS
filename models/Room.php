<?php
/**
 * Room Model
 * Boarding House Management System
 */

class Room {
    private $db;
    private $table = 'rooms';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new room
     */
    public function create($data) {
        if (isset($data['amenities']) && is_array($data['amenities'])) {
            $data['amenities'] = json_encode($data['amenities']);
        }
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get room by ID
     */
    public function getById($id) {
        $this->db->query("SELECT r.*, COALESCE(occupancy.approved_count, 0) AS approved_occupancy
                          FROM {$this->table} r
                          LEFT JOIN (
                              SELECT room_id, COUNT(*) AS approved_count
                              FROM reservations
                              WHERE status = 'approved'
                              GROUP BY room_id
                          ) occupancy ON occupancy.room_id = r.id
                          WHERE r.id = :id");
        $this->db->bind('id', $id);
        $room = $this->db->single();
        if ($room) {
            $room['current_occupancy'] = (int)$room['approved_occupancy'];
            unset($room['approved_occupancy']);
            $room['is_available'] = (int)$room['is_available'] === 1
                && $room['current_occupancy'] < (int)$room['capacity'] ? 1 : 0;
            $room['amenities'] = json_decode($room['amenities'] ?? '[]', true);
            $room['images'] = json_decode($room['images'] ?? '[]', true);
            if (!is_array($room['images'])) {
                $room['images'] = [];
            }
            return $room;
        }
        return null;
    }
    
    /**
     * Get rooms by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        $this->db->query("SELECT r.*, COALESCE(occupancy.approved_count, 0) AS approved_occupancy
                          FROM {$this->table} r
                          LEFT JOIN (
                              SELECT room_id, COUNT(*) AS approved_count
                              FROM reservations
                              WHERE status = 'approved'
                              GROUP BY room_id
                          ) occupancy ON occupancy.room_id = r.id
                          WHERE r.boarding_house_id = :boarding_house_id
                          ORDER BY r.room_number ASC");
        $this->db->bind('boarding_house_id', $boardingHouseId);
        $result = $this->db->resultSet();
        
        foreach ($result as &$room) {
            $room['current_occupancy'] = (int)$room['approved_occupancy'];
            unset($room['approved_occupancy']);
            $room['is_available'] = (int)$room['is_available'] === 1
                && $room['current_occupancy'] < (int)$room['capacity'] ? 1 : 0;
            $room['amenities'] = json_decode($room['amenities'] ?? '[]', true);
            $room['images'] = json_decode($room['images'] ?? '[]', true);
            if (!is_array($room['images'])) {
                $room['images'] = [];
            }
        }
        
        return $result;
    }
    
    /**
     * Update room
     */
    public function update($id, $data) {
        if (isset($data['amenities']) && is_array($data['amenities'])) {
            $data['amenities'] = json_encode($data['amenities']);
        }
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete room
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Get available rooms
     */
    public function getAvailable($boardingHouseId = '', $roomType = '') {
        $sql = "SELECT r.*, bh.name as boarding_house_name,
                       COALESCE(occupancy.approved_count, 0) AS approved_occupancy
                FROM {$this->table} r 
                JOIN boarding_houses bh ON r.boarding_house_id = bh.id
                LEFT JOIN (
                    SELECT room_id, COUNT(*) AS approved_count
                    FROM reservations
                    WHERE status = 'approved'
                    GROUP BY room_id
                ) occupancy ON occupancy.room_id = r.id
                WHERE r.is_available = 1 AND COALESCE(occupancy.approved_count, 0) < r.capacity";
        
        if (!empty($boardingHouseId)) {
            $sql .= " AND r.boarding_house_id = :bh_id";
        }
        
        if (!empty($roomType)) {
            $sql .= " AND r.room_type = :room_type";
        }
        
        $sql .= " ORDER BY r.price ASC";
        
        $this->db->query($sql);
        
        if (!empty($boardingHouseId)) {
            $this->db->bind('bh_id', $boardingHouseId);
        }
        
        if (!empty($roomType)) {
            $this->db->bind('room_type', $roomType);
        }
        
        $results = $this->db->resultSet();
        
        foreach ($results as &$result) {
            $result['current_occupancy'] = (int)$result['approved_occupancy'];
            unset($result['approved_occupancy']);
            $result['amenities'] = json_decode($result['amenities'] ?? '[]', true);
            $result['images'] = json_decode($result['images'] ?? '[]', true);
            if (!is_array($result['images'])) {
                $result['images'] = [];
            }
        }
        
        return $results;
    }
    
    /**
     * Check room number exists
     */
    public function roomNumberExists($boardingHouseId, $roomNumber, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                WHERE boarding_house_id = :bh_id AND room_number = :room_number";
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
        }
        
        $this->db->query($sql);
        $this->db->bind('bh_id', $boardingHouseId);
        $this->db->bind('room_number', $roomNumber);
        
        if ($excludeId) {
            $this->db->bind('exclude_id', $excludeId);
        }
        
        $result = $this->db->single();
        return $result['count'] > 0;
    }
    
    /**
     * Update occupancy
     */
    public function updateOccupancy($id, $change) {
        return $this->syncOccupancy($id);
    }
    
    /**
     * Toggle availability
     */
    public function toggleAvailability($id) {
        $room = $this->getById($id);
        if ($room) {
            return $this->db->update($this->table, ['is_available' => $room['is_available'] ? 0 : 1], ['id' => $id]);
        }
        return false;
    }
    
    /**
     * Get room types
     */
    public function getRoomTypes() {
        return ['single', 'double', 'triple'];
    }
    
    /**
     * Refresh/reload room data from database
     */
    public function refresh($id) {
        return $this->getById($id);
    }
    
    /**
     * Auto-sync occupancy based on approved reservations
     */
    public function syncOccupancy($roomId) {
        try {
            $sql = "UPDATE rooms r
                    LEFT JOIN (
                        SELECT room_id, COUNT(*) AS approved_count
                        FROM reservations
                        WHERE status = 'approved'
                        GROUP BY room_id
                    ) occupancy ON occupancy.room_id = r.id
                    SET r.current_occupancy = COALESCE(occupancy.approved_count, 0),
                        r.is_available = CASE
                            WHEN COALESCE(occupancy.approved_count, 0) < r.capacity THEN 1
                            ELSE 0
                        END
                    WHERE r.id = :room_id";
            
            $this->db->query($sql);
            $this->db->bind('room_id', $roomId);
            return $this->db->execute();
        } catch (Throwable $e) {
            error_log('BHMSS room occupancy sync failed: ' . $e->getMessage());
            return false;
        }
    }
}
