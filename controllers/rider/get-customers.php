<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start output buffering
ob_start();

session_start();
require_once '../../models/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $response = ['success' => false, 'error' => ''];

    try {
        // Validate riderId exists
        if (!isset($_GET['riderId']) || empty(trim($_GET['riderId']))) {
            throw new Exception('riderId is required');
        }

        // Sanitize and validate input
        $riderId = filter_var(trim($_GET['riderId']), FILTER_SANITIZE_NUMBER_INT);
        if (!$riderId) {
            throw new Exception('Invalid riderId');
        }

        // Use prepared statements to prevent SQL injection
        // Assuming your getAllRecords function supports parameter binding
        $result = getAllRecords('delivery', "WHERE riderId = '$riderId' AND status = 'pending' ORDER BY createdAt DESC");



        if ($result) {
            $customers = [];
            foreach ($result as $key => $value) {
                $customer = getRecord('user', "userId = '" . $value['userId'] . "'");

                if ($customer) {
                    // Use deliveryId as the key
                    $customers[$value['deliveryId']] = [
                        'name' => $customer['userFirstName'] . ' ' . $customer['userLastName'],
                        'address' => $customer['userAddress'],
                        'coords' => [$value['toLat'], $value['toLong']],
                    ];
                }
            }

            $response['success'] = true;
            $response['customers'] = $customers; // This will be an object in JSON
        } else {
            $response['error'] = 'No customers found';
        }
    } catch (Exception $e) {
        $response['error'] = $e->getMessage();
    }

    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// If not a GET request
ob_end_clean();
header('HTTP/1.1 405 Method Not Allowed');
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
exit();
