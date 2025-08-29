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
            $required_fields = ['userId', 'currentPassword', 'newPassword', 'confirmPassword'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $userId = filter_var(trim($_POST['userId']), FILTER_SANITIZE_NUMBER_INT);
            $currentPassword = filter_var(trim($_POST['currentPassword']), FILTER_SANITIZE_STRING);
            $newPassword = filter_var(trim($_POST['newPassword']), FILTER_SANITIZE_STRING);
            $confirmPassword = filter_var(trim($_POST['confirmPassword']), FILTER_SANITIZE_STRING);

            if ($newPassword !== $confirmPassword) {
                throw new Exception("New password and confirm password do not match.");
            }


            $user = getRecord('user', "userId = " . intval($userId));
            if (!password_verify($currentPassword, $user['userPassword'])) {
                throw new Exception("Current password is incorrect.");
            }

            $data = [

                'userPassword' => password_hash($newPassword, PASSWORD_BCRYPT),
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];



            // Edit the user into the database
            $result = editRecord('user', $data, "userId = " . intval($userId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit user password.';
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
