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
            $required_fields = ['gcashFirstName', 'gcashLastName', 'gcashNumber'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $gcashFirstName = filter_var(trim($_POST['gcashFirstName']), FILTER_SANITIZE_STRING);
            $gcashLastName = filter_var(trim($_POST['gcashLastName']), FILTER_SANITIZE_STRING);
            $gcashNumber = filter_var(trim($_POST['gcashNumber']), FILTER_SANITIZE_STRING);
            $storeId = $_SESSION['storeId'];

            // Existing gcash name check
            $existing_item = getAllRecords('gcash', "WHERE gcashFirstName = '$gcashFirstName' AND gcashLastName = '$gcashLastName' AND gcashNumber = '$gcashNumber'");
            if ($existing_item) {
                throw new Exception("Gcash with this name already exists. Please use a different name.");
            }

            // Handle file upload
            $image = $_FILES['gcashQR'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

            if (!in_array($image['type'], $allowed_types)) {
                throw new Exception("Invalid image type. Only JPG, PNG, and GIF are allowed.");
            }

            $upload_dir = '../../gcash_qr/';

            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    throw new Exception("Failed to create upload directory.");
                }
            }

            // Generate unique filename
            $image_name = time() . '_' . $gcashNumber . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $image['name']);
            $upload_file = $upload_dir . $image_name;

            if (!move_uploaded_file($image['tmp_name'], $upload_file)) {
                throw new Exception("Failed to upload image. Check directory permissions.");
            }



            $data = [
                'gcashFirstName' => $gcashFirstName,
                'gcashLastName' => $gcashLastName,
                'gcashNumber' => $gcashNumber,
                'gcashQrFile' => $image_name,
                'storeId' => $storeId,
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Insert the customer into the database
            $result = insertRecord('gcash', $data);

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to add gcash to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/table-management.php?msg=' . urlencode('Gcash added successfully.'));
        } else {
            header('Location: ../../admin/table-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/table-management.php?error=Method not allowed');
    exit();
