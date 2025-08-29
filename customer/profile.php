<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracen's Kainan - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        /* Add custom CSS to ensure proper spacing */
        body {
            padding-bottom: 60px;
            /* Space for bottom nav */
        }

        #bottom-nav {
            z-index: 1030;
            /* Ensure it stays above other content */
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .profile-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .profile-item {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s;
        }

        .profile-item:last-child {
            border-bottom: none;
        }

        .profile-item:hover {
            background-color: #f8f9fa;
        }

        .profile-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .profile-value {
            font-size: 1rem;
            color: #212529;
            font-weight: 500;
        }

        .btn-edit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .btn-edit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }

        .form-floating>label {
            color: #6c757d;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }

        @media (max-width: 576px) {
            .profile-avatar {
                width: 70px;
                height: 70px;
                font-size: 1.75rem;
            }

            .btn-edit {
                width: 100%;
                margin-top: 1rem;
            }
        }
    </style>

    <style>
        .order-card {
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .order-header {
            background-color: #f8f9fa;
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
        }

        .order-body {
            padding: 15px;
            background-color: white;
        }

        .order-items {
            margin-top: 10px;
        }

        .item-row {
            border-bottom: 1px dashed #e9ecef;
            padding: 8px 0;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .status-badge {
            margin-top: 5px;
            padding: 3px 5px;
            border-radius: 20px;
            font-size: 0.5rem;
            font-weight: 600;
        }

        .order-type-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .delivery-info {
            background-color: #f0f8ff;
            border-radius: 8px;
            padding: 12px;
            margin-top: 15px;
        }

        .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, .125);
        }

        /* Mobile optimizations */
        @media (max-width: 576px) {
            .modal-dialog {
                margin: 10px;
            }

            .order-header {
                padding: 10px;
            }

            .order-body {
                padding: 12px;
            }

            .order-details-row {
                flex-direction: column;
            }

            .order-type-icon {
                width: 25px;
                height: 25px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body class="bg-light">

    <!-- Header -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0 text-primary">Gracen's Kainan</h1>
                <div id="cart-badge" class="badge bg-primary rounded-pill d-none">0</div>
            </div>
        </div>
    </header>



    <!-- Main Content Area -->
    <main class="container py-3" id="main-content">
        <!-- Profile Header -->
        <div class="text-center mb-4">
            <div class="profile-avatar">
                <span id="avatar-initials">JD</span>
            </div>
            <h2 class="h4 mb-1" id="profile-name">John Doe</h2>
            <p class="text-muted" id="profile-email">john.doe@example.com</p>
            <button class="btn btn-primary btn-edit" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="bi bi-pencil-square me-2"></i>Edit Profile
            </button>
        </div>

        <!-- Profile Information -->
        <div class="card profile-card">
            <div class="profile-item">
                <div class="profile-label">First Name</div>
                <div class="profile-value" id="display-firstname">John</div>
            </div>
            <div class="profile-item">
                <div class="profile-label">Last Name</div>
                <div class="profile-value" id="display-lastname">Doe</div>
            </div>
            <div class="profile-item">
                <div class="profile-label">Email Address</div>
                <div class="profile-value" id="display-email">john.doe@example.com</div>
            </div>
            <div class="profile-item">
                <div class="profile-label">Phone Number</div>
                <div class="profile-value" id="display-phone">+63 912 345 6789</div>
            </div>
            <div class="profile-item">
                <div class="profile-label">Address</div>
                <div class="profile-value" id="display-address">123 Main Street, Tuguegarao City, Cagayan Valley</div>
            </div>
        </div>

        <!-- Account Actions -->
        <div class="mt-4">
            <div class="card profile-card">
                <div class="profile-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="profile-label">Change Password</div>
                            <div class="profile-value">Update your account password</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                </div>
                <div class="profile-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="profile-label">Order History</div>
                            <div class="profile-value">View your past orders</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </div>
                </div>
                <div class="profile-item">
                    <div class="d-flex justify-content-between align-items-center text-danger">
                        <div>
                            <div class="profile-label">Logout</div>
                            <div class="profile-value">Sign out of your account</div>
                        </div>
                        <i class="bi bi-box-arrow-right text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </main>



    <!-- Past Orders Modal -->
    <div class="modal fade" id="pastOrdersModal" tabindex="-1" aria-labelledby="pastOrdersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pastOrdersModalLabel">
                        <i class="bi bi-bag-check me-2"></i>Past Orders
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="m-0">Your recent orders</h6>
                        <?php
                        ini_set('display_errors', 1);
                        ini_set('display_startup_errors', 1);
                        error_reporting(E_ALL);

                        $get_orders = getAllRecords('orders', "WHERE userId = '" . $_SESSION['userId'] . "' ORDER BY createdAt DESC");
                        $count_orders = count($get_orders);
                        ?>
                        <span class="badge bg-secondary"><?= $count_orders ?> recent orders</span>
                    </div>

                    <!-- Orders Accordion -->
                    <div class="accordion" id="ordersAccordion">

                        <?php


                        foreach ($get_orders as $order) {
                            $order_id = $order['orderId'];
                            if ($order['orderType'] == 'delivery') {
                                $order_type = 'Delivery';
                            } else if ($order['orderType'] == 'dine_in') {
                                $order_type = 'Dine-in';
                            } else {
                                $order_type = 'Take-out';
                            }


                            if ($order['orderStatus'] == 'pending') {
                                $order_status = '<span class="status-badge bg-warning">Pending</span>';
                            } else if ($order['orderStatus'] == 'confirmed') {
                                $order_status = '<span class="status-badge bg-primary">Confirmed</span>';
                            } else if ($order['orderStatus'] == 'preparing') {
                                $order_status = '<span class="status-badge bg-info">Preparing</span>';
                            } else if ($order['orderStatus'] == 'ready') {
                                $order_status = '<span class="status-badge bg-success">Ready</span>';
                            } else if ($order['orderStatus'] == 'completed') {
                                $order_status = '<span class="status-badge bg-success">Completed</span>';
                            } else if ($order['orderStatus'] == 'cancelled') {
                                $order_status = '<span class="status-badge bg-danger">Cancelled</span>';
                            }

                            $order_date = date('F j, Y \a\t g:i A', strtotime($order['createdAt']));

                            $total_amount = $order['totalAmount'];



                            $get_items = getAllRecords('order_items', "WHERE orderId = '" . $order_id . "'");
                            $get_table = getRecord('dinein_tables', "tableId = '" . $order['tableId'] . "'");

                        ?>
                            <!-- Order 1: Dine-in -->
                            <div class="order-card">
                                <div class="order-header accordion-header" id="heading<?php echo $order_id ?>">
                                    <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $order_id ?>" aria-expanded="true" aria-controls="collapse<?php echo $order_id ?>">
                                        <div class="d-flex align-items-center">
                                            <div class="order-type-icon bg-<?php
                                                                            if ($order['orderType'] == 'delivery' && $order['orderStatus'] != 'cancelled') {
                                                                                echo 'warning';
                                                                            } else if ($order['orderType'] == 'dine_in') {
                                                                                echo 'primary';
                                                                            } else if ($order['orderType'] == 'take_out') {
                                                                                echo 'info';
                                                                            } else if ($order['orderType'] == 'delivery' && $order['orderStatus'] == 'cancelled') {
                                                                                echo 'secondary';
                                                                            }  ?>">
                                                <?php
                                                if ($order['orderType'] == 'delivery') {
                                                    echo ' <i class="bi bi-bicycle text-white"></i>';
                                                } else if ($order['orderType'] == 'dine_in') {
                                                    echo '<i class="bi bi-egg-fried text-white"></i>';
                                                } else {
                                                    echo '<i class="bi bi-bag text-white"></i>';
                                                } ?>

                                            </div>
                                            <div>
                                                <h6 class="mb-0">Order #<?= $order_id ?></h6>
                                                <small class="text-muted"><?= $order_date ?></small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <h6 class="mb-0">₱<?php echo $total_amount ?></h6>
                                            <?php echo $order_status ?>
                                        </div>
                                    </div>
                                </div>

                                <div id="collapse<?php echo $order_id ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $order_id ?>" data-bs-parent="#ordersAccordion">
                                    <div class="order-body">
                                        <div class="row order-details-row mb-2">
                                            <div class="col-md-6">
                                                <small class="text-muted">Type: <?= $order_type ?></small>
                                            </div>
                                            <div class="col-md-6 text-md-end">
                                                <small class="text-muted"><?= $get_table['tableName'] ?></small>
                                            </div>
                                        </div>


                                        <div class="order-items">
                                            <?php foreach ($get_items as $item) {
                                                $item_id = $item['itemId'];
                                                $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                $item_name = $get_item['itemName'];
                                                $item_price = $get_item['itemPrice'];
                                                $quantity = $item['quantity'];
                                            ?>

                                                <div class="item-row d-flex justify-content-between">
                                                    <div>
                                                        <?php echo $item_name ?>
                                                        <?php echo $quantity ?>
                                                        <?php if ($quantity > 1) {
                                                            echo 'pcs';
                                                        } else {
                                                            echo 'pc';
                                                        } ?></div>
                                                    <div>₱<?php echo $item_price ?></div>
                                                </div>
                                            <?php } ?>
                                        </div>




                                        <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                                            <strong>Total</strong>
                                            <strong>₱<?php echo $total_amount ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>



                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">
                        <i class="bi bi-person-gear me-2"></i>Edit Profile
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="edit-firstname" placeholder="First Name" required>
                                    <label for="edit-firstname">First Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="edit-lastname" placeholder="Last Name" required>
                                    <label for="edit-lastname">Last Name</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mt-3">
                            <input type="email" class="form-control" id="edit-email" placeholder="Email" required>
                            <label for="edit-email">Email Address</label>
                        </div>

                        <div class="form-floating mt-3">
                            <input type="tel" class="form-control" id="edit-phone" placeholder="Phone">
                            <label for="edit-phone">Phone Number</label>
                        </div>

                        <div class="form-floating mt-3">
                            <textarea class="form-control" id="edit-address" placeholder="Address" style="height: 100px;"></textarea>
                            <label for="edit-address">Address</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveProfileBtn">
                        <i class="bi bi-check-circle me-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">
                        <i class="bi bi-shield-lock me-2"></i>Change Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm" novalidate>
                        <div class="form-floating mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="current-password" placeholder="Current Password" required>
                                <button type="button" class="input-group-text" onclick="togglePassword('current-password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">
                                Please enter your current password.
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="new-password" placeholder="New Password" required minlength="8">
                                <button type="button" class="input-group-text" onclick="togglePassword('new-password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">
                                Password must be at least 8 characters long.
                            </div>
                        </div>

                        <div class="form-floating mb-3">

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="confirm-password" placeholder="Confirm New Password" required>
                                <button type="button" class="input-group-text" onclick="togglePassword('confirm-password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <div class="invalid-feedback" id="confirm-password-feedback">
                                Please confirm your password.
                            </div>
                        </div>

                        <!-- Password Requirements -->
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <small>
                                Password must be at least 8 characters long and contain a mix of letters, numbers, and symbols for better security.
                            </small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="changePasswordBtn">
                        <i class="bi bi-check-circle me-2"></i>Change Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">
                        <i class="bi bi-shield-lock me-2"></i>Logout
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to logout?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="logout()" id="logoutBtn">
                        <i class="bi bi-check-circle me-2"></i>Yes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="qr-scan.php" class="text-decoration-none text-muted">
                    <i class="bi bi-house d-block"></i>
                    <small>Home</small>
                </a>
            </div>
            <div class="col-4">
                <a href="delivery.php" class="text-decoration-none text-muted">
                    <i class="bi bi-bicycle d-block"></i>
                    <small>Delivery</small>
                </a>
            </div>
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
                    <i class="bi bi-person-fill d-block"></i>
                    <small>Profile</small>
                </a>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
        function logout() {
            localStorage.clear();
            window.location.href = '../controllers/logout.php';
        }
        // Sample user data - replace with actual data from your database
        const userData = {
            userFirstName: localStorage.getItem('userFirstName'),
            userLastName: localStorage.getItem('userLastName'),
            userEmail: localStorage.getItem('userEmail'),
            userPhone: localStorage.getItem('userPhone'),
            userAddress: localStorage.getItem('userAddress')
        };

        // Function to generate initials from name
        function generateInitials(firstName, lastName) {
            return (firstName.charAt(0) + lastName.charAt(0)).toUpperCase();
        }

        // Function to populate profile data
        function populateProfile(data) {
            document.getElementById('avatar-initials').textContent = generateInitials(data.userFirstName, data.userLastName);
            document.getElementById('profile-name').textContent = `${data.userFirstName} ${data.userLastName}`;
            document.getElementById('profile-email').textContent = data.userEmail;

            document.getElementById('display-firstname').textContent = data.userFirstName;
            document.getElementById('display-lastname').textContent = data.userLastName;
            document.getElementById('display-email').textContent = data.userEmail;
            document.getElementById('display-phone').textContent = data.userPhone || 'Not provided';
            document.getElementById('display-address').textContent = data.userAddress || 'Not provided';
        }

        // Function to populate edit form
        function populateEditForm(data) {
            document.getElementById('edit-firstname').value = data.userFirstName;
            document.getElementById('edit-lastname').value = data.userLastName;
            document.getElementById('edit-email').value = data.userEmail;
            document.getElementById('edit-phone').value = data.userPhone || '';
            document.getElementById('edit-address').value = data.userAddress || '';
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            populateProfile(userData);

            // When edit modal is opened, populate the form
            document.getElementById('editProfileModal').addEventListener('show.bs.modal', function() {
                populateEditForm(userData);
            });

            // Handle save profile
            document.getElementById('saveProfileBtn').addEventListener('click', function() {
                const form = document.getElementById('editProfileForm');

                if (form.checkValidity()) {
                    // Get form data
                    const updatedData = {
                        userFirstName: document.getElementById('edit-firstname').value.trim(),
                        userLastName: document.getElementById('edit-lastname').value.trim(),
                        userEmail: document.getElementById('edit-email').value.trim(),
                        userPhone: document.getElementById('edit-phone').value.trim(),
                        userAddress: document.getElementById('edit-address').value.trim()
                    };

                    const profileFormData = new FormData();
                    profileFormData.append('userFirstName', updatedData.userFirstName);
                    profileFormData.append('userLastName', updatedData.userLastName);
                    profileFormData.append('userEmail', updatedData.userEmail);
                    profileFormData.append('userPhone', updatedData.userPhone);
                    profileFormData.append('userAddress', updatedData.userAddress);
                    profileFormData.append('userId', localStorage.getItem('userId'));

                    fetch('../controllers/customer/update-profile.php', {
                        method: 'POST',
                        body: profileFormData
                    }).then(response => {
                        return response.json();
                    }).then(data => {
                        if (data.success) {
                            // Update user data
                            userData.userFirstName = updatedData.userFirstName;
                            userData.userLastName = updatedData.userLastName;
                            userData.userEmail = updatedData.userEmail;
                            userData.userPhone = updatedData.userPhone;
                            userData.userAddress = updatedData.userAddress;

                            // Update profile display
                            populateProfile(userData);
                            // Set localStorage values
                            localStorage.setItem('userFirstName', updatedData.userFirstName);
                            localStorage.setItem('userLastName', updatedData.userLastName);
                            localStorage.setItem('userEmail', updatedData.userEmail);
                            localStorage.setItem('userPhone', updatedData.userPhone);
                            localStorage.setItem('userAddress', updatedData.userAddress);

                            // Show success message
                            showAlert('Profile updated successfully!', 'success');
                            // Close modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                            modal.hide();
                        } else {
                            // Show error message
                            showAlert('Error updating profile: ' + data.message, 'danger');
                        }
                    }).catch(error => {
                        console.error('Error:', error);
                        // Show error message
                        showAlert('Error updating profile', 'danger');
                    })





                } else {
                    form.classList.add('was-validated');
                }
            });
        });

        // Handle change password functionality
        document.addEventListener('DOMContentLoaded', function() {
            const changePasswordForm = document.getElementById('changePasswordForm');
            const changePasswordBtn = document.getElementById('changePasswordBtn');
            const newPasswordInput = document.getElementById('new-password');
            const confirmPasswordInput = document.getElementById('confirm-password');
            const confirmPasswordFeedback = document.getElementById('confirm-password-feedback');
            const changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));

            // Real-time password confirmation validation
            function validatePasswordConfirmation() {
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (confirmPassword && newPassword !== confirmPassword) {
                    confirmPasswordInput.setCustomValidity('Passwords do not match');
                    confirmPasswordFeedback.textContent = 'Passwords do not match.';
                    confirmPasswordInput.classList.add('is-invalid');
                    return false;
                } else {
                    confirmPasswordInput.setCustomValidity('');
                    confirmPasswordFeedback.textContent = 'Please confirm your password.';
                    confirmPasswordInput.classList.remove('is-invalid');
                    return true;
                }
            }

            // Add event listeners for real-time validation
            newPasswordInput.addEventListener('input', validatePasswordConfirmation);
            confirmPasswordInput.addEventListener('input', validatePasswordConfirmation);

            // Handle change password form submission
            changePasswordBtn.addEventListener('click', function() {
                const currentPassword = document.getElementById('current-password').value;
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                // Validate form
                if (!changePasswordForm.checkValidity() || !validatePasswordConfirmation()) {
                    changePasswordForm.classList.add('was-validated');
                    return;
                }

                // Here you would typically send an AJAX request to change the password
                // For demonstration, we'll simulate the process
                changePasswordBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Changing...';
                changePasswordBtn.disabled = true;

                let userId = localStorage.getItem('userId');
                const passFormData = new FormData();
                passFormData.append('currentPassword', currentPassword);
                passFormData.append('newPassword', newPassword);
                passFormData.append('confirmPassword', confirmPassword);
                passFormData.append('userId', userId);

                console.log(currentPassword, newPassword, confirmPassword, userId);

                // Send AJAX request
                fetch('../controllers/customer/update-password.php', {
                        method: 'POST',
                        body: passFormData
                    }).then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Password change successful
                            changePasswordForm.reset();
                            changePasswordForm.classList.remove('was-validated');
                            confirmPasswordInput.classList.remove('is-invalid');
                            changePasswordBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Change Password';
                            changePasswordBtn.disabled = false;
                            changePasswordModal.hide();
                            showAlert('Password changed successfully!', 'success');
                        } else {
                            // Password change failed
                            changePasswordBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Change Password';
                            changePasswordBtn.disabled = false;
                            showAlert('Failed to change password. Please try again.', 'danger');
                        }
                    }).catch(error => {
                        console.error('Error:', error);
                        showAlert('Error payment:' + error, 'danger');
                    });

            });

            // Reset form when modal is closed
            document.getElementById('changePasswordModal').addEventListener('hidden.bs.modal', function() {
                changePasswordForm.reset();
                changePasswordForm.classList.remove('was-validated');
                confirmPasswordInput.classList.remove('is-invalid');
                changePasswordBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Change Password';
                changePasswordBtn.disabled = false;
            });
        });

        // Add click handlers for account actions
        document.addEventListener('DOMContentLoaded', function() {
            const profileItems = document.querySelectorAll('.profile-item');

            profileItems.forEach((item, index) => {
                // Only add click handlers to the account action items (last 3)
                if (index >= 5) { // Assuming first 5 are profile info items
                    item.style.cursor = 'pointer';
                    item.addEventListener('click', function() {
                        const label = this.querySelector('.profile-label').textContent;

                        switch (label) {
                            case 'Change Password':
                                // Open change password modal
                                const changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
                                changePasswordModal.show();
                                break;
                            case 'Order History':
                                // Navigate to order history
                                const pastOrdersModal = new bootstrap.Modal(document.getElementById('pastOrdersModal'));
                                pastOrdersModal.show();
                                break;
                            case 'Logout':
                                const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
                                logoutModal.show();
                                break;
                        }
                    });
                }
            });
        });

        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = event.currentTarget.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>

</html>