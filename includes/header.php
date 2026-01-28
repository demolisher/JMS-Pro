<?php
$baseDir = dirname(dirname(__FILE__));
require_once $baseDir . '/config.php';
require_once $baseDir . '/includes/auth.php';
require_once $baseDir . '/includes/functions.php';

$lang_info = get_language_info();
$lang_code = $lang_info['code'];
$lang_dir = $lang_info['dir'];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>" dir="<?php echo $lang_dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JMS Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/rtl.css">
    <style>
        .language-switcher-wrapper {
            position: relative;
            display: inline-block;
        }
        
        .language-switcher-btn {
            background: none;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            font-size: 14px;
            color: #0066cc;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        
        .language-switcher-btn:hover {
            color: #003d7a;
            text-decoration: underline;
        }
        
        .language-switcher-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            min-width: 180px;
            z-index: 1000;
            margin-top: 5px;
        }
        
        html[dir="rtl"] .language-switcher-menu {
            right: auto;
            left: 0;
        }
        
        .language-switcher-menu.show {
            display: block;
        }
        
        .language-switcher-menu a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .language-switcher-menu a:last-child {
            border-bottom: none;
        }
        
        .language-switcher-menu a:hover {
            background-color: #f8f9fa;
            color: #0066cc;
        }
        
        .language-switcher-menu a.active {
            background-color: #e7f1ff;
            color: #0066cc;
            font-weight: 600;
        }
        
        html[dir="rtl"] .navbar {
            flex-direction: row-reverse;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <strong>JMS Pro</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><?php echo t('header.home'); ?></a>
                </li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><?php echo t('header.dashboard'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><?php echo t('header.logout'); ?></a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><?php echo t('header.login'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php"><?php echo t('header.register'); ?></a>
                    </li>
                <?php endif; ?>
                
                <!-- Language Switcher -->
                <li class="nav-item language-switcher-wrapper">
                    <button class="language-switcher-btn" onclick="toggleLanguageMenu(this)">
                        <span id="current-lang-flag">
                            <?php 
                            $flags = ['en' => '🇬🇧', 'ar' => '🇸🇦', 'fr' => '🇫🇷'];
                            echo isset($flags[$lang_code]) ? $flags[$lang_code] : '🌐';
                            ?>
                        </span>
                        <span><?php echo t('header.language'); ?></span>
                    </button>
                    <div class="language-switcher-menu" id="language-menu">
                        <a href="?lang=en" class="<?php echo ($lang_code === 'en') ? 'active' : ''; ?>">
                            🇬🇧 English
                        </a>
                        <a href="?lang=ar" class="<?php echo ($lang_code === 'ar') ? 'active' : ''; ?>">
                            🇸🇦 العربية
                        </a>
                        <a href="?lang=fr" class="<?php echo ($lang_code === 'fr') ? 'active' : ''; ?>">
                            🇫🇷 Français
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
function toggleLanguageMenu(btn) {
    const menu = btn.nextElementSibling;
    menu.classList.toggle('show');
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.language-switcher-wrapper')) {
            menu.classList.remove('show');
        }
    });
}

// Update language switcher when language changes
function updateLanguageSwitcher() {
    const langCode = new URLSearchParams(window.location.search).get('lang') || 'en';
    const flags = {'en': '🇬🇧', 'ar': '🇸🇦', 'fr': '🇫🇷'};
    document.getElementById('current-lang-flag').textContent = flags[langCode] || '🌐';
}

document.addEventListener('DOMContentLoaded', updateLanguageSwitcher);
</script>
