<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start output buffering to prevent any accidental output
ob_start();

session_start();

require_once '../../models/functions.php';

// Insert a new order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Set proper header and return JSON response
    header('Content-Type: application/json');

    // Initialize response array
    $response = ['success' => false, 'message' => ''];

    try {
        // 1. Get the raw JSON data from the request body
        $jsonData = file_get_contents('php://input');

        // 2. Decode the JSON string into a PHP associative array
        $data = json_decode($jsonData, true);

        // Check if JSON decoding was successful
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data received.");
        }

        // 3. Validate required fields from the JSON data
        $required_fields = ['userId', 'storeId', 'orderType', 'totalAmount', 'items'];
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new Exception("Missing required field: " . $field);
            }
        }

        // 4. Sanitize and validate input data
        $userId = filter_var($data['userId'], FILTER_SANITIZE_NUMBER_INT);
        $storeId = filter_var($data['storeId'], FILTER_SANITIZE_NUMBER_INT);
        $orderType = filter_var($data['orderType'], FILTER_SANITIZE_STRING);
        $totalAmount = filter_var($data['totalAmount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $tableId = isset($data['tableId']) ? filter_var($data['tableId'], FILTER_SANITIZE_NUMBER_INT) : null;
        $specialInstructions = isset($data['specialInstructions']) ? filter_var($data['specialInstructions'], FILTER_SANITIZE_STRING) : '';

        // Validate items array
        if (!is_array($data['items']) || empty($data['items'])) {
            throw new Exception("Order items are required.");
        }

        // 5. Prepare order data for database insertion
        $orderData = [
            'userId' => $userId,
            'storeId' => $storeId,
            'orderType' => $orderType,
            'totalAmount' => $totalAmount,
            'tableId' => $tableId,
            'specialInstructions' => $specialInstructions,
            'orderStatus' => 'pending', // Default status
            'createdAt' => date('Y-m-d H:i:s'),
            'updatedAt' => date('Y-m-d H:i:s')
        ];

        startTransaction();

        // 6. Insert the order into database
        $order = insertRecord('orders', $orderData);

        if (!$order) {
            throw new Exception("Failed to create order in database.");
        }

        $get_orders = getRecord('orders', "userId = '" . $_SESSION['userId'] . "' ORDER BY createdAt DESC LIMIT 1");

        $orderId = $get_orders['orderId'];


        // 7. Insert order items
        foreach ($data['items'] as $item) {
            $itemId = filter_var($item['itemId'], FILTER_SANITIZE_NUMBER_INT);
            $quantity = filter_var($item['quantity'], FILTER_SANITIZE_NUMBER_INT);
            $itemPrice = filter_var($item['itemPrice'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            $orderItemData = [
                'orderId' => $orderId,
                'itemId' => $itemId,
                'quantity' => $quantity,
                'priceAtTimeOfOrder' => $itemPrice,
                'storeId' => $storeId,
                'createdAt' => date('Y-m-d H:i:s')
            ];

            $itemResult = insertRecord('order_items', $orderItemData);

            if (!$itemResult) {
                throw new Exception("Failed to add order items to database.");
            }
        }

        // 8. If it's a dine-in order, update table status
        if ($orderType === 'dine-in' && $tableId) {
            $tableData = [
                'isOccupied' => 1,
                'updatedAt' => date('Y-m-d H:i:s')
            ];

            // Assuming you have an updateRecord function
            $tableUpdate = updateRecord('dinein_tables', $tableData, ['tableId' => $tableId]);

            if (!$tableUpdate) {
                // This might not be critical, so just log it instead of throwing error
                error_log("Failed to update table status for table ID: " . $tableId);
            }
        }
        commitTransaction();
        $response['success'] = true;
        $response['message'] = 'Order placed successfully!';
        $response['orderId'] = $orderId;
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }

    // Clear any previous output
    ob_end_clean();

    echo json_encode($response);
    exit();
}

// If not a POST request
ob_end_clean();
header('HTTP/1.1 405 Method Not Allowed');
echo json_encode(['success' => false, 'message' => 'Method not allowed']);
exit();
