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


            $get_user = getRecord('user', "userId = '" . $get_order['userId'] . "'");

            if (!$get_user) {
                throw new Exception("Table not found.");
            }

            if ($get_order['orderStatus'] == 'ready') {
                $get_delivery = getRecord('delivery', "orderId = '" . $get_order['orderId'] . "'");
                $get_rider = getRecord('rider', "riderId = '" . $get_delivery['riderId'] . "'");

                $response['riderLat'] = $get_rider['riderCurrentLat'];
                $response['riderLng'] = $get_rider['riderCurrentLong'];
                $response['riderFirstName'] = $get_rider['riderFirstName'];
                $response['riderLastName'] = $get_rider['riderLastName'];
                $response['riderPhone'] = $get_rider['riderPhone'];
            }


            $result = true;


            if ($result) {
                $response['success'] = true;
                $response['userLat'] = $get_user['userLat'];
                $response['userLng'] = $get_user['userLong'];
                $response['orderId'] = $get_order['orderId'];
                $response['orderType'] = $get_order['orderType'];
                $response['status'] = $get_order['orderStatus'];
                $response['storeId'] = $get_order['storeId'];
                $response['totalAmount'] = $get_order['totalAmount'];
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
