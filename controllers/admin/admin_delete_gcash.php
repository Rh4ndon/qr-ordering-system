<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../models/functions.php';

// Delete a gcash (expects JSON input)
if ($_GET['deleteId'] && is_numeric($_GET['deleteId'])) {



    $response = ['success' => false, 'error' => ''];


    $gcashId = filter_var(trim($_GET['deleteId']), FILTER_SANITIZE_NUMBER_INT);

    // Get old image path before updating
    $old_gcash = getRecord('gcash', 'gcashId = ' . intval($gcashId));

    $upload_dir = '../../gcash_qr/';
    if ($old_gcash && !empty($old_gcash['gcashQrFile'])) {
        $old_image_path = $upload_dir . $old_gcash['gcashQrFile'];
        // Delete old image if it exists
        if (file_exists($old_image_path) && is_file($old_image_path)) {
            if (!unlink($old_image_path)) {
                error_log("Warning: Failed to delete old image: " . $old_image_path);
            }
        }
    }

    $result = deleteRecord('gcash', "gcashId = $gcashId");



    if ($result) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to delete gcash.';
    }


    if ($response['success']) {
        header('Location: ../../admin/table-management.php?msg=' . urlencode('Gcash deleted successfully.'));
    } else {
        header('Location: ../../admin/table-management.php?error=' . urlencode($response['error']));
    }
    exit();
} else {
    header('Location: ../../admin/table-management.php?error=Invalid gcash ID.');
    exit();
}
