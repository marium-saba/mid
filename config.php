<?php
// config.php — Session + Database include file

// Start session for login system
session_start();

// Include database connection
include("db.php");

// If user is not logged in, redirect (only for protected pages)
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>
