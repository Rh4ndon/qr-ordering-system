<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../models/functions.php';

// Delete a admin (expects JSON input)
if ($_GET['deleteId'] && is_numeric($_GET['deleteId'])) {



    $response = ['success' => false, 'error' => ''];


    $adminId = filter_var(trim($_GET['deleteId']), FILTER_SANITIZE_NUMBER_INT);



    $result = deleteRecord('admin', "adminId = $adminId");



    if ($result) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to delete admin.';
    }


    if ($response['success']) {
        header('Location: ../../admin/admin-management.php?msg=' . urlencode('Admin deleted successfully.'));
    } else {
        header('Location: ../../admin/admin-management.php?error=' . urlencode($response['error']));
    }
    exit();
} else {
    header('Location: ../../admin/admin-management.php?error=Invalid admin ID.');
    exit();
}
