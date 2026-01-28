<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Set response header as JSON with UTF-8 encoding
header('Content-Type: application/json; charset=utf-8');

// Check authentication
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => t('messages.login_required')], JSON_UNESCAPED_UNICODE);
    exit;
}

// Check if user is employer or admin
$user = get_user_data($_SESSION['user_id']);
if ($user['user_type'] !== 'employer' && $user['user_type'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => t('messages.must_be_employer')], JSON_UNESCAPED_UNICODE);
    exit;
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')], JSON_UNESCAPED_UNICODE);
    exit;
}

// Get JSON data from request
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!is_array($input)) {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')], JSON_UNESCAPED_UNICODE);
    exit;
}

// Extract data
$job_seeker_id = isset($input['job_seeker_id']) ? intval($input['job_seeker_id']) : 0;
$message = isset($input['message']) ? trim($input['message']) : '';

// Validate data
if (empty($job_seeker_id)) {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Check if job seeker exists
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE id = ? AND user_type = 'job_seeker'");
    $stmt->bind_param("i", $job_seeker_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => t('messages.invalid_request')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $stmt->close();
    
    // Check if request already exists
    $stmt = $mysqli->prepare("SELECT id FROM interview_requests WHERE employer_id = ? AND job_seeker_id = ?");
    $stmt->bind_param("ii", $_SESSION['user_id'], $job_seeker_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => t('messages.already_requested')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $stmt->close();
    
    // Create interview request
    $status = 'pending';
    $stmt = $mysqli->prepare("
        INSERT INTO interview_requests (employer_id, job_seeker_id, employer_message, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->bind_param("iiss", $_SESSION['user_id'], $job_seeker_id, $message, $status);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => t('messages.request_sent'),
            'request_id' => $stmt->insert_id
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => t('messages.error')], JSON_UNESCAPED_UNICODE);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => t('messages.error')
    ], JSON_UNESCAPED_UNICODE);
}
?>
