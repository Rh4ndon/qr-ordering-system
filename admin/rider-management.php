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
                            <a class="nav-link active text-white" href="#">
                                <i class="bi bi-people me-2"></i>
                                Rider Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="admin-management.php">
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
                    <h1 class="h2">Rider Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New Rider
                        </button>
                    </div>
                </div>




                <!-- Menu Items Grid -->
                <div class="row" id="menuItemsGrid">

                    <?php
                    $get_rider = getAllRecords('rider');
                    foreach ($get_rider as $rider) {
                        $rider_id = $rider['riderId'];
                        $rider_first_name = $rider['riderFirstName'];
                        $rider_last_name = $rider['riderLastName'];
                        $rider_name = $rider_first_name . ' ' . $rider_last_name;
                        $rider_email = $rider['riderEmail'];
                        $rider_phone = $rider['riderPhone'];
                        $rider_address = $rider['riderAddress'];
                        $rider_status = $rider['riderStatus'];
                        $rider_vehicle = $rider['vehicleType'];
                    ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card menu-item-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($rider_name); ?></h5>
                                        <span class="badge bg-<?php echo ($rider_status == '1') ? 'success' : 'secondary'; ?> status-badge">
                                            <?php echo ($rider_status == '1') ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </div>
                                    <span class="badge bg-info category-badge"><?php echo htmlspecialchars($rider_vehicle); ?></span>
                                    <p class="card-text text-muted mt-2">
                                        <strong>Email:</strong> <?php echo htmlspecialchars($rider_email); ?><br>
                                        <strong>Phone:</strong> <?php echo htmlspecialchars($rider_phone); ?><br>
                                        <strong>Address:</strong> <?php echo htmlspecialchars($rider_address); ?>
                                    </p>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRiderModal<?php echo $rider_id; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#deleteRiderModal<?php echo $rider_id; ?>" class="btn btn-sm btn-outline-danger ms-2">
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
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Rider</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addRiderForm" action="../controllers/register.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="userType" value="rider">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="riderFirstName" class="form-control" placeholder="Enter first name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="riderLastName" class="form-control" placeholder="Enter last name" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="riderEmail" class="form-control" placeholder="Enter your email" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-phone"></i>
                                </span>
                                <input type="tel" name="riderPhone" class="form-control" placeholder="+63 912 345 6789" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Home Address</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-house"></i>
                                </span>
                                <textarea class="form-control" name="riderAddress" placeholder="Enter your complete address" rows="2" required></textarea>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <select class="form-select" name="riderVehicle" required>
                                <option value="">Select Vehicle</option>
                                <option value="motorcycle">Motorcycle</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="tricycle">Tricycle</option>
                                <option value="4-wheeler">4-Wheeler</option>
                            </select>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input name="riderStatus" type="hidden" value="0">
                            <input class="form-check-input" name="riderStatus" type="checkbox" id="riderStatusSwitch" value="1" checked>
                            <label class="form-check-label" for="riderStatusSwitch">Active</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="addRider" class="btn btn-primary">Add Rider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    foreach ($get_rider as $rider) {
        $rider_id = $rider['riderId'];
        $rider_first_name = $rider['riderFirstName'];
        $rider_last_name = $rider['riderLastName'];
        $rider_name = $rider_first_name . ' ' . $rider_last_name;
        $rider_email = $rider['riderEmail'];
        $rider_phone = $rider['riderPhone'];
        $rider_address = $rider['riderAddress'];
        $rider_status = $rider['riderStatus'];
        $rider_vehicle = $rider['vehicleType'];


    ?>
        <!-- Delete Item Modal -->
        <div class="modal fade" id="deleteRiderModal<?php echo $rider_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Rider</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this rider?</p>
                        <p class="fw-bold">Name: <?php echo $rider_name; ?></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../controllers/admin/admin_delete_rider.php?deleteId=<?php echo $rider_id; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div class="modal fade" id="editRiderModal<?php echo $rider_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Rider Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editRiderForm" action="../controllers/admin/admin_edit_rider.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="editRiderId" value="<?php echo $rider_id; ?>">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" name="riderFirstName" class="form-control" value="<?php echo htmlspecialchars($rider_first_name); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="riderLastName" class="form-control" value="<?php echo htmlspecialchars($rider_last_name); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="riderEmail" class="form-control" value="<?php echo htmlspecialchars($rider_email); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-phone"></i>
                                    </span>
                                    <input type="tel" name="riderPhone" class="form-control" value="<?php echo htmlspecialchars($rider_phone); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Home Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-house"></i>
                                    </span>
                                    <textarea class="form-control" name="riderAddress" rows="2" required><?php echo htmlspecialchars($rider_address); ?></textarea>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Vehicle Type</label>
                                <select class="form-select" name="riderVehicle" required>
                                    <option value="">Select Vehicle</option>
                                    <option value="motorcycle" <?php echo ($rider_vehicle == 'motorcycle') ? 'selected' : ''; ?>>Motorcycle</option>
                                    <option value="bicycle" <?php echo ($rider_vehicle == 'bicycle') ? 'selected' : ''; ?>>Bicycle</option>
                                    <option value="tricycle" <?php echo ($rider_vehicle == 'tricycle') ? 'selected' : ''; ?>>Tricycle</option>
                                    <option value="4-wheeler" <?php echo ($rider_vehicle == '4-wheeler') ? 'selected' : ''; ?>>4-Wheeler</option>
                                </select>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input name="riderStatus" type="hidden" value="0">
                                <input class="form-check-input" name="riderStatus" type="checkbox" id="editRiderStatusSwitch<?php echo $rider_id; ?>" value="1" <?php echo ($rider_status == '1') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="editRiderStatusSwitch<?php echo $rider_id; ?>">Active</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="editRider" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>

</body>

</html>