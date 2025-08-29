<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        #sidebar {
            min-height: 100vh;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link {
            border-radius: 0.25rem;
            margin: 0.25rem 0.5rem;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
        }

        .menu-item-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .menu-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .category-badge {
            font-size: 0.7rem;
        }

        .status-badge {
            font-size: 0.75rem;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-white">Gracen's Kainan</h5>
                        <p class="text-muted">Admin Panel</p>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="dashboard.php">
                                <i class="bi bi-speedometer2 me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="order-management.php">
                                <i class="bi bi-cart me-2"></i>
                                Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="menu-management.php">
                                <i class="bi bi-menu-button me-2"></i>
                                Menu Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="table-management.php">
                                <i class="bi bi-ticket-detailed me-2"></i>
                                Table Management
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="rider-management.php">
                                <i class="bi bi-people me-2"></i>
                                Rider Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="#">
                                <i class="bi bi-gear me-2"></i>
                                Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="../controllers/admin/admin_logout.php">
                                <i class="bi bi-box-arrow-left me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Admin Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New Admin
                        </button>
                    </div>
                </div>




                <!-- Menu Items Grid -->
                <div class="row" id="menuItemsGrid">

                    <?php
                    $get_admin = getAllRecords('admin');

                    foreach ($get_admin as $admin) {
                        $admin_id = $admin['adminId'];
                        $admin_first_name = $admin['adminFirstName'];
                        $admin_last_name = $admin['adminLastName'];
                        $admin_name = $admin_first_name . ' ' . $admin_last_name;
                        $admin_email = $admin['adminEmail'];
                        $admin_phone = $admin['adminPhone'];
                    ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card menu-item-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($admin_name); ?></h5>

                                    </div>
                                    <span class="badge bg-info category-badge"><?php echo htmlspecialchars($admin_vehicle); ?></span>
                                    <p class="card-text text-muted mt-2">
                                        <strong>Email:</strong> <?php echo htmlspecialchars($admin_email); ?><br>
                                        <strong>Phone:</strong> <?php echo htmlspecialchars($admin_phone); ?><br>

                                    </p>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editAdminModal<?php echo $admin_id; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#deleteAdminModal<?php echo $admin_id; ?>" class="btn btn-sm btn-outline-danger ms-2">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>




                </div>


            </main>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addAdminForm" action="../controllers/admin/admin_add_admin.php" method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="adminFirstName" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="adminLastName" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="adminEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="adminPassword" class="form-control" id="password" placeholder="Create strong password" required>
                                <button type="button" class="input-group-text" onclick="togglePassword('password')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="adminPhone" placeholder="+639123456789" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="addAdmin" class="btn btn-primary">Add Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    foreach ($get_admin as $admin) {
        $admin_id = $admin['adminId'];
        $admin_first_name = $admin['adminFirstName'];
        $admin_last_name = $admin['adminLastName'];
        $admin_name = $admin_first_name . ' ' . $admin_last_name;
        $admin_email = $admin['adminEmail'];
        $admin_phone = $admin['adminPhone'];
    ?>
        <!-- Delete Item Modal -->
        <div class="modal fade" id="deleteAdminModal<?php echo $admin_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this admin?</p>
                        <p><strong>Name: <?php echo $admin_name; ?></strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../controllers/admin/admin_delete_admin.php?deleteId=<?php echo $admin_id; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div class="modal fade" id="editAdminModal<?php echo $admin_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Admin Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editItemForm" action="../controllers/admin/admin_edit_admin.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="adminId" value="<?php echo $admin_id; ?>">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="adminFirstName" class="form-control" value="<?php echo $admin_first_name; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="adminLastName" class="form-control" value="<?php echo $admin_last_name; ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="adminEmail" class="form-control" value="<?php echo $admin_email; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="adminPassword" class="form-control" id="password<?php echo $admin_id; ?>" placeholder="Create strong password" required>
                                    <button type="button" class="input-group-text" onclick="togglePassword('password<?php echo $admin_id; ?>')">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="adminPhone" placeholder="+639123456789" value="<?php echo $admin_phone; ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="updateAdmin" class="btn btn-primary">Update Admin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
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