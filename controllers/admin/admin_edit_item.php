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
            $required_fields = ['editItemId', 'editItemName', 'editDescription', 'editSalePrice', 'editCostPrice', 'editCategory'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $itemId = filter_var(trim($_POST['editItemId']), FILTER_SANITIZE_NUMBER_INT);
            $itemName = filter_var(trim($_POST['editItemName']), FILTER_SANITIZE_STRING);
            $itemDescription = filter_var(trim($_POST['editDescription']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $itemPrice = filter_var(trim($_POST['editSalePrice']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $itemCost = filter_var(trim($_POST['editCostPrice']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $category = filter_var(trim($_POST['editCategory']), FILTER_SANITIZE_STRING);
            $isAvailable = filter_var(trim($_POST['editAvailableSwitch']), FILTER_SANITIZE_NUMBER_INT);


            $data = [
                'itemName' => $itemName,
                'itemDescription' => $itemDescription,
                'itemPrice' => $itemPrice,
                'itemCost' => $itemCost,
                'category' => $category,
                'isAvailable' => $isAvailable,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];


            // Handle file upload (optional for updates)
            if (isset($_FILES['editItemImage']) && $_FILES['editItemImage']['error'] === UPLOAD_ERR_OK) {
                $image = $_FILES['editItemImage'];
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

                if (!in_array($image['type'], $allowed_types)) {
                    throw new Exception("Invalid image type. Only JPG, PNG, and GIF are allowed.");
                }

                $upload_dir = '../../uploads/';

                // Create directory if it doesn't exist
                if (!file_exists($upload_dir)) {
                    if (!mkdir($upload_dir, 0755, true)) {
                        throw new Exception("Failed to create upload directory.");
                    }
                }

                // Generate unique filename
                $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $image['name']);
                $upload_file = $upload_dir . $image_name;

                if (!move_uploaded_file($image['tmp_name'], $upload_file)) {
                    throw new Exception("Failed to upload image. Check directory permissions.");
                }

                // Get old image path before updating
                $old_menu = getRecord('menu', 'itemId = ' . intval($itemId));
                if ($old_menu && !empty($old_menu['imageUrl'])) {
                    $old_image_path = $upload_dir . $old_menu['imageUrl'];
                    // Delete old image if it exists
                    if (file_exists($old_image_path) && is_file($old_image_path)) {
                        if (!unlink($old_image_path)) {
                            error_log("Warning: Failed to delete old image: " . $old_image_path);
                        }
                    }
                }

                $data['imageUrl'] = $image_name;
            }



            // Edit the menu into the database
            $result = editRecord('menu', $data, "itemId = " . intval($itemId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit menu to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/menu-management.php?msg=' . urlencode('Menu item updated successfully.'));
        } else {
            header('Location: ../../admin/menu-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/menu-management.php?error=Method not allowed');
    exit();
