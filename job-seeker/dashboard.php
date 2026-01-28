<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_job_seeker()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$profile = get_job_seeker_profile($user_id);
$received_requests = get_interview_requests('received', $user_id);

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];

$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.job_seeker_dashboard']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('breadcrumb.interview_requests'); ?> - JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="../assets/css/rtl.css">
    <style>
        .sidebar {
            background: #f8f9fa;
            padding: 20px;
            min-height: 100vh;
        }
        
        html[dir="rtl"] .sidebar {
            border-left: 1px solid #ddd;
        }
        
        html[dir="ltr"] .sidebar {
            border-right: 1px solid #ddd;
        }
        
        .sidebar h4 {
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 5px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .sidebar a:hover {
            background: #e9ecef;
            color: #0066cc;
        }
        
        .sidebar a.active {
            background: #0066cc;
            color: white;
            font-weight: 500;
        }
        
        .content-area {
            padding: 30px;
        }
        
        .request-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                margin-bottom: 20px;
            }
            
            .content-area {
                padding: 20px;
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
            <h4><i class="fas fa-briefcase"></i> <?php echo t('breadcrumb.menu'); ?></h4>
            <a href="dashboard.php" class="active"><i class="fas fa-inbox"></i> <?php echo t('breadcrumb.interview_requests'); ?></a>
            <a href="profile.php"><i class="fas fa-user"></i> <?php echo t('breadcrumb.my_profile'); ?></a>
            <a href="edit_profile.php"><i class="fas fa-edit"></i> <?php echo t('breadcrumb.edit_profile'); ?></a>
            <hr>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> <?php echo t('header.logout'); ?></a>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 content-area">
            <h1><?php echo t('breadcrumb.my_requests'); ?></h1>
            
            <?php if (!$profile['full_name']): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> <?php echo t('profile.complete_profile'); ?> <a href="edit_profile.php"><?php echo t('breadcrumb.edit_profile'); ?></a>
            </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th><?php echo t('admin.employer'); ?></th>
                            <th><?php echo t('messages.message'); ?></th>
                            <th><?php echo t('admin.status'); ?></th>
                            <th><?php echo t('admin.date'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($received_requests) > 0): ?>
                            <?php foreach ($received_requests as $req): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($req['employer_full_name'] ?? $req['employer_name']); ?></td>
                                <td><?php echo htmlspecialchars(substr($req['employer_message'], 0, 50)); ?>...</td>
                                <td><?php echo get_status_badge($req['status']); ?></td>
                                <td><?php echo format_date($req['created_at']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4"><?php echo t('profile.no_requests'); ?></td>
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
