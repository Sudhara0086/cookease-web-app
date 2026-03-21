<?php
// ============================================
//  CookEase — Helper Functions
//  File: includes/functions.php
// ============================================

// Clean and sanitize user input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Redirect to a page
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Check if email is valid
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Get logged in user's username
function get_username() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : '';
}
?>
