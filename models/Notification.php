<?php
/**
 * Notification Model
 * Boarding House Management System
 */

class Notification {
    private $db;
    private $table = 'notifications';
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Create new notification
     */
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    /**
     * Get notification by ID
     */
    public function getById($id) {
        $result = $this->db->select($this->table, ['id' => $id]);
        return !empty($result) ? $result[0] : null;
    }
    
    /**
     * Get notifications by user ID
     */
    public function getByUserId($userId, $limit = 20) {
        $this->db->query("SELECT * FROM {$this->table} 
                          WHERE user_id = :user_id 
                          ORDER BY created_at DESC 
                          LIMIT :limit");
        $this->db->bind('user_id', $userId);
        $this->db->bind('limit', (int)$limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
    
    /**
     * Get unread notifications count
     */
    public function getUnreadCount($userId) {
        return $this->db->count($this->table, ['user_id' => $userId, 'is_read' => 0]);
    }
    
    /**
     * Mark as read
     */
    public function markAsRead($id) {
        return $this->db->update($this->table, ['is_read' => 1], ['id' => $id]);
    }
    
    /**
     * Mark all as read
     */
    public function markAllAsRead($userId) {
        $this->db->query("UPDATE {$this->table} SET is_read = 1 WHERE user_id = :user_id");
        $this->db->bind('user_id', $userId);
        return $this->db->execute();
    }
    
    /**
     * Delete notification
     */
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
    
    /**
     * Delete old notifications
     */
    public function deleteOld($days = 30) {
        $this->db->query("DELETE FROM {$this->table} 
                          WHERE created_at < DATE_SUB(NOW(), INTERVAL :days DAY)
                          AND is_read = 1");
        $this->db->bind('days', $days);
        return $this->db->execute();
    }
    
    /**
     * Send notification to user
     */
    public function send($userId, $title, $message, $type = 'info', $link = '') {
        return $this->create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link
        ]);
    }
    
    /**
     * Send notification to multiple users
     */
    public function sendToMany($userIds, $title, $message, $type = 'info', $link = '') {
        foreach ($userIds as $userId) {
            $this->send($userId, $title, $message, $type, $link);
        }
        return true;
    }
    
    /**
     * Send emergency broadcast
     */
    public function sendEmergency($userIds, $title, $message) {
        foreach ($userIds as $userId) {
            $this->send($userId, $title, $message, 'emergency', '');
        }
        return true;
    }
}
