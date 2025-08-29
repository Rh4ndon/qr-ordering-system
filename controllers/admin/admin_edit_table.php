    <?php
    // Enable error reporting for debugging
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Start output buffering to prevent any accidental output
    ob_start();

    session_start();

    require_once '../../models/functions.php';

    // Insert a new customer
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Initialize response array
        $response = ['success' => false, 'error' => ''];

        try {

            // Validate required fields 
            $required_fields = ['editTableId', 'editTableName'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $tableId = filter_var(trim($_POST['editTableId']), FILTER_SANITIZE_NUMBER_INT);
            $tableName = filter_var(trim($_POST['editTableName']), FILTER_SANITIZE_STRING);



            $data = [
                'tableName' => $tableName,
                'qrCodeIdentifier' => 'gracenskainan' . uniqid() . $tableName,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];






            // Edit the table into the database
            $result = editRecord('dinein_tables', $data, "tableId = " . intval($tableId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit table to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/table-management.php?msg=' . urlencode('Table updated successfully.'));
        } else {
            header('Location: ../../admin/table-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/table-management.php?error=Method not allowed');
    exit();
