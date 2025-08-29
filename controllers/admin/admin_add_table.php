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
            $required_fields = ['tableName'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $tableName = filter_var(trim($_POST['tableName']), FILTER_SANITIZE_STRING);
            $storeId = $_SESSION['storeId'];




            // Existing dinein_tables name check
            $existing_item = getAllRecords('dinein_tables', "WHERE tableName = '$tableName'");
            if ($existing_item) {
                throw new Exception("Table with this name already exists. Please use a different name.");
            }



            $data = [
                'tableName' => $tableName,
                'qrCodeIdentifier' => 'gracenskainan' . uniqid() . $tableName,
                'storeId' => $storeId,
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Insert the customer into the database
            $result = insertRecord('dinein_tables', $data);

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to add table to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/table-management.php?msg=' . urlencode('Table added successfully.'));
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
