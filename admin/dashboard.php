<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    header("Location: ../login.php");
    exit();
}

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];

$requests = get_interview_requests('all');
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM interview_requests WHERE status = 'pending'")->fetch_assoc()['count'];

$action = $_POST['action'] ?? '';
if ($action === 'update_status') {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $admin_notes = $_POST['admin_notes'] ?? '';
    
    update_request_status($request_id, $status, $admin_notes);
    header("Location: dashboard.php?success=1");
    exit();
}

// Set breadcrumb
$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.admin_dashboard']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('pages.admin_title'); ?> - JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="../assets/css/rtl.css">
    <style>
        .sidebar {
            background: #003d7a;
            color: white;
            min-height: 100vh;
            padding: 20px;
            position: sticky;
            top: 80px;
        }
        
        html[dir="rtl"] .sidebar {
            border-left: 1px solid #0066cc;
        }
        
        html[dir="ltr"] .sidebar {
            border-right: 1px solid #0066cc;
        }
        
        .sidebar h3 {
            margin-bottom: 20px;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: #0066cc;
            padding-left: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #003d7a, #0066cc);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            margin: 0;
        }
        
        .content-area {
            padding: 30px;
            padding-top: 100px;
        }
        
        html[dir="rtl"] .content-area {
            padding-right: 30px;
        }
    </style>
</head>
<body>

<?php include '../includes/breadcrumb.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h3><?php echo t('breadcrumb.admin_dashboard'); ?></h3>
            <a href="dashboard.php" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'dashboard.php') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> <?php echo t('breadcrumb.dashboard'); ?>
            </a>
            <a href="users.php" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'users.php') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> <?php echo t('breadcrumb.users'); ?>
            </a>
            <a href="requests.php" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'requests.php') !== false) ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> <?php echo t('breadcrumb.requests'); ?>
            </a>
            <hr style="border-color: #0066cc;">
            <a href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> <?php echo t('header.logout'); ?>
            </a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 content-area">
            <h1><?php echo t('pages.admin_title'); ?></h1>
            
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <h3><?php echo $total_users; ?></h3>
                        <p><?php echo t('breadcrumb.users'); ?></p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <h3><?php echo count($requests); ?></h3>
                        <p><?php echo t('breadcrumb.requests'); ?></p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <h3><?php echo $pending_requests; ?></h3>
                        <p><?php echo t('search.searching'); ?></p>
                    </div>
                </div>
            </div>
            
            <h2><?php echo t('breadcrumb.requests'); ?></h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th><?php echo t('hero.title'); ?></th>
                            <th><?php echo t('search.title'); ?></th>
                            <th><?php echo t('messages.success'); ?></th>
                            <th><?php echo t('pages.login_title'); ?></th>
                            <th><?php echo t('messages.confirm'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($requests, 0, 10) as $req): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($req['employer_name']); ?></td>
                            <td><?php echo htmlspecialchars($req['job_seeker_name']); ?></td>
                            <td><?php echo get_status_badge($req['status']); ?></td>
                            <td><?php echo format_date($req['created_at']); ?></td>
                            <td>
                                <a href="view_request.php?id=<?php echo $req['id']; ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> <?php echo t('messages.confirm'); ?>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
