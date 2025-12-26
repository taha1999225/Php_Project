<?php
/**
 * FileUploader Class
 * Handles file upload operations with validation
 */
class FileUploader {
    private $db;
    private $allowed_types;
    private $max_size;
    private $upload_dir;
    
    /**
     * Constructor
     * @param Database $database - Database object
     */
    public function __construct($database) {
        $this->db = $database;
        $this->allowed_types = ALLOWED_FILE_TYPES;
        $this->max_size = MAX_FILE_SIZE;
        $this->upload_dir = UPLOAD_DIR;
        
        // Create upload directory if it doesn't exist
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0777, true);
        }
    }
    
    /**
     * Validate file
     * @param array $file - $_FILES array element
     * @return array - ['valid' => bool, 'error' => string]
     */
    public function validateFile($file) {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'error' => 'File upload error'];
        }
        
        // Validate file size
        if ($file['size'] > $this->max_size) {
            return ['valid' => false, 'error' => 'File size exceeds maximum limit (5MB)'];
        }
        
        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, $this->allowed_types)) {
            return ['valid' => false, 'error' => 'Invalid file type. Only PDF, JPG, and PNG allowed'];
        }
        
        // Validate file extension
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        
        if (!in_array($file_extension, $allowed_extensions)) {
            return ['valid' => false, 'error' => 'Invalid file extension'];
        }
        
        return ['valid' => true, 'error' => ''];
    }
    
    /**
     * Upload file
     * @param array $file - $_FILES array element
     * @param int $user_id - User ID
     * @param int $appointment_id - Appointment ID (optional)
     * @return array - ['success' => bool, 'message' => string, 'file_id' => int]
     */
    public function upload($file, $user_id, $appointment_id = null) {
        // Validate file
        $validation = $this->validateFile($file);
        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['error'], 'file_id' => null];
        }
        
        // Generate unique filename
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $unique_filename = uniqid('file_', true) . '.' . $file_extension;
        $upload_path = $this->upload_dir . $unique_filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
            return ['success' => false, 'message' => 'Failed to move uploaded file', 'file_id' => null];
        }
        
        // Save file information to database
        $query = "INSERT INTO uploaded_files 
                  (user_id, appointment_id, filename, original_filename, file_type, file_size, upload_path) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->executeQuery(
            $query,
            [
                $user_id,
                $appointment_id,
                $unique_filename,
                $file['name'],
                $file['type'],
                $file['size'],
                $upload_path
            ],
            'iisssss'
        );
        
        if ($stmt->affected_rows > 0) {
            return [
                'success' => true, 
                'message' => 'File uploaded successfully', 
                'file_id' => $stmt->insert_id
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to save file information', 'file_id' => null];
    }
    
    /**
     * Get files by user ID
     * @param int $user_id - User ID
     * @return array - Array of files
     */
    public function getFilesByUserId($user_id) {
        $query = "SELECT * FROM uploaded_files WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->executeQuery($query, [$user_id], 'i');
        $result = $stmt->get_result();
        
        $files = [];
        while ($row = $result->fetch_assoc()) {
            $files[] = $row;
        }
        
        return $files;
    }
}
?>
