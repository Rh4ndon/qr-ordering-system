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
            $required_fields = ['editRiderId', 'riderFirstName', 'riderLastName', 'riderEmail', 'riderPhone', 'riderVehicle', 'riderAddress'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("Please fill in all required fields.");
                }
            }

            // Sanitize input
            $riderId = filter_var(trim($_POST['editRiderId']), FILTER_SANITIZE_NUMBER_INT);
            $riderFirstName = filter_var(trim($_POST['riderFirstName']), FILTER_SANITIZE_STRING);
            $riderLastName = filter_var(trim($_POST['riderLastName']), FILTER_SANITIZE_STRING);
            $riderEmail = filter_var(trim($_POST['riderEmail']), FILTER_SANITIZE_EMAIL);
            $riderPhone = filter_var(trim($_POST['riderPhone']), FILTER_SANITIZE_STRING);
            $riderAddress = filter_var(trim($_POST['riderAddress']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $riderVehicle = filter_var(trim($_POST['riderVehicle']), FILTER_SANITIZE_STRING);
            $riderStatus = filter_var(trim($_POST['riderStatus']), FILTER_SANITIZE_NUMBER_INT);


            $data = [
                'riderId' => $riderId,
                'riderFirstName' => $riderFirstName,
                'riderLastName' => $riderLastName,
                'riderEmail' => $riderEmail,
                'riderPhone' => $riderPhone,
                'riderAddress' => $riderAddress,
                'riderStatus' => $riderStatus,
                'vehicleType' => $riderVehicle,
                'updatedAt  ' => date('Y-m-d H:i:s')
            ];



            // Edit the rider into the database
            $result = editRecord('rider', $data, "riderId = " . intval($riderId));

            if ($result) {
                $response['success'] = true;
            } else {
                $response['error'] = 'Failed to edit rider to database.';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        // Clear any previous output
        ob_end_clean();


        if ($response['success']) {
            header('Location: ../../admin/rider-management.php?msg=' . urlencode('Rider details updated successfully.'));
        } else {
            header('Location: ../../admin/rider-management.php?error=' . urlencode($response['error']));
        }
        exit();
    }

    // If not a POST request
    ob_end_clean();
    header('HTTP/1.1 405 Method Not Allowed');
    header('Location: ../../admin/rider-management.php?error=Method not allowed');
    exit();
