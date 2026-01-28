<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'job_mediation_system');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Define base URL
define('BASE_URL', 'http://localhost/JMSPro');

// Session timeout (30 minutes)
define('SESSION_TIMEOUT', 1800);

// File upload configuration
define('UPLOAD_DIR', __DIR__ . '/uploads/cv/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'txt']);

// Check if upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// ===== MULTILINGUAL CONFIGURATION =====
// Default language
define('DEFAULT_LANGUAGE', 'en');
define('SUPPORTED_LANGUAGES', ['en', 'ar', 'fr']);

// Initialize language from URL, session, or browser
if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGUAGES)) {
    $_SESSION['language'] = $_GET['lang'];
} elseif (!isset($_SESSION['language'])) {
    $_SESSION['language'] = DEFAULT_LANGUAGE;
}

$current_language = $_SESSION['language'];
$mysqli = $conn; // Alias for compatibility

// Load translations
function load_translations($lang = null) {
    global $current_language;
    
    if ($lang === null) {
        $lang = $current_language;
    }
    
    $lang_file = __DIR__ . '/languages/' . $lang . '.json';
    
    if (!file_exists($lang_file)) {
        $lang_file = __DIR__ . '/languages/' . DEFAULT_LANGUAGE . '.json';
    }
    
    $translations = json_decode(file_get_contents($lang_file), true);
    return $translations;
}

// Get translation string
function t($key, $lang = null) {
    global $current_language;
    
    if ($lang === null) {
        $lang = $current_language;
    }
    
    static $translations = [];
    
    if (!isset($translations[$lang])) {
        $translations[$lang] = load_translations($lang);
    }
    
    $keys = explode('.', $key);
    $value = $translations[$lang];
    
    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $key; // Return key if translation not found
        }
    }
    
    return $value;
}

// Get current language info
function get_language_info($lang = null) {
    global $current_language;
    
    if ($lang === null) {
        $lang = $current_language;
    }
    
    $translations = load_translations($lang);
    return [
        'code' => $translations['lang_code'] ?? $lang,
        'name' => $translations['lang_name'] ?? ucfirst($lang),
        'dir' => $translations['lang_dir'] ?? 'ltr'
    ];
}

// Replace placeholders in translated strings
function t_replace($key, $replacements = []) {
    $text = t($key);
    foreach ($replacements as $placeholder => $value) {
        $text = str_replace('{' . $placeholder . '}', $value, $text);
    }
    return $text;
}
?>
