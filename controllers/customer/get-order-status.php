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
            $required_fields = ['orderId'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $orderId = filter_var(trim($_POST['orderId']), FILTER_SANITIZE_NUMBER_INT);

            $get_order = getRecord('orders', "orderId = '" . $orderId . "'");

            if (!$get_order) {
                throw new Exception("Order not found.");
            }


            $get_table = getRecord('dinein_tables', "tableId = '" . $get_order['tableId'] . "'");

            if (!$get_table) {
                throw new Exception("Table not found.");
            }

            $result = true;


            if ($result) {
                $response['success'] = true;
                $response['tableName'] = $get_table['tableName'];
                $response['orderId'] = $get_order['orderId'];
                $response['orderType'] = $get_order['orderType'];
                $response['status'] = $get_order['orderStatus'];
                $response['storeId'] = $get_table['storeId'];
            } else {
                $response['error'] = 'Failed to get order.';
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
