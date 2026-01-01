<?php
// Start session
session_start();

// Start output buffering to prevent header issues
ob_start();

// Check if user is logged in - if not, redirect to login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
require_once 'config/db.php';

// Gamification system
require_once 'includes/gamification.php';
$gamification = new Gamification($pdo, $_SESSION['user_id']);
$gamification->updateStreak(); // Update daily streak

// Basic Router
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Allowed pages
$allowed_pages = ['dashboard', 'tasks', 'calendar', 'planning', 'journal', 'trash', 'focus', 'kanban', 'analytics', 'library', 'profile', 'badges', 'settings', 'eisenhower', 'education', 'progress'];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

// Include Header
include 'includes/header.php';

// Include Page Content
$page_file = "views/$page.php";

if (file_exists($page_file)) {
    include $page_file;
} else {
    echo "<div class='card text-center'><h2>404 - Page Non Trouvée</h2><p>La page demandée n'existe pas encore.</p></div>";
}

// Include Footer
include 'includes/footer.php';
?>