<?php
/**
 * Appointment API
 * Create, fetch, and update appointments (JWT protected)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';
require_once '../includes/library.php';
require_once '../classes/Database.php';
require_once '../classes/Appointment.php';

$decoded = authenticate_api_request();

if (!$decoded) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing token']);
    exit;
}

$user_id = $decoded['user_id'];
$user_role = isset($decoded['role']) ? $decoded['role'] : 'user';

// Handle different request methods
$method = $_SERVER['REQUEST_METHOD'];

$db = new Database();
$appointment = new Appointment($db);

// Using switch to handle different HTTP methods
switch ($method) {
    case 'GET':
        if ($user_role === 'admin') {
            $appointments = $appointment->getAll();
        } else {
            $appointments = $appointment->getByUserId($user_id);
        }
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'appointments' => $appointments
        ]);
        break;
        
    case 'POST':
        // Create new appointment
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['appointment_date']) || !isset($input['reason'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }
        
        $appointment->setUserId($user_id);
        $appointment->setAppointmentDate($input['appointment_date']);
        $appointment->setReason($input['reason']);
        
        if ($appointment->create()) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Appointment created',
                'appointment_id' => $appointment->getId()
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to create appointment']);
        }
        break;
    
    case 'PUT':
        if ($user_role !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Admin access required']);
            exit;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['appointment_id']) || !isset($input['status'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Missing appointment_id or status']);
            exit;
        }
        
        $appointment_id = (int)$input['appointment_id'];
        $status = $input['status'];
        
        // Validate status
        if (!in_array($status, ['pending', 'approved', 'rejected'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit;
        }
        
        if ($appointment->updateStatus($appointment_id, $status)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => "Appointment {$status} successfully"
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}

$db->close();
?>
