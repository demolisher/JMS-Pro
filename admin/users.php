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

// Handle user activation toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = $_POST['user_id'] ?? null;
    
    if ($action === 'toggle_activation' && $user_id) {
        toggle_user_activation($user_id);
        header("Location: users.php");
        exit();
    }
}

$users = $conn->query("SELECT u.*, 
                       CASE 
                           WHEN u.user_type = 'job_seeker' THEN j.full_name
                           ELSE NULL 
                       END as full_name
                       FROM users u 
                       LEFT JOIN job_seeker_profiles j ON u.id = j.user_id
                       ORDER BY u.user_type, u.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Set breadcrumb
$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.admin_dashboard'],
    ['url' => 'users.php', 'label' => 'breadcrumb.users']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('breadcrumb.users'); ?> - JMS Pro</title>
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
        
        .badge-user-type {
            font-size: 0.85rem;
        }
        
        .content-area {
            padding: 20px;
            padding-top: 30px;
        }
        
        .status-switch {
            cursor: pointer;
        }
        
        .toggle-form {
            display: inline;
        }
        
        .active-status {
            color: #28a745;
        }
        
        .inactive-status {
            color: #dc3545;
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
            <a href="users.php" class="active">
                <i class="fas fa-users"></i> <?php echo t('breadcrumb.users'); ?>
            </a>
            <a href="requests.php">
                <i class="fas fa-envelope"></i> <?php echo t('breadcrumb.requests'); ?>
            </a>
            <hr style="border-color: #0066cc;">
            <a href="../logout.php">
                <i class="fas fa-sign-out-alt"></i> <?php echo t('header.logout'); ?>
            </a>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 content-area">
            <h1><?php echo t('breadcrumb.users'); ?></h1>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th><?php echo t('header.login'); ?></th>
                            <th>Email</th>
                            <th><?php echo t('pages.login_title'); ?></th>
                            <th><?php echo t('search.country'); ?></th>
                            <th><?php echo t('messages.confirm'); ?></th>
                            <th><?php echo t('messages.success'); ?></th>
                            <th><?php echo t('messages.send'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <?php 
                                $badge_class = $user['user_type'] === 'admin' ? 'danger' : ($user['user_type'] === 'employer' ? 'info' : 'success');
                                ?>
                                <span class="badge bg-<?php echo $badge_class; ?> badge-user-type">
                                    <?php echo ucfirst(str_replace('_', ' ', $user['user_type'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            <td>
                                <form method="POST" class="toggle-form" style="display:inline;">
                                    <input type="hidden" name="action" value="toggle_activation">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <?php if (($user['is_active'] ?? 1) == 1): ?>
                                        <span class="badge bg-success active-status status-switch" onclick="if(confirm('Deactivate user?')) this.closest('form').submit();">
                                            <i class="fas fa-check"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger inactive-status status-switch" onclick="if(confirm('Activate user?')) this.closest('form').submit();">
                                            <i class="fas fa-times"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                </form>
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
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
