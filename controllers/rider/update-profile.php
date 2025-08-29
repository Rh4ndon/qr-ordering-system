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
            $required_fields = ['riderId', 'riderFirstName', 'riderLastName', 'riderEmail', 'riderPhone', 'riderAddress'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $riderId = filter_var(trim($_POST['riderId']), FILTER_SANITIZE_NUMBER_INT);
            $riderFirstName = filter_var(trim($_POST['riderFirstName']), FILTER_SANITIZE_STRING);
            $riderLastName = filter_var(trim($_POST['riderLastName']), FILTER_SANITIZE_STRING);
            $riderEmail = filter_var(trim($_POST['riderEmail']), FILTER_SANITIZE_EMAIL);
            $riderPhone = filter_var(trim($_POST['riderPhone']), FILTER_SANITIZE_STRING);
            $riderAddress = filter_var(trim($_POST['riderAddress']), FILTER_SANITIZE_STRING);

            $data = [
                'riderFirstName' => $riderFirstName,
                'riderLastName' => $riderLastName,
                'riderEmail' => $riderEmail,
                'riderPhone' => $riderPhone,
                'riderAddress' => $riderAddress,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Edit the rider into the database
            $result = editRecord('rider', $data, "riderId = " . intval($riderId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit rider details.';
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
