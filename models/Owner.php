<?php
/**
 * Owner Model
 * Boarding House Management System
 */

class Owner {
    private $db;
    private $table = 'owners';
    private $userTable = 'users';
    private $boardingHouseTable = 'boarding_houses';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new owner
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get owner by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get owner by user ID
     */
    public function getByUserId($userId) {
        $result = $this->db->select($this->table, ['user_id' => $userId]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Update owner
     */
    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Delete owner
     */
    public function delete($id) {
        $owner = $this->getById($id);
        if ($owner) {
            // Delete associated user
            $this->db->delete($this->userTable, ['id' => $owner['user_id']]);
            return $this->db->delete($this->table, ['id' => $id]);
        }
        return false;
    }
    
    /**
     * Get all owners
     */
    public function getAll($search = '', $limit = '', $offset = '') {
        $sql = "SELECT o.*, u.email, u.status as user_status, u.created_at as registered_at,
                (SELECT COUNT(*) FROM {$this->boardingHouseTable} WHERE owner_id = o.id) as boarding_house_count
                FROM {$this->table} o 
                JOIN {$this->userTable} u ON o.user_id = u.id";
        
        $conditions = [];
        if (!empty($search)) {
            $conditions[] = "(o.first_name LIKE :search OR o.last_name LIKE :search2 OR u.email LIKE :search3)";
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $sql .= " ORDER BY o.created_at DESC";
        
        if (!empty($limit)) {
            $sql .= " LIMIT :limit";
            if (!empty($offset)) {
                $sql .= " OFFSET :offset";
            }
        }
        
        $this->db->query($sql);
        
        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $this->db->bind('search', $searchTerm);
            $this->db->bind('search2', $searchTerm);
            $this->db->bind('search3', $searchTerm);
        }
        
        if (!empty($limit)) {
            $this->db->bind('limit', (int)$limit, PDO::PARAM_INT);
            if (!empty($offset)) {
                $this->db->bind('offset', (int)$offset, PDO::PARAM_INT);
            }
        }
        
        return $this->db->resultSet();
    }
    
    /**
     * Count owners
     */
    public function count($search = '') {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} o 
                JOIN {$this->userTable} u ON o.user_id = u.id";
        
        $conditions = [];
        if (!empty($search)) {
            $conditions[] = "(o.first_name LIKE :search OR o.last_name LIKE :search2 OR u.email LIKE :search3)";
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $this->db->query($sql);
        
        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $this->db->bind('search', $searchTerm);
            $this->db->bind('search2', $searchTerm);
            $this->db->bind('search3', $searchTerm);
        }
        
        $result = $this->db->single();
        return $result['count'];
    }
    
    /**
     * Get owners with boarding houses
     */
    public function getOwnersWithBoardingHouses() {
        $this->db->query("SELECT o.*, u.email, bh.name as boarding_house_name, 
                          bh.accreditation_status
                          FROM {$this->table} o 
                          JOIN {$this->userTable} u ON o.user_id = u.id
                          LEFT JOIN {$this->boardingHouseTable} bh ON o.id = bh.owner_id
                          ORDER BY o.last_name ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Get approved owners
     */
    public function getApprovedOwners() {
        $this->db->query("SELECT o.*, u.email FROM {$this->table} o 
                          JOIN {$this->userTable} u ON o.user_id = u.id 
                          WHERE u.status = 'active'
                          ORDER BY o.last_name ASC");
        return $this->db->resultSet();
    }
    
    /**
     * Update profile
     */
    public function updateProfile($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    
    /**
     * Get full name
     */
    public function getFullName($id) {
        $owner = $this->getById($id);
        if ($owner) {
            return $owner['first_name'] . ' ' . $owner['last_name'];
        }
        return '';
    }
}
