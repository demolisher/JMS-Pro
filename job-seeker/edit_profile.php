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
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $country = $_POST['country'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $qualifications = $_POST['qualifications'] ?? '';
    $birth_date = $_POST['birth_date'] ?? '';
    
    // Check if profile exists
    $check = $conn->query("SELECT id FROM job_seeker_profiles WHERE user_id = $user_id");
    
    if ($check->num_rows > 0) {
        // Update
        $stmt = $conn->prepare("UPDATE job_seeker_profiles SET full_name=?, specialization=?, country=?, gender=?, qualifications=?, birth_date=? WHERE user_id=?");
        $stmt->bind_param("ssssssi", $full_name, $specialization, $country, $gender, $qualifications, $birth_date, $user_id);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO job_seeker_profiles (user_id, full_name, specialization, country, gender, qualifications, birth_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $user_id, $full_name, $specialization, $country, $gender, $qualifications, $birth_date);
    }
    
    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
        $profile = get_job_seeker_profile($user_id);
    } else {
        $error = "Error updating profile";
    }
    
    // Handle CV upload
    if (isset($_FILES['cv']) && $_FILES['cv']['size'] > 0) {
        $upload_result = upload_cv($_FILES['cv']);
        if ($upload_result['success']) {
            $stmt = $conn->prepare("UPDATE job_seeker_profiles SET cv_file_path=? WHERE user_id=?");
            $stmt->bind_param("si", $upload_result['filename'], $user_id);
            $stmt->execute();
            $success = "Profile and CV updated successfully!";
        } else {
            $error = $upload_result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo get_language_info()['code']; ?>" dir="<?php echo get_language_info()['dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('profile.edit_title'); ?> - JMS Pro</title>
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

<?php 
$breadcrumb_items = [
    ['url' => 'dashboard.php', 'label' => 'breadcrumb.job_seeker_dashboard'],
    ['url' => 'edit_profile.php', 'label' => 'breadcrumb.edit_profile']
];
include '../includes/breadcrumb.php'; 
?>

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
            <a href="profile.php"><i class="fas fa-user"></i> <?php echo t('breadcrumb.my_profile'); ?></a>
            <a href="edit_profile.php" class="active"><i class="fas fa-edit"></i> <?php echo t('breadcrumb.edit_profile'); ?></a>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9" style="padding: 40px;">
            <h1><?php echo t('profile.edit_title'); ?></h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?php echo t('messages.error'); ?>: <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show"><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="full_name" class="form-label"><?php echo t('profile.full_name'); ?></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="specialization" class="form-label"><?php echo t('profile.specialization'); ?></label>
                            <input type="text" class="form-control" id="specialization" name="specialization" value="<?php echo htmlspecialchars($profile['specialization'] ?? ''); ?>" placeholder="<?php echo t('profile.placeholder_specialization'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="country" class="form-label"><?php echo t('profile.country'); ?></label>
                            <input type="text" class="form-control" id="country" name="country" value="<?php echo htmlspecialchars($profile['country'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="gender" class="form-label"><?php echo t('profile.gender'); ?></label>
                            <select class="form-select" id="gender" name="gender">
                                <option value=""><?php echo t('profile.select'); ?></option>
                                <option value="male" <?php echo $profile['gender'] === 'male' ? 'selected' : ''; ?>><?php echo t('profile.male'); ?></option>
                                <option value="female" <?php echo $profile['gender'] === 'female' ? 'selected' : ''; ?>><?php echo t('profile.female'); ?></option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="birth_date" class="form-label"><?php echo t('profile.birth_date'); ?></label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($profile['birth_date'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="qualifications" class="form-label"><?php echo t('profile.qualifications'); ?></label>
                            <textarea class="form-control" id="qualifications" name="qualifications" rows="4" placeholder="<?php echo t('profile.placeholder_qualifications'); ?>"><?php echo htmlspecialchars($profile['qualifications'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cv" class="form-label"><?php echo t('profile.cv_upload'); ?></label>
                            <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx,.txt">
                            <?php if (!empty($profile['cv_file_path'])): ?>
                                <small class="text-muted"><?php echo t('profile.current_cv'); ?>: <?php echo htmlspecialchars($profile['cv_file_path']); ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo t('profile.save_changes'); ?></button>
                        <a href="profile.php" class="btn btn-secondary"><?php echo t('profile.cancel'); ?></a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
