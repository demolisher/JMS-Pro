<?php
// Helper functions
require_once dirname(__DIR__) . '/config.php';

function upload_cv($file) {
    // Validate file
    if (!isset($file['tmp_name']) || $file['size'] == 0) {
        return ['success' => false, 'message' => 'No file selected'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
    }
    
    // Check file extension
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_ext, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: PDF, DOC, DOCX, TXT'];
    }
    
    // Generate unique filename
    $filename = uniqid('cv_') . '.' . $file_ext;
    $filepath = UPLOAD_DIR . $filename;
    
    // Move file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Error uploading file'];
}

function get_job_seeker_profile($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM job_seeker_profiles WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function search_job_seekers($filters = []) {
    global $conn;
    
    $query = "SELECT u.id, u.username, u.email, j.full_name, j.specialization, j.country, j.gender, j.qualifications
              FROM users u 
              LEFT JOIN job_seeker_profiles j ON u.id = j.user_id 
              WHERE u.user_type = 'job_seeker'";
    
    $params = [];
    $types = "";
    
    // Filter by specialization
    if (!empty($filters['specialization'])) {
        $query .= " AND j.specialization LIKE ?";
        $params[] = '%' . $filters['specialization'] . '%';
        $types .= "s";
    }
    
    // Filter by country
    if (!empty($filters['country'])) {
        $query .= " AND j.country = ?";
        $params[] = $filters['country'];
        $types .= "s";
    }
    
    // Filter by gender
    if (!empty($filters['gender'])) {
        $query .= " AND j.gender = ?";
        $params[] = $filters['gender'];
        $types .= "s";
    }
    
    $stmt = $conn->prepare($query);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function create_interview_request($employer_id, $job_seeker_id, $message) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO interview_requests (employer_id, job_seeker_id, employer_message, status) 
                           VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("iis", $employer_id, $job_seeker_id, $message);
    
    return $stmt->execute();
}

function get_interview_requests($filter_by = 'all', $user_id = null) {
    global $conn;
    
    if ($filter_by === 'received' && $user_id) {
        $stmt = $conn->prepare("SELECT ir.*, u.username as employer_name, e.full_name as employer_full_name
                               FROM interview_requests ir
                               JOIN users u ON ir.employer_id = u.id
                               LEFT JOIN job_seeker_profiles e ON u.id = e.user_id
                               WHERE ir.job_seeker_id = ?
                               ORDER BY ir.created_at DESC");
        $stmt->bind_param("i", $user_id);
    } elseif ($filter_by === 'sent' && $user_id) {
        $stmt = $conn->prepare("SELECT ir.*, u.username as job_seeker_name, j.full_name as job_seeker_full_name
                               FROM interview_requests ir
                               JOIN users u ON ir.job_seeker_id = u.id
                               LEFT JOIN job_seeker_profiles j ON u.id = j.user_id
                               WHERE ir.employer_id = ?
                               ORDER BY ir.created_at DESC");
        $stmt->bind_param("i", $user_id);
    } else {
        $stmt = $conn->prepare("SELECT ir.*, 
                               u1.username as employer_name, e.full_name as employer_full_name,
                               u2.username as job_seeker_name, j.full_name as job_seeker_full_name
                               FROM interview_requests ir
                               JOIN users u1 ON ir.employer_id = u1.id
                               LEFT JOIN job_seeker_profiles e ON u1.id = e.user_id
                               JOIN users u2 ON ir.job_seeker_id = u2.id
                               LEFT JOIN job_seeker_profiles j ON u2.id = j.user_id
                               ORDER BY ir.created_at DESC");
    }
    
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function update_request_status($request_id, $status, $admin_notes = null) {
    global $conn;
    
    if ($admin_notes) {
        $stmt = $conn->prepare("UPDATE interview_requests SET status = ?, admin_notes = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $admin_notes, $request_id);
    } else {
        $stmt = $conn->prepare("UPDATE interview_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $request_id);
    }
    
    return $stmt->execute();
}

function format_date($date) {
    return date('Y-m-d H:i', strtotime($date));
}

function get_status_badge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning">Pending</span>',
        'under_review' => '<span class="badge bg-info">Under Review</span>',
        'contacted' => '<span class="badge bg-success">Contacted</span>',
        'rejected' => '<span class="badge bg-danger">Rejected</span>'
    ];
    
    return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
}

function mask_contact_info($email) {
    // Hide email for non-admins
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        $parts = explode('@', $email);
        return substr($parts[0], 0, 2) . '***@' . $parts[1];
    }
    return $email;
}

// Admin Functions - User Management
function toggle_user_activation($user_id) {
    global $conn;
    
    // Get current status
    $stmt = $conn->prepare("SELECT is_active FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    if (!$result) {
        return false;
    }
    
    // Toggle status
    $new_status = !$result['is_active'];
    $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_status, $user_id);
    
    return $stmt->execute();
}

function delete_interview_request($request_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM interview_requests WHERE id = ?");
    $stmt->bind_param("i", $request_id);
    
    return $stmt->execute();
}

function get_user_by_id($user_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_assoc();
}
?>
