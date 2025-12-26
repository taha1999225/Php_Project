<?php
/**
 * Database Class
 * Handles database connections and queries using OOP
 */
class Database {
    // Private properties (encapsulation)
    private $host;
    private $user;
    private $password;
    private $database;
    private $connection;
    
    /**
     * Constructor - Initialize database connection
     */
    public function __construct() {
        $this->host = DB_HOST;
        $this->user = DB_USER;
        $this->password = DB_PASS;
        $this->database = DB_NAME;
        $this->connect();
    }
    
    /**
     * Private method to establish database connection
     */
    private function connect() {
        $this->connection = new mysqli(
            $this->host, 
            $this->user, 
            $this->password, 
            $this->database
        );
        
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }
    
    /**
     * Getter for connection
     * @return mysqli - Database connection object
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Method to execute prepared statements
     * @param string $query - SQL query
     * @param array $params - Parameters for prepared statement
     * @param string $types - Parameter types (s, i, d, b)
     * @return mysqli_stmt - Statement object
     */
    public function executeQuery($query, $params = [], $types = '') {
        $stmt = $this->connection->prepare($query);
        
        if (!$stmt) {
            die("Prepare failed: " . $this->connection->error);
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        return $stmt;
    }
    
    /**
     * Close database connection
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
?>
