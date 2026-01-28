<?php
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    header("Location: dashboard.php");
    exit();
}

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $user_type = $_POST['user_type'] ?? '';
    
    if ($password !== $confirm_password) {
        $error = t_replace('messages.error', ['error' => 'Passwords do not match']);
    } elseif (strlen($password) < 6) {
        $error = t_replace('messages.error', ['error' => 'Password must be at least 6 characters']);
    } elseif (register($username, $email, $password, $phone, $user_type)) {
        // Get the new user ID and create profile if job seeker
        $user_result = $conn->query("SELECT id FROM users WHERE username = '$username'");
        $user = $user_result->fetch_assoc();
        
        if ($user_type === 'job_seeker') {
            $stmt = $conn->prepare("INSERT INTO job_seeker_profiles (user_id) VALUES (?)");
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();
        }
        
        $success = t('messages.success');
        header("refresh:2; url=login.php");
    } else {
        $error = t('messages.error');
    }
}

// Set breadcrumb
$breadcrumb_items = [
    ['url' => 'register.php', 'label' => 'breadcrumb.register']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('pages.register_title'); ?> - JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/rtl.css">
    <style>
        body {
            background: linear-gradient(135deg, #003d7a 0%, #0066cc 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            padding-top: 100px;
        }
        
        .breadcrumb-nav {
            background-color: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid #dee2e6;
            padding: 12px 0;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .register-container {
            background: white;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            margin-bottom: 40px;
        }
        
        .register-container h2 {
            text-align: center;
            margin-bottom: 0.5rem;
            color: #003d7a;
        }
        
        .register-container .subtitle {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 2rem;
        }
        
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        html[dir="rtl"] .form-control,
        html[dir="rtl"] .form-select {
            text-align: right;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #003d7a, #0066cc);
            border: none;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            color: white;
        }
        
        .btn-register:hover {
            background: linear-gradient(135deg, #002a5a, #004fa0);
            color: white;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        
        .login-link a {
            color: #0066cc;
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php
// Include breadcrumb
include 'includes/breadcrumb.php';
?>

<div class="register-container">
    <h2><?php echo t('pages.register_title'); ?></h2>
    <p class="subtitle"><?php echo t('pages.register_desc'); ?></p>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="register.php">
        <div class="mb-3">
            <label for="username" class="form-label"><?php echo t('header.login'); ?></label>
            <input type="text" class="form-control" id="username" name="username" placeholder="<?php echo t('header.login'); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com" required>
        </div>
        
        <div class="mb-3">
            <label for="phone" class="form-label"><?php echo t('search.country'); ?></label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="+1 (555) 000-0000">
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label"><?php echo t('messages.send'); ?></label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>
        
        <div class="mb-3">
            <label for="confirm_password" class="form-label"><?php echo t('messages.confirm'); ?></label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
        </div>
        
        <div class="mb-3">
            <label for="user_type" class="form-label"><?php echo t('cta.ready'); ?></label>
            <select class="form-select" id="user_type" name="user_type" required>
                <option value=""><?php echo t('search.all_genders'); ?></option>
                <option value="job_seeker"><?php echo t('breadcrumb.job_seeker_dashboard'); ?></option>
                <option value="employer"><?php echo t('breadcrumb.employer_dashboard'); ?></option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary btn-register w-100"><?php echo t('pages.register_title'); ?></button>
    </form>
    
    <hr>
    
    <p class="login-link">
        <?php echo t('pages.login_desc'); ?> <a href="login.php"><?php echo t('header.login'); ?></a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
