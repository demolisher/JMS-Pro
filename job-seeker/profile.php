<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_job_seeker()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = get_user_data($user_id);
$profile = get_job_seeker_profile($user_id);

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];

$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.job_seeker_dashboard'],
    ['url' => 'profile.php', 'label' => 'breadcrumb.profile']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('profile.title'); ?> - JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <link rel="stylesheet" href="../assets/css/rtl.css">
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
    </style>
</head>
<body>

<?php include '../includes/breadcrumb.php'; ?>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-handshake"></i> Job Mediation
        </a>
        <div class="ms-auto">
            <span class="text-white me-3"><?php echo t('header.welcome'); ?> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="../logout.php" class="btn btn-light btn-sm"><?php echo t('header.logout'); ?></a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h4><?php echo t('breadcrumb.menu'); ?></h4>
            <a href="dashboard.php"><i class="fas fa-inbox"></i> <?php echo t('breadcrumb.interview_requests'); ?></a>
            <a href="profile.php" class="active"><i class="fas fa-user"></i> <?php echo t('breadcrumb.my_profile'); ?></a>
            <a href="edit_profile.php"><i class="fas fa-edit"></i> <?php echo t('breadcrumb.edit_profile'); ?></a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9" style="padding: 40px;">
            <h1><?php echo t('profile.title'); ?></h1>
            
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.username'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($user['username']); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.full_name'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($profile['full_name'] ?? t('profile.not_set')); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.email'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.phone'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($user['phone'] ?? t('profile.not_provided')); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.specialization'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($profile['specialization'] ?? t('profile.not_set')); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.country'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($profile['country'] ?? t('profile.not_set')); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.gender'); ?>:</strong></label>
                        <p><?php echo htmlspecialchars($profile['gender'] ?? t('profile.not_set')); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.qualifications'); ?>:</strong></label>
                        <p><?php echo nl2br(htmlspecialchars($profile['qualifications'] ?? t('profile.not_set'))); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><strong><?php echo t('profile.cv'); ?>:</strong></label>
                        <?php if (!empty($profile['cv_file_path'])): ?>
                            <p><i class="fas fa-file"></i> <a href="../uploads/cv/<?php echo htmlspecialchars($profile['cv_file_path']); ?>" target="_blank"><?php echo htmlspecialchars($profile['cv_file_path']); ?></a></p>
                        <?php else: ?>
                            <p class="text-danger"><?php echo t('profile.no_cv'); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <a href="edit_profile.php" class="btn btn-primary"><i class="fas fa-edit"></i> <?php echo t('profile.edit_button'); ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
