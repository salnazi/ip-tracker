<?php
/**
 * Author : Salim Nazir / JA Square
 * Purpose: Complete Session Reset
 */
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

// Destroy session
session_destroy();

// Redirect to admin
header("Location: admin.php");
exit;