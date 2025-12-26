<?php
/**
 * Appointment Class
 * Handles appointment creation and management
 */
class Appointment {
    private $db;
    private $id;
    private $user_id;
    private $appointment_date;
    private $reason;
    private $status;
    
    /**
     * Constructor
     * @param Database $database - Database object
     */
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Setter for user ID
     */
    public function setUserId($user_id) {
        $this->user_id = $user_id;
    }
    
    /**
     * Setter for appointment date
     */
    public function setAppointmentDate($date) {
        $this->appointment_date = $date;
    }
    
    /**
     * Setter for reason
     */
    public function setReason($reason) {
        $this->reason = $reason;
    }
    
    /**
     * Getter for ID
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * Create new appointment
     * @return bool - True if successful, false otherwise
     */
    public function create() {
        $query = "INSERT INTO appointments (user_id, appointment_date, reason, status) 
                  VALUES (?, ?, ?, 'pending')";
        $stmt = $this->db->executeQuery(
            $query, 
            [$this->user_id, $this->appointment_date, $this->reason], 
            'iss'
        );
        
        if ($stmt->affected_rows > 0) {
            $this->id = $stmt->insert_id;
            $this->status = 'pending';
            return true;
        }
        
        return false;
    }
    
    /**
     * Update appointment status
     * @param int $appointment_id - Appointment ID
     * @param string $status - New status (pending, approved, rejected)
     * @return bool - True if successful, false otherwise
     */
    public function updateStatus($appointment_id, $status) {
        $query = "UPDATE appointments SET status = ? WHERE id = ?";
        $stmt = $this->db->executeQuery($query, [$status, $appointment_id], 'si');
        
        return $stmt->affected_rows > 0;
    }
    
    /**
     * Get appointments by user ID
     * @param int $user_id - User ID
     * @return array - Array of appointments
     */
    public function getByUserId($user_id) {
        $query = "SELECT * FROM appointments WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->executeQuery($query, [$user_id], 'i');
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        return $appointments;
    }
    
    /**
     * Get all appointments
     * @return array - Array of all appointments
     */
    public function getAll() {
        $query = "SELECT a.*, u.name as user_name, u.email as user_email 
                  FROM appointments a 
                  JOIN users u ON a.user_id = u.id 
                  ORDER BY a.created_at DESC";
        $stmt = $this->db->executeQuery($query);
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        return $appointments;
    }
}
?>
