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
            $required_fields = ['itemName', 'itemDescription', 'itemPrice', 'itemCost', 'category', 'isAvailable'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $itemName = filter_var(trim($_POST['itemName']), FILTER_SANITIZE_STRING);
            $itemDescription = filter_var(trim($_POST['itemDescription']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $itemPrice = filter_var(trim($_POST['itemPrice']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $itemCost = filter_var(trim($_POST['itemCost']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $category = filter_var(trim($_POST['category']), FILTER_SANITIZE_STRING);
            $isAvailable = filter_var(trim($_POST['isAvailable']), FILTER_SANITIZE_NUMBER_INT);
            $storeId = $_SESSION['storeId'];

            // Handle file upload
            $image = $_FILES['imageUrl'];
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




            // Existing menu item check
            $existing_item = getAllRecords('menu', "WHERE itemName = '$itemName'");
            if ($existing_item) {
                throw new Exception("Menu item with this name already exists. Please use a different name.");
            }



            $data = [
                'itemName' => $itemName,
                'itemDescription' => $itemDescription,
                'imageUrl' => $image_name,
                'itemPrice' => $itemPrice,
                'itemCost' => $itemCost,
                'category' => $category,
                'isAvailable' => $isAvailable,
                'storeId' => $storeId,
                'createdAt' => date('Y-m-d H:i:s'),
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];

            // Insert the customer into the database
            $result = insertRecord('menu', $data);

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to add menu to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/menu-management.php?msg=' . urlencode('Menu item added successfully.'));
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
