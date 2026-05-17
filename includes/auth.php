<?php
// Prevent multiple session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Use absolute path from project root
define('ROOT_PATH', dirname(__DIR__));   // This is the fix

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/includes/functions.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}
?>