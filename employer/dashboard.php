<?php
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!is_employer()) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$filters = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'search') {
    $filters = [
        'specialization' => $_POST['specialization'] ?? '',
        'country' => $_POST['country'] ?? '',
        'gender' => $_POST['gender'] ?? ''
    ];
}

$job_seekers = search_job_seekers($filters);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_request') {
    $job_seeker_id = $_POST['job_seeker_id'];
    $message = $_POST['message'] ?? '';
    
    if (create_interview_request($user_id, $job_seeker_id, $message)) {
        $success = "Interview request sent successfully!";
    }
}

$sent_requests = get_interview_requests('sent', $user_id);

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];

$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.employer_dashboard']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('search.title'); ?> - JMS Pro</title>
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
        
        .search-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .candidate-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .candidate-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
            <a href="dashboard.php" class="active"><i class="fas fa-search"></i> <?php echo t('search.title'); ?></a>
            <a href="my_requests.php"><i class="fas fa-paper-plane"></i> <?php echo t('breadcrumb.my_requests'); ?></a>
            <a href="profile.php"><i class="fas fa-user"></i> <?php echo t('breadcrumb.my_profile'); ?></a>
            <hr>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> <?php echo t('header.logout'); ?></a>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9 col-md-8 content-area">
            <h1><?php echo t('search.title'); ?></h1>
            
            <!-- Search Form -->
            <div class="search-form">
                <h5><?php echo t('search.title'); ?></h5>
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><?php echo t('search.specialization'); ?></label>
                            <input type="text" class="form-control" name="specialization" placeholder="<?php echo t('search.all_specializations'); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><?php echo t('search.country'); ?></label>
                            <input type="text" class="form-control" name="country" placeholder="<?php echo t('search.all_countries'); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label"><?php echo t('search.gender'); ?></label>
                            <select class="form-select" name="gender">
                                <option value="">-- All --</option>
                                <option value="male"><?php echo t('profile.male'); ?></option>
                                <option value="female"><?php echo t('profile.female'); ?></option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100" name="action" value="search">
                                <i class="fas fa-search"></i> <?php echo t('search.search'); ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Search Results -->
            <?php if (!empty($job_seekers)): ?>
            <h5><?php echo t('search.results'); ?></h5>
            <div class="row">
                <?php foreach ($job_seekers as $seeker): ?>
                <div class="col-md-6 mb-4">
                    <div class="candidate-card">
                        <h6><?php echo htmlspecialchars($seeker['full_name']); ?></h6>
                        <p><strong><?php echo t('search.specialization'); ?>:</strong> <?php echo htmlspecialchars($seeker['specialization'] ?? 'N/A'); ?></p>
                        <p><strong><?php echo t('search.country'); ?>:</strong> <?php echo htmlspecialchars($seeker['country'] ?? 'N/A'); ?></p>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="send_request">
                            <input type="hidden" name="job_seeker_id" value="<?php echo $seeker['user_id']; ?>">
                            <textarea name="message" class="form-control form-control-sm mb-2" rows="2" placeholder="<?php echo t('messages.message'); ?>"></textarea>
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="fas fa-paper-plane"></i> <?php echo t('search.send_request'); ?>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
                <div class="modal fade" id="requestModal<?php echo $seeker['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Send Interview Request</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="action" value="send_request">
                                <input type="hidden" name="job_seeker_id" value="<?php echo $seeker['id']; ?>">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Candidate: <?php echo htmlspecialchars($seeker['full_name'] ?? $seeker['username']); ?></label>
                                        <textarea class="form-control" name="message" placeholder="Your message..." rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Send Request</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($job_seekers)): ?>
            <div class="alert alert-info">No job seekers found matching your criteria.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
