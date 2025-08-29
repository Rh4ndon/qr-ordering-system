<?php
include 'models/functions.php';
session_start();

// Check if the user is logged in
if (isset($_SESSION['is_logged_in'])) {
    // User is logged in
    if (isset($_SESSION['adminId'])) {
        header('Location: admin/dashboard.php');
    } else if (isset($_SESSION['riderId'])) {
        header('Location: rider/dashboard.php');
    } else if (isset($_SESSION['userId'])) {
        header('Location: customer/qr-scan.php');
    }
}
