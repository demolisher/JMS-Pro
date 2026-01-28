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

// Handle request deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $request_id = $_POST['request_id'] ?? null;
    
    if ($action === 'delete_request' && $request_id) {
        if (delete_interview_request($request_id)) {
            header("Location: requests.php");
            exit();
        }
    }
}

$requests = get_interview_requests('all');

// Set breadcrumb
$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.admin_dashboard'],
    ['url' => 'requests.php', 'label' => 'breadcrumb.requests']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('breadcrumb.requests'); ?> - JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="../assets/css/rtl.css">
    <style>
        .sidebar {
            background: #003d7a;
            color: white;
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
            font-size: 1.2rem;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: #0066cc;
            padding-left: 20px;
        }
        
        .content-area {
            padding: 20px;
            padding-top: 30px;
        }
        
        .delete-form {
            display: inline;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                margin-bottom: 20px;
            }
            
            .sidebar a {
                padding: 8px 12px;
                font-size: 0.9rem;
            }
            
            .content-area {
                padding: 15px;
                padding-top: 20px;
            }
            
            .btn-sm {
                padding: 0.35rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<?php include '../includes/breadcrumb.php'; ?>

<div class="container-fluid">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 sidebar">
            <h3><?php echo t('breadcrumb.admin_dashboard'); ?></h3>
            <a href="dashboard.php">
                <i class="fas fa-chart-line"></i> <?php echo t('breadcrumb.dashboard'); ?>
            </a>
            <a href="users.php">
                <i class="fas fa-users"></i> <?php echo t('breadcrumb.users'); ?>
            </a>
            <a href="requests.php" class="active">
                <i class="fas fa-envelope"></i> <?php echo t('breadcrumb.requests'); ?>
            </a>
            <hr style="border-color: #0066cc;">
            <a href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> <?php echo t('header.logout'); ?>
            </a>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 content-area">
            <h1><?php echo t('breadcrumb.requests'); ?></h1>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th><?php echo t('admin.employer') ?? 'Employer'; ?></th>
                            <th><?php echo t('admin.job_seeker') ?? 'Job Seeker'; ?></th>
                            <th><?php echo t('admin.status') ?? 'Status'; ?></th>
                            <th><?php echo t('admin.date') ?? 'Date'; ?></th>
                            <th><?php echo t('admin.actions') ?? 'Actions'; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($requests) > 0): ?>
                            <?php foreach ($requests as $req): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($req['employer_full_name'] ?? $req['employer_name']); ?></td>
                                <td><?php echo htmlspecialchars($req['job_seeker_full_name'] ?? $req['job_seeker_name']); ?></td>
                                <td><?php echo get_status_badge($req['status']); ?></td>
                                <td><?php echo format_date($req['created_at']); ?></td>
                                <td>
                                    <a href="view_request.php?id=<?php echo $req['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <form method="POST" class="delete-form" onsubmit="return confirm('<?php echo t('admin.confirm_delete') ?? 'Are you sure?'; ?>')" style="display: inline-block; margin-left: 5px;">
                                        <input type="hidden" name="action" value="delete_request">
                                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4"><?php echo t('admin.no_requests') ?? 'No requests found'; ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
