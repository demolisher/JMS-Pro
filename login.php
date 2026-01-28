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
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = t('messages.login_required');
    }
}

// Set breadcrumb
$breadcrumb_items = [
    ['url' => 'login.php', 'label' => 'breadcrumb.login']
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('pages.login_title'); ?> - JMS Pro</title>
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
            padding-top: 80px;
        }
        
        html[dir="rtl"] body {
            flex-direction: column;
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
        
        .login-container {
            background: white;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            margin-bottom: 40px;
        }
        
        .login-container h2 {
            text-align: center;
            margin-bottom: 0.5rem;
            color: #003d7a;
        }
        
        .login-container .subtitle {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 2rem;
        }
        
        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        html[dir="rtl"] .form-control {
            text-align: right;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #003d7a, #0066cc);
            border: none;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            color: white;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, #002a5a, #004fa0);
            color: white;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1rem;
        }
        
        .register-link a {
            color: #0066cc;
            text-decoration: none;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php
// Include breadcrumb
include 'includes/breadcrumb.php';
?>

<div class="login-container">
    <h2><?php echo t('pages.login_title'); ?></h2>
    <p class="subtitle"><?php echo t('pages.login_desc'); ?></p>
    
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="login.php">
        <div class="mb-3">
            <label for="username" class="form-label"><?php echo t('header.login'); ?></label>
            <input type="text" class="form-control" id="username" name="username" placeholder="<?php echo t('header.login'); ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label"><?php echo t('messages.send'); ?></label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>
        
        <button type="submit" class="btn btn-primary btn-login w-100"><?php echo t('header.login'); ?></button>
    </form>
    
    <hr>
    
    <p class="register-link">
        <?php echo t('cta.join'); ?> <a href="register.php"><?php echo t('pages.register_title'); ?></a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
