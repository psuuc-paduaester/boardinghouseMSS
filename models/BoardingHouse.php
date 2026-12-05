<?php
/**
 * BoardingHouse Model
 * Boarding House Management System
 */

class BoardingHouse {
    private $db;
    private $table = 'boarding_houses';
    private $roomTable = 'rooms';
    private $ownerTable = 'owners';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new boarding house
     */
    public function create($data) {
        // Calculate distance from campus
        if (isset($data['latitude']) && isset($data['longitude'])) {
            $data['distance_from_campus'] = calculateDistance(
                $data['latitude'], $data['longitude'],
                getSystemSetting('campus_lat', CAMPUS_LAT), getSystemSetting('campus_lng', CAMPUS_LNG)
            );
            $data['is_within_radius'] = $data['distance_from_campus'] <= (float)getSystemSetting('radius_limit', RADIUS_LIMIT) ? 1 : 0;
        }
        
        // Convert arrays to JSON
        if (isset($data['amenities']) && is_array($data['amenities'])) {
            $data['amenities'] = json_encode($data['amenities']);
        }
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get boarding house by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        if (!empty($result)) {
            $bh = $result[0];
            // Decode JSON fields
            $bh['amenities'] = json_decode($bh['amenities'] ?? '[]', true);
            $bh['images'] = json_decode($bh['images'] ?? '[]', true);
            return $bh;
        }
        return null;
    }
    
    /**
     * Get boarding house by owner ID
     */
    public function getByOwnerId($ownerId) {
        $result = $this->db->select($this->table, ['owner_id' => $ownerId]);
        if (!empty($result)) {
            $bh = $result[0];
            $bh['amenities'] = json_decode($bh['amenities'] ?? '[]', true);
            $bh['images'] = json_decode($bh['images'] ?? '[]', true);
            foreach (['gcash_qr_image', 'bank_qr_image'] as $field) {
                if (!isOwnerPaymentQrImage($ownerId, $bh[$field] ?? '')) {
                    $bh[$field] = null;
                }
            }
            foreach (getLegacyOwnerPaymentQrImages($ownerId) as $field => $imagePath) {
                if (empty($bh[$field])) {
                    $bh[$field] = $imagePath;
                }
            }
            return $bh;
        }
        return null;
    }
    
    /**
     * Update boarding house
     */
    public function update($id, $data) {
        // Calculate distance from campus
        if (isset($data['latitude']) && isset($data['longitude'])) {
            $data['distance_from_campus'] = calculateDistance(
                $data['latitude'], $data['longitude'],
                getSystemSetting('campus_lat', CAMPUS_LAT), getSystemSetting('campus_lng', CAMPUS_LNG)
            );
            $data['is_within_radius'] = $data['distance_from_campus'] <= (float)getSystemSetting('radius_limit', RADIUS_LIMIT) ? 1 : 0;
        }
        
        // Convert arrays to JSON
        if (isset($data['amenities']) && is_array($data['amenities'])) {
            $data['amenities'] = json_encode($data['amenities']);
        }
        if (isset($data['images']) && is_array($data['images'])) {
            $data['images'] = json_encode($data['images']);
        }
        
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete boarding house
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Get all boarding houses
     */
    public function getAll($filters = [], $limit = '', $offset = '') {
        $sql = "SELECT bh.*, o.first_name as owner_first_name, o.last_name as owner_last_name,
                o.business_permit as owner_business_permit,
                o.phone as owner_phone, u.email as owner_email,
                (SELECT COUNT(*) FROM {$this->roomTable} WHERE boarding_house_id = bh.id) as room_count,
                (SELECT COUNT(*) FROM reservations res
                 JOIN {$this->roomTable} rm ON rm.id = res.room_id
                 WHERE rm.boarding_house_id = bh.id AND res.status = 'approved') as total_occupancy,
                (SELECT SUM(capacity) FROM {$this->roomTable} WHERE boarding_house_id = bh.id) as total_capacity
                FROM {$this->table} bh
                JOIN {$this->ownerTable} o ON bh.owner_id = o.id
                JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        
        // Apply filters
        if (!empty($filters['status'])) {
            $sql .= " AND bh.accreditation_status = :status";
        }
        if (!empty($filters['is_active'])) {
            $sql .= " AND bh.is_active = :is_active";
        }
        if (!empty($filters['within_radius'])) {
            $sql .= " AND bh.is_within_radius = 1";
        }
        if (!empty($filters['min_rating'])) {
            $sql .= " AND bh.rating >= :min_rating";
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND (bh.rental_single <= :max_price OR bh.rental_double <= :max_price OR bh.rental_triple <= :max_price)";
        }
        
        $sql .= " ORDER BY bh.distance_from_campus ASC, bh.rating DESC";
        
        if (!empty($limit)) {
            $sql .= " LIMIT :limit";
            if (!empty($offset)) {
                $sql .= " OFFSET :offset";
            }
        }
        
        $this->db->query($sql);
        
        // Bind filter values
        if (!empty($filters['status'])) {
            $this->db->bind('status', $filters['status']);
        }
        if (!empty($filters['is_active'])) {
            $this->db->bind('is_active', $filters['is_active']);
        }
        if (!empty($filters['within_radius'])) {
            $this->db->bind('within_radius', $filters['within_radius']);
        }
        if (!empty($filters['min_rating'])) {
            $this->db->bind('min_rating', $filters['min_rating']);
        }
        if (!empty($filters['max_price'])) {
            $this->db->bind('max_price', $filters['max_price']);
        }
        
        if (!empty($limit)) {
            $this->db->bind('limit', (int)$limit, PDO::PARAM_INT);
            if (!empty($offset)) {
                $this->db->bind('offset', (int)$offset, PDO::PARAM_INT);
            }
        }
        
        $results = $this->db->resultSet();
        
        // Process results
        foreach ($results as &$result) {
            $result['amenities'] = json_decode($result['amenities'] ?? '[]', true);
            $result['images'] = json_decode($result['images'] ?? '[]', true);
        }
        
        return $results;
    }
    
    /**
     * Count boarding houses
     * @param mixed $filters - Can be array with 'status' or 'accreditation_status', or just status string
     */
    public function count($filters = []) {
        // Handle both array and string status parameter
        $status = '';
        if (is_array($filters)) {
            $status = $filters['status'] ?? $filters['accreditation_status'] ?? '';
        } elseif (is_string($filters) && !empty($filters)) {
            $status = $filters;
        }
        
        $withinRadius = is_array($filters) ? ($filters['within_radius'] ?? false) : false;
        
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE 1=1";
        
        if (!empty($status)) {
            $sql .= " AND accreditation_status = :status";
        }
        if ($withinRadius) {
            $sql .= " AND is_within_radius = 1";
        }
        
        $this->db->query($sql);
        
        if (!empty($status)) {
            $this->db->bind('status', $status);
        }
        
        $result = $this->db->single();
        return $result['count'] ?? 0;
    }
    
    /**
     * Get approved boarding houses (for public view)
     */
    public function getApproved($withinRadius = true, $limit = '', $offset = '') {
        $filters = [
            'status' => 'approved',
            'is_active' => 1
        ];
        
        if ($withinRadius) {
            $filters['within_radius'] = 1;
        }
        
        return $this->getAll($filters, $limit, $offset);
    }
    
    /**
     * Get pending boarding houses
     */
    public function getPending() {
        return $this->getAll(['status' => 'pending']);
    }
    
    /**
     * Search boarding houses
     */
    public function search($searchTerm, $filters = [], $limit = '', $offset = '') {
        $sql = "SELECT bh.*, o.first_name as owner_first_name, o.last_name as owner_last_name,
                (SELECT COUNT(*) FROM {$this->roomTable} WHERE boarding_house_id = bh.id) as room_count,
                (SELECT COUNT(*) FROM reservations res
                 JOIN {$this->roomTable} rm ON rm.id = res.room_id
                 WHERE rm.boarding_house_id = bh.id AND res.status = 'approved') as total_occupancy,
                (SELECT SUM(capacity) FROM {$this->roomTable} WHERE boarding_house_id = bh.id) as total_capacity
                FROM {$this->table} bh
                JOIN {$this->ownerTable} o ON bh.owner_id = o.id
                WHERE bh.accreditation_status = 'approved' AND bh.is_active = 1";
        
        if (!empty($searchTerm)) {
            $sql .= " AND (bh.name LIKE :search OR bh.address LIKE :search2 OR bh.barangay LIKE :search3)";
        }
        
        if (!empty($filters['within_radius'])) {
            $sql .= " AND bh.is_within_radius = 1";
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND (bh.rental_single <= :max_price OR bh.rental_double <= :max_price OR bh.rental_triple <= :max_price)";
        }
        
        if (!empty($filters['amenities'])) {
            foreach ($filters['amenities'] as $amenity) {
                $sql .= " AND bh.amenities LIKE :amenity_" . md5($amenity);
            }
        }
        
        $sql .= " ORDER BY bh.distance_from_campus ASC, bh.rating DESC";
        
        if (!empty($limit)) {
            $sql .= " LIMIT :limit";
            if (!empty($offset)) {
                $sql .= " OFFSET :offset";
            }
        }
        
        $this->db->query($sql);
        
        if (!empty($searchTerm)) {
            $term = "%{$searchTerm}%";
            $this->db->bind('search', $term);
            $this->db->bind('search2', $term);
            $this->db->bind('search3', $term);
        }
        
        if (!empty($filters['max_price'])) {
            $this->db->bind('max_price', $filters['max_price']);
        }
        
        if (!empty($filters['amenities'])) {
            foreach ($filters['amenities'] as $amenity) {
                $this->db->bind('amenity_' . md5($amenity), "%{$amenity}%");
            }
        }
        
        if (!empty($limit)) {
            $this->db->bind('limit', (int)$limit, PDO::PARAM_INT);
            if (!empty($offset)) {
                $this->db->bind('offset', (int)$offset, PDO::PARAM_INT);
            }
        }
        
        $results = $this->db->resultSet();
        
        foreach ($results as &$result) {
            $result['amenities'] = json_decode($result['amenities'] ?? '[]', true);
            $result['images'] = json_decode($result['images'] ?? '[]', true);
        }
        
        return $results;
    }
    
    /**
     * Update accreditation status
     */
    public function updateAccreditationStatus($id, $status) {
        if (!in_array($status, ['approved', 'rejected'], true)) {
            return false;
        }

        $this->db->query("UPDATE {$this->table}
                          SET accreditation_status = :status,
                              accreditation_date = CASE WHEN :approved = 1 THEN CURDATE() ELSE accreditation_date END
                          WHERE id = :id AND accreditation_status = 'pending'");
        $this->db->bind('status', $status);
        $this->db->bind('approved', $status === 'approved' ? 1 : 0, PDO::PARAM_INT);
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->execute() && $this->db->rowCount() === 1;
    }
    
    /**
     * Update rating
     */
    public function updateRating($id) {
        $this->db->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total 
                          FROM feedback 
                          WHERE boarding_house_id = :id AND status = 'approved'");
        $this->db->bind('id', $id);
        $result = $this->db->single();
        
        return $this->db->update($this->table, [
            'rating' => $result['avg_rating'] ?? 0,
            'total_ratings' => $result['total'] ?? 0
        ], ['id' => $id]);
    }
    
    /**
     * Toggle active status
     */
    public function toggleActive($id) {
        $bh = $this->getById($id);
        if ($bh) {
            return $this->db->update($this->table, ['is_active' => $bh['is_active'] ? 0 : 1], ['id' => $id]);
        }
        return false;
    }
    
    /**
     * Get statistics
     */
    public function getStats() {
        $stats = [];
        
        // Total
        $result = $this->db->single("SELECT COUNT(*) as count FROM {$this->table}");
        $stats['total'] = $result['count'];
        
        // Approved
        $result = $this->db->single("SELECT COUNT(*) as count FROM {$this->table} WHERE accreditation_status = 'approved'");
        $stats['approved'] = $result['count'];
        
        // Pending
        $result = $this->db->single("SELECT COUNT(*) as count FROM {$this->table} WHERE accreditation_status = 'pending'");
        $stats['pending'] = $result['count'];
        
        // Within radius
        $result = $this->db->single("SELECT COUNT(*) as count FROM {$this->table} WHERE is_within_radius = 1");
        $stats['within_radius'] = $result['count'];
        
        return $stats;
    }
    
    /**
     * Refresh/reload data from database
     */
    public function refresh($id) {
        return $this->getById($id);
    }
    
    /**
     * Get fresh statistics with real-time data
     */
    public function getFreshStats() {
        $stats = $this->getStats();
        
        // Get room statistics
        $result = $this->db->single("SELECT
            COUNT(*) AS total_rooms,
            COALESCE(SUM(r.capacity), 0) AS total_capacity,
            (SELECT COUNT(*)
             FROM reservations res
             JOIN rooms occupied_room ON occupied_room.id = res.room_id
             JOIN {$this->table} approved_house ON approved_house.id = occupied_room.boarding_house_id
             WHERE approved_house.accreditation_status = 'approved'
               AND res.status = 'approved') AS total_occupancy
            FROM rooms r
            JOIN {$this->table} bh ON r.boarding_house_id = bh.id
            WHERE bh.accreditation_status = 'approved'");
        
        $stats['total_rooms'] = $result['total_rooms'] ?? 0;
        $stats['total_capacity'] = $result['total_capacity'] ?? 0;
        $stats['total_occupancy'] = $result['total_occupancy'] ?? 0;
        $stats['occupancy_rate'] = $stats['total_capacity'] > 0 
            ? round(($stats['total_occupancy'] / $stats['total_capacity']) * 100) 
            : 0;
        
        return $stats;
    }
}
