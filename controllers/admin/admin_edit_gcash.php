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
            $required_fields = ['editGcashId', 'editGcashFirstName', 'editGcashLastName', 'editGcashNumber'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $gcashId = filter_var(trim($_POST['editGcashId']), FILTER_SANITIZE_NUMBER_INT);
            $gcashFirstName = filter_var(trim($_POST['editGcashFirstName']), FILTER_SANITIZE_STRING);
            $gcashLastName = filter_var(trim($_POST['editGcashLastName']), FILTER_SANITIZE_STRING);
            $gcashNumber = filter_var(trim($_POST['editGcashNumber']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);


            $data = [
                'gcashFirstName' => $gcashFirstName,
                'gcashLastName' => $gcashLastName,
                'gcashNumber' => $gcashNumber,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];


            // Handle file upload (optional for updates)
            if (isset($_FILES['editGcashQR']) && $_FILES['editGcashQR']['error'] === UPLOAD_ERR_OK) {
                $image = $_FILES['editGcashQR'];
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];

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

                // Get old image path before updating
                $old_gcash = getRecord('gcash', 'gcashId = ' . intval($gcashId));
                if ($old_gcash && !empty($old_gcash['gcashQrFile'])) {
                    $old_image_path = $upload_dir . $old_gcash['gcashQrFile'];
                    // Delete old image if it exists
                    if (file_exists($old_image_path) && is_file($old_image_path)) {
                        if (!unlink($old_image_path)) {
                            error_log("Warning: Failed to delete old image: " . $old_image_path);
                        }
                    }
                }

                $data['gcashQrFile'] = $image_name;
            }



            // Edit the gcash into the database
            $result = editRecord('gcash', $data, "gcashId = " . intval($gcashId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit gcash to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/table-management.php?msg=' . urlencode('Gcash updated successfully.'));
        } else {
            header('Location: ../../admin/table-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/menu-management.php?error=Method not allowed');
    exit();
