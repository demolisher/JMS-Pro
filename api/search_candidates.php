<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Set response header as JSON with UTF-8 encoding
header('Content-Type: application/json; charset=utf-8');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')]);
    exit;
}

// Get JSON data from request
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!is_array($input)) {
    echo json_encode(['success' => false, 'message' => t('messages.invalid_request')]);
    exit;
}

// Extract filters
$specialization = isset($input['specialization']) ? trim($input['specialization']) : '';
$country = isset($input['country']) ? trim($input['country']) : '';
$gender = isset($input['gender']) ? trim($input['gender']) : '';

// Build filter array
$filters = [];
if (!empty($specialization)) {
    $filters['specialization'] = $specialization;
}
if (!empty($country)) {
    $filters['country'] = $country;
}
if (!empty($gender)) {
    $filters['gender'] = $gender;
}

try {
    // Search candidates using the search_job_seekers function
    $candidates = search_job_seekers($filters);
    
    // Return results with proper UTF-8 encoding
    echo json_encode([
        'success' => true,
        'message' => t('messages.success'),
        'candidates' => $candidates
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => t('messages.error') . ': ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
