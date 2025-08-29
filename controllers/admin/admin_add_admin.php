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
            $required_fields = ['adminFirstName', 'adminLastName', 'adminEmail', 'adminPhone', 'adminPassword'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $adminFirstName = filter_var(trim($_POST['adminFirstName']), FILTER_SANITIZE_STRING);
            $adminLastName = filter_var(trim($_POST['adminLastName']), FILTER_SANITIZE_STRING);
            $adminEmail = filter_var(trim($_POST['adminEmail']), FILTER_SANITIZE_EMAIL);
            $adminPhone = filter_var(trim($_POST['adminPhone']), FILTER_SANITIZE_STRING);
            $adminPassword = filter_var(trim($_POST['adminPassword']), FILTER_SANITIZE_STRING);
            $storeId = $_SESSION['storeId'];




            // Existing admin item check
            $existing_item = getAllRecords('admin', "WHERE adminFirstName = '$adminFirstName' AND adminLastName = '$adminLastName'");
            if ($existing_item) {
                throw new Exception("Admin with this name already exists. Please use a different name.");
            }
            // Existing email check
            $existing_email = getAllRecords('admin', "WHERE adminEmail = '$adminEmail'");
            if ($existing_email) {
                throw new Exception("Admin with this email already exists. Please use a different email.");
            }



            $data = [
                'adminFirstName' => $adminFirstName,
                'adminLastName' => $adminLastName,
                'adminEmail' => $adminEmail,
                'adminPhone' => $adminPhone,
                'adminPassword' => password_hash($adminPassword, PASSWORD_BCRYPT),
                'storeId' => $storeId,
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Insert the customer into the database
            $result = insertRecord('admin', $data);

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to add admin to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/admin-management.php?msg=' . urlencode('Admin account created successfully.'));
        } else {
            header('Location: ../../admin/admin-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/admin-management.php?error=Method not allowed');
    exit();
