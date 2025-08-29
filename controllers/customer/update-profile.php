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
            $required_fields = ['userId', 'userFirstName', 'userLastName', 'userEmail', 'userPhone', 'userAddress'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $userId = filter_var(trim($_POST['userId']), FILTER_SANITIZE_NUMBER_INT);
            $userFirstName = filter_var(trim($_POST['userFirstName']), FILTER_SANITIZE_STRING);
            $userLastName = filter_var(trim($_POST['userLastName']), FILTER_SANITIZE_STRING);
            $userEmail = filter_var(trim($_POST['userEmail']), FILTER_SANITIZE_EMAIL);
            $userPhone = filter_var(trim($_POST['userPhone']), FILTER_SANITIZE_STRING);
            $userAddress = filter_var(trim($_POST['userAddress']), FILTER_SANITIZE_STRING);

            $data = [
                'userFirstName' => $userFirstName,
                'userLastName' => $userLastName,
                'userEmail' => $userEmail,
                'userPhone' => $userPhone,
                'userAddress' => $userAddress,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Edit the user into the database
            $result = editRecord('user', $data, "userId = " . intval($userId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit user details.';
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
