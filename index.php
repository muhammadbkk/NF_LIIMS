<?php
// Start session
session_start();

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to dashboard
    header("Location: pages/dashboard.php");
    exit();
} else {
    // Redirect to login page
    header("Location: authentication/login.php");
    exit();
}
?>
