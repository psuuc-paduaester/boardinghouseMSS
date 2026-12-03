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
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get room by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        if (!empty($result)) {
            $room = $result[0];
            $room['amenities'] = json_decode($room['amenities'] ?? '[]', true);
            return $room;
        }
        return null;
    }
    
    /**
     * Get rooms by boarding house ID
     */
    public function getByBoardingHouseId($boardingHouseId) {
        $result = $this->db->select($this->table, ['boarding_house_id' => $boardingHouseId], 'room_number ASC');
        
        foreach ($result as &$room) {
            $room['amenities'] = json_decode($room['amenities'] ?? '[]', true);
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
        $sql = "SELECT r.*, bh.name as boarding_house_name 
                FROM {$this->table} r 
                JOIN boarding_houses bh ON r.boarding_house_id = bh.id
                WHERE r.is_available = 1 AND r.current_occupancy < r.capacity";
        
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
            $result['amenities'] = json_decode($result['amenities'] ?? '[]', true);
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
        $room = $this->getById($id);
        if ($room) {
            $newOccupancy = $room['current_occupancy'] + $change;
            $newOccupancy = max(0, min($newOccupancy, $room['capacity']));
            
            return $this->db->update($this->table, [
                'current_occupancy' => $newOccupancy,
                'is_available' => $newOccupancy < $room['capacity'] ? 1 : 0
            ], ['id' => $id]);
        }
        return false;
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
            $sql = "UPDATE rooms 
                    SET current_occupancy = (
                        SELECT COUNT(*) 
                        FROM reservations 
                        WHERE room_id = :room_id 
                        AND status = 'approved'
                    ),
                    is_available = (
                        SELECT CASE 
                            WHEN COUNT(*) < capacity THEN 1 
                            ELSE 0 
                        END
                        FROM reservations 
                        WHERE room_id = :room_id2 
                        AND status = 'approved'
                    )
                    WHERE id = :room_id3";
            
            $this->db->query($sql);
            $this->db->bind('room_id', $roomId);
            $this->db->bind('room_id2', $roomId);
            $this->db->bind('room_id3', $roomId);
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}
