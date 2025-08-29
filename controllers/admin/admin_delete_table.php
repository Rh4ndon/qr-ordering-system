<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../models/functions.php';

// Delete a table (expects JSON input)
if ($_GET['deleteId'] && is_numeric($_GET['deleteId'])) {



    $response = ['success' => false, 'error' => ''];


    $tableId = filter_var(trim($_GET['deleteId']), FILTER_SANITIZE_NUMBER_INT);



    $result = deleteRecord('dinein_tables', "tableId = $tableId");



    if ($result) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to delete table.';
    }


    if ($response['success']) {
        header('Location: ../../admin/table-management.php?msg=' . urlencode('Table deleted successfully.'));
    } else {
        header('Location: ../../admin/table-management.php?error=' . urlencode($response['error']));
    }
    exit();
} else {
    header('Location: ../../admin/table-management.php?error=Invalid table ID.');
    exit();
}
