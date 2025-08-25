<?php
session_start();
include 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $delete_sql = "DELETE FROM bookings WHERE id = $id";
    
    if ($conn->query($delete_sql) {
        $_SESSION['success'] = 'Booking deleted successfully.';
    } else {
        $_SESSION['error'] = 'Error deleting booking: ' . $conn->error;
    }
}

header("Location: admin_dashboard.php");
exit();
?>