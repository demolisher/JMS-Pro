<?php
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

if (is_admin()) {
    header("Location: admin/dashboard.php");
    exit();
} elseif (is_employer()) {
    header("Location: employer/dashboard.php");
    exit();
} elseif (is_job_seeker()) {
    header("Location: job-seeker/dashboard.php");
    exit();
}
?>
