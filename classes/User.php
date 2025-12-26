<?php
/**
 * User Class
 * Handles user registration and login operations
 */
class User {
    private $db;
    private $id;
    private $name;
    private $email;
    private $role;
    
    /**
     * Constructor
     * @param Database $database - Database object
     */
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Setter for ID
     */
    public function setId($id) {
        $this->id = $id;
    }
    
    /**
     * Getter for ID
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * Setter for name
     */
    public function setName($name) {
        $this->name = $name;
    }
    
    /**
     * Getter for name
     */
    public function getName() {
        return $this->name;
    }
    
    /**
     * Setter for email
     */
    public function setEmail($email) {
        $this->email = $email;
    }
    
    /**
     * Getter for email
     */
    public function getEmail() {
        return $this->email;
    }
    
    /**
     * Setter for role
     */
    public function setRole($role) {
        $this->role = $role;
    }
    
    /**
     * Getter for role
     */
    public function getRole() {
        return $this->role;
    }
    
    /**
     * Register a new user
     * @param string $name - User name
     * @param string $email - User email
     * @param string $password - User password
     * @param string $role - User role (default: 'user')
     * @return bool - True if successful, false otherwise
     */
    public function register($name, $email, $password, $role = 'user') {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->executeQuery($query, [$name, $email, $hashed_password, $role], 'ssss');
        
        if ($stmt->affected_rows > 0) {
            $this->id = $stmt->insert_id;
            $this->name = $name;
            $this->email = $email;
            $this->role = $role;
            return true;
        }
        
        return false;
    }
    
    /**
     * Login user
     * @param string $email - User email
     * @param string $password - User password
     * @return bool - True if successful, false otherwise
     */
    public function login($email, $password) {
        $query = "SELECT id, name, email, password, role FROM users WHERE email = ?";
        $stmt = $this->db->executeQuery($query, [$email], 's');
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                $this->id = $user['id'];
                $this->name = $user['name'];
                $this->email = $user['email'];
                $this->role = $user['role'];
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Login or register user via OAuth 2.0
     * @param string $email - User email from OAuth provider
     * @param string $name - User name from OAuth provider
     * @param string $provider - OAuth provider (google, facebook, etc.)
     * @param string $oauth_id - OAuth provider user ID
     * @param string $oauth_token - OAuth access token
     * @return bool - True if successful, false otherwise
     */
    public function loginWithOAuth($email, $name, $provider, $oauth_id, $oauth_token) {
        // Check if user exists with this OAuth ID
        $query = "SELECT id, name, email, role FROM users WHERE oauth_provider = ? AND oauth_id = ?";
        $stmt = $this->db->executeQuery($query, [$provider, $oauth_id], 'ss');
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            // User exists, login
            $user = $result->fetch_assoc();
            $this->id = $user['id'];
            $this->name = $user['name'];
            $this->email = $user['email'];
            $this->role = $user['role'];
            
            // Update OAuth token
            $update_query = "UPDATE users SET oauth_token = ? WHERE id = ?";
            $this->db->executeQuery($update_query, [$oauth_token, $this->id], 'si');
            
            return true;
        } else {
            // User doesn't exist, create new account
            $insert_query = "INSERT INTO users (name, email, oauth_provider, oauth_id, oauth_token, password) 
                            VALUES (?, ?, ?, ?, ?, '')";
            $stmt = $this->db->executeQuery($insert_query, 
                [$name, $email, $provider, $oauth_id, $oauth_token], 
                'sssss'
            );
            
            if ($stmt->affected_rows > 0) {
                $this->id = $stmt->insert_id;
                $this->name = $name;
                $this->email = $email;
                $this->role = 'user';
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     * @param int $id - User ID
     * @return array|false - User data or false
     */
    public function getUserById($id) {
        $query = "SELECT id, name, email, role FROM users WHERE id = ?";
        $stmt = $this->db->executeQuery($query, [$id], 'i');
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        
        return false;
    }
    
    /**
     * Check if user is admin
     * @return bool - True if admin, false otherwise
     */
    public function isAdmin() {
        return $this->role === 'admin';
    }
    
    /**
     * Get all users
     * @return array - Array of all users
     */
    public function getAllUsers() {
        $query = "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC";
        $stmt = $this->db->executeQuery($query);
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        return $users;
    }
}
?>
