<?php
/**
 * Database Connection File
 * Boarding House Management System
 */

class Database {
    private static $instance = null;
    private $connection;
    
    private $host = DB_HOST;
    private $database = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    
    private $stmt;
    private $error;
    
    private function __construct() {
        $this->connect();
    }
    
    /**
     * Establish database connection
     */
    private function connect() {
        // Set DSN
        $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
        
        // Set options
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => false,
        ];
        
        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            // Verify database connection
            $this->verifyConnection();
        } catch (PDOException $e) {
            $this->error = 'Database connection failed.';
            error_log('BHMSS database connection failed: ' . $e->getMessage());
            throw new RuntimeException($this->error, 0, $e);
        }
    }
    
    /**
     * Verify database connection is active
     */
    public function verifyConnection() {
        try {
            $this->connection->query("SELECT 1");
            return true;
        } catch (PDOException $e) {
            $this->error = 'Database connection is unavailable.';
            error_log('BHMSS database health check failed: ' . $e->getMessage());
            throw new RuntimeException($this->error, 0, $e);
        }
    }
    
    /**
     * Get singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    /**
     * Get connection
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prepare statement
     */
    public function query($sql) {
        $this->stmt = $this->connection->prepare($sql);
        return $this;
    }
    
    /**
     * Bind parameters
     */
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        
        // For named parameters (string keys), add colon prefix if not present
        // For positional parameters (numeric keys), add 1 for PDO's 1-based indexing
        if (is_string($param)) {
            $paramName = ':' . ltrim($param, ':');
            $this->stmt->bindValue($paramName, $value, $type);
        } else {
            $this->stmt->bindValue($param + 1, $value, $type);
        }
        
        return $this;
    }
    
    /**
     * Execute statement
     */
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
    
    /**
     * Get all results
     */
    public function resultSet($sql = null, $params = []) {
        if ($sql !== null) {
            $this->query($sql);
            foreach ($params as $key => $value) {
                $this->bind($key, $value);
            }
        }
        $this->execute();
        return $this->stmt->fetchAll();
    }
    
    /**
     * Get single result
     */
    public function single($sql = null, $params = []) {
        if ($sql !== null) {
            $this->query($sql);
            foreach ($params as $key => $value) {
                $this->bind($key, $value);
            }
        }
        $this->execute();
        return $this->stmt->fetch();
    }
    
    /**
     * Get row count
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }
    
    /**
     * Get last insert ID
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollBack() {
        return $this->connection->rollBack();
    }
    
    /**
     * Debug SQL
     */
    public function debugDumpParams() {
        return $this->stmt->debugDumpParams();
    }
    
    /**
     * Get error
     */
    public function getError() {
        return $this->error;
    }
    
    /**
     * Raw query execution
     */
    public function run($sql, $params = []) {
        $this->query($sql);
        foreach ($params as $key => $value) {
            $this->bind($key, $value);
        }
        $this->execute();
        return $this;
    }
    
    /**
     * Select with conditions
     */
    public function select($table, $conditions = [], $orderBy = '', $limit = '') {
        $sql = "SELECT * FROM {$table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        if (!empty($orderBy)) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if (!empty($limit)) {
            $sql .= " LIMIT {$limit}";
        }
        
        $this->query($sql);
        
        foreach ($conditions as $key => $value) {
            $this->bind($key, $value);
        }
        
        return $this->resultSet();
    }
    
    /**
     * Insert record
     */
    public function insert($table, $data) {
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);
        
        $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$placeholders})";
        
        $this->query($sql);
        
        foreach ($data as $key => $value) {
            $this->bind($key, $value);
        }
        
        if ($this->execute()) {
            return $this->lastInsertId();
        }
        return false;
    }
    
    /**
     * Update record
     */
    public function update($table, $data, $conditions) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :set_{$key}";
        }
        $setClause = implode(', ', $set);
        
        $where = [];
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = :where_{$key}";
        }
        $whereClause = implode(' AND ', $where);
        
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$whereClause}";
        
        $this->query($sql);
        
        foreach ($data as $key => $value) {
            $this->bind("set_{$key}", $value);
        }
        
        foreach ($conditions as $key => $value) {
            $this->bind("where_{$key}", $value);
        }
        
        return $this->execute();
    }
    
    /**
     * Delete record
     */
    public function delete($table, $conditions) {
        $where = [];
        foreach ($conditions as $key => $value) {
            $where[] = "{$key} = :{$key}";
        }
        
        $sql = "DELETE FROM {$table} WHERE " . implode(' AND ', $where);
        
        $this->query($sql);
        
        foreach ($conditions as $key => $value) {
            $this->bind($key, $value);
        }
        
        return $this->execute();
    }
    
    /**
     * Count records
     */
    public function count($table, $conditions = []) {
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $this->query($sql);
        
        foreach ($conditions as $key => $value) {
            $this->bind($key, $value);
        }
        
        $result = $this->single();
        return $result['count'] ?? 0;
    }
    
    /**
     * Check if record exists
     */
    public function exists($table, $conditions) {
        return $this->count($table, $conditions) > 0;
    }
}

// Initialize database connection
function getDB() {
    return Database::getInstance();
}
