<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../models/functions.php';

// Delete a menu (expects JSON input)
if ($_GET['deleteId'] && is_numeric($_GET['deleteId'])) {



    $response = ['success' => false, 'error' => ''];


    $itemId = filter_var(trim($_GET['deleteId']), FILTER_SANITIZE_NUMBER_INT);

    // Get old image path before updating
    $old_menu = getRecord('menu', 'itemId = ' . intval($itemId));

    $upload_dir = '../../uploads/';
    if ($old_menu && !empty($old_menu['imageUrl'])) {
        $old_image_path = $upload_dir . $old_menu['imageUrl'];
        // Delete old image if it exists
        if (file_exists($old_image_path) && is_file($old_image_path)) {
            if (!unlink($old_image_path)) {
                error_log("Warning: Failed to delete old image: " . $old_image_path);
            }
        }
    }

    $result = deleteRecord('menu', "itemId = $itemId");



    if ($result) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to delete menu.';
    }


    if ($response['success']) {
        header('Location: ../../admin/menu-management.php?msg=' . urlencode('Menu item deleted successfully.'));
    } else {
        header('Location: ../../admin/menu-management.php?error=' . urlencode($response['error']));
    }
    exit();
} else {
    header('Location: ../../admin/menu-management.php?error=Invalid menu ID.');
    exit();
}
