<?php
// index.php - Home page that redirects to appropriate page based on login status

session_start();

if (isset($_SESSION['user_id'])) {
    // If logged in, redirect to dashboard
    header("Location: dashboard.php");
} else {
    // If not logged in, redirect to login page
    header("Location: login.php");
}
exit();
?>
