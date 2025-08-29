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
            $required_fields = ['userId', 'tableId', 'orderId'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $userId = filter_var(trim($_POST['userId']), FILTER_SANITIZE_NUMBER_INT);
            $tableId = filter_var(trim($_POST['tableId']), FILTER_SANITIZE_NUMBER_INT);
            $orderId = filter_var(trim($_POST['orderId']), FILTER_SANITIZE_NUMBER_INT);


            $get_table = getRecord('dinein_tables', "tableId = '" . $tableId . "'");
            $get_order = getRecord('orders', "orderId = '" . $orderId . "'");


            $data = [
                'isOccupied' => 0,
                'updatedAt' => date('Y-m-d H:i:s')
            ];

            if ($get_order) {
                $data_order = [
                    'orderStatus' => 'completed',
                    'updatedAt' => date('Y-m-d H:i:s')
                ];
                $result_order = editRecord('orders', $data_order, "orderId = '" . $orderId . "'");
            }


            if ($get_table) {
                $result = editRecord('dinein_tables', $data, "tableId = '" . $tableId . "'");
            }




            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to update dine-in table to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();

        // Set proper header and return JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
