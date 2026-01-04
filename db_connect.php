<?php
/**
 * Author : Salim Nazir
 * Email : salnazi@gmail.com
 * Powered By : JA Square
 * Module : JA Square Marketplace
 * FILENAME : db_connect.php
 * Path : /ja-square-photo-scrapper/db_connect.php
 * Updated: 2025-12-25 23:55:00 (Asia/Kolkata +5:30)
 * Total Lines : 48
 * Logic : Centralized Database Connection with Environment Detection and whm_cpanel_ prefix.
 */
//error_reporting(0);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host_name = $_SERVER['HTTP_HOST'];
$is_live = (strpos($host_name, 'jafmarketplace.in') !== false);

if ($is_live) {
    include('../../../../live_db_connect.php');
    $tbl_prefix = 'iptracker_';
} else {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'jasquare_ai';
    $tbl_prefix = 'iptracker_';
}

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Global table prefix variable for queries
$table_prefix = $tbl_prefix;
?>