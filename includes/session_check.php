<?php
/**
 * Session Management Utility
 * Syllabus Compliant: PHP Sessions
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in, otherwise redirect to login page
 */
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Check if user is a student
 */
function isStudent() {
    return isset($_SESSION['userType']) && $_SESSION['userType'] == 'student';
}

/**
 * Check if user is an HR
 */
function isHR() {
    return isset($_SESSION['userType']) && $_SESSION['userType'] == 'hr';
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user name
 */
function getCurrentUserName() {
    return ($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '');
}

/**
 * Get current user email
 */
function getCurrentUserEmail() {
    return $_SESSION['email'] ?? '';
}
?>
