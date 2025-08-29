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
            $required_fields = ['userId', 'qrData'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $userId = filter_var(trim($_POST['userId']), FILTER_SANITIZE_NUMBER_INT);
            $qrData = filter_var(trim($_POST['qrData']), FILTER_SANITIZE_STRING);
            //$qrData = filter_var(trim('gracenskainan68ae668f47ae1Table5'), FILTER_SANITIZE_STRING);


            $get_table = getRecord('dinein_tables', "qrCodeIdentifier = '" . $qrData . "'");

            if (!$get_table) {
                throw new Exception("Invalid QR code identifier.");
            }

            // check if isOccupied
            if ($get_table['isOccupied'] == 1) {
                throw new Exception("Table is already occupied. Please choose another table.");
            }

            $data = [
                'isOccupied' => 1,
                'updatedAt' => date('Y-m-d H:i:s')
            ];

            if ($get_table) {
                $result = editRecord('dinein_tables', $data, "qrCodeIdentifier = '" . $qrData . "'");
            }

            if ($result) {
                $response['success'] = true;
                $response['tableId'] = $get_table['tableId'];
                $response['storeId'] = $get_table['storeId'];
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
