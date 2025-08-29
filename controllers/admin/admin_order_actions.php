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
    if (isset($_GET['orderId']) && isset($_GET['action'])) {
        // Initialize response array
        $response = ['success' => false, 'error' => ''];

        try {

            // Sanitize input
            $orderId = filter_var(trim($_GET['orderId']), FILTER_SANITIZE_NUMBER_INT);
            $action = filter_var(trim($_GET['action']), FILTER_SANITIZE_STRING);
            //Error! You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ''9' at line 
            $order = getRecord('orders', "orderId =" . intval($orderId));
            if (!$order) {
                throw new Exception("Order not found.");
            }

            if ($action == 'cancel') {
                $get_table = getRecord('dinein_tables', "tableId = '" . $order['tableId'] . "'");
                if ($get_table) {
                    $data = [
                        'isOccupied' => 0,
                        'updatedAt' => date('Y-m-d H:i:s')
                    ];
                    $result = editRecord('dinein_tables', $data, "tableId = '" . $order['tableId'] . "'");
                }
                if ($order['orderType'] == 'delivery') {
                    $data = [
                        'status' => 'cancelled',
                        'doneAt' => date('Y-m-d H:i:s')
                    ];
                    $result = editRecord('delivery', $data, "orderId = '" . $order['orderId'] . "'");
                }
                $data = [
                    'orderStatus' => 'cancelled',
                    'updatedAt' => date('Y-m-d H:i:s')
                ];
            } else if ($action == 'confirm') {
                $data = [
                    'orderStatus' => 'ready',
                    'updatedAt' => date('Y-m-d H:i:s')
                ];
            } else if ($action == 'paid') {
                $get_table = getRecord('dinein_tables', "tableId = '" . $order['tableId'] . "'");
                if ($get_table) {
                    $data = [
                        'isOccupied' => 0,
                        'updatedAt' => date('Y-m-d H:i:s')
                    ];
                    $result = editRecord('dinein_tables', $data, "tableId = '" . $order['tableId'] . "'");
                }
                insertRecord('payments', [
                    'storeId' => $order['storeId'],
                    'userId' => $order['userId'],
                    'orderId' => $order['orderId'],
                    'amount' => $order['totalAmount'],
                    'paymentMethod' => 'cash',
                    'paymentStatus' => 'completed',
                    'transactionId' => 'cash' . $order['orderId'],
                    'createdAt' => date('Y-m-d H:i:s')
                ]);
                $data = [
                    'orderStatus' => 'completed',
                    'updatedAt' => date('Y-m-d H:i:s')
                ];
            } else {
                throw new Exception("Invalid action.");
            }



            // Edit the order into the database
            $result = editRecord('orders', $data, "orderId =" . intval($orderId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit order to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/order-management.php?msg=' . urlencode('Order updated successfully.'));
        } else {
            header('Location: ../../admin/order-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/order-management.php?error=Method not allowed');
    exit();
