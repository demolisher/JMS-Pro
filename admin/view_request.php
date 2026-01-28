<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    header("Location: ../login.php");
    exit();
}

$requests = get_interview_requests('all');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $admin_notes = $_POST['admin_notes'] ?? '';
    
    update_request_status($request_id, $status, $admin_notes);
    header("Location: view_request.php?id=$request_id&success=1");
    exit();
}

$request_id = $_GET['id'] ?? null;
if (!$request_id) {
    header("Location: dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT ir.*, 
                        u1.username as employer_name, u1.email as employer_email, e.full_name as employer_full_name,
                        u2.username as job_seeker_name, u2.email as job_seeker_email, j.full_name as job_seeker_full_name
                        FROM interview_requests ir
                        JOIN users u1 ON ir.employer_id = u1.id
                        LEFT JOIN job_seeker_profiles e ON u1.id = e.user_id
                        JOIN users u2 ON ir.job_seeker_id = u2.id
                        LEFT JOIN job_seeker_profiles j ON u2.id = j.user_id
                        WHERE ir.id = ?");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$request = $stmt->get_result()->fetch_assoc();

if (!$request) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Request - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: #003d7a;
            color: white;
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #0066cc;
        }
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h3>Admin Panel</h3>
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="users.php"><i class="fas fa-users"></i> Users</a>
            <a href="requests.php" class="active"><i class="fas fa-envelope"></i> Requests</a>
            <hr>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9" style="padding: 40px;">
            <a href="requests.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back</a>
            
            <h1>Interview Request Details</h1>
            
            <div class="info-card">
                <h3>Employer Information</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($request['employer_full_name'] ?? $request['employer_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($request['employer_email']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($request['employer_name']); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Job Seeker Information</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($request['job_seeker_full_name'] ?? $request['job_seeker_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($request['job_seeker_email']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($request['job_seeker_name']); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Message from Employer</h3>
                <p><?php echo nl2br(htmlspecialchars($request['employer_message'])); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Update Request Status</h3>
                <form method="POST">
                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?php echo $request['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="under_review" <?php echo $request['status'] === 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="contacted" <?php echo $request['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                            <option value="rejected" <?php echo $request['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Admin Notes</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="4"><?php echo htmlspecialchars($request['admin_notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
