<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_employer()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sent_requests = get_interview_requests('sent', $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - Employer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar {
            background: linear-gradient(135deg, #003d7a, #0066cc);
        }
        .sidebar {
            background: #f8f9fa;
            padding: 20px;
            border-right: 1px solid #ddd;
        }
        .sidebar a {
            display: block;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            color: #333;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #0066cc;
            color: white;
        }
        .request-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 4px solid #0066cc;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-handshake"></i> Job Mediation
        </a>
        <div class="ms-auto">
            <span class="text-white me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h4>Menu</h4>
            <a href="dashboard.php"><i class="fas fa-search"></i> Search Job Seekers</a>
            <a href="my_requests.php" class="active"><i class="fas fa-paper-plane"></i> My Requests</a>
            <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9" style="padding: 40px;">
            <h1>My Interview Requests</h1>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Candidate</th>
                            <th>Specialization</th>
                            <th>Status</th>
                            <th>Sent Date</th>
                            <th>Admin Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sent_requests as $req): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($req['job_seeker_full_name'] ?? $req['job_seeker_name']); ?></td>
                            <td><?php echo htmlspecialchars($req['specialization'] ?? 'N/A'); ?></td>
                            <td><?php echo get_status_badge($req['status']); ?></td>
                            <td><?php echo format_date($req['created_at']); ?></td>
                            <td><?php echo $req['status'] === 'contacted' ? '<span class="text-success">✓ You can contact now</span>' : '—'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (empty($sent_requests)): ?>
            <div class="alert alert-info">You haven't sent any interview requests yet. <a href="dashboard.php">Start searching</a></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
