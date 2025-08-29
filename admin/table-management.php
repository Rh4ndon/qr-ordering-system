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
                            <a class="nav-link active text-white" href="#">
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
                    <h1 class="h2">Table Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTableModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New Table
                        </button>
                    </div>
                </div>



                <!-- Menu Items Grid -->
                <div class="row" id="menuItemsGrid">




                    <?php
                    $get_table = getAllRecords('dinein_tables');
                    foreach ($get_table as $table) {
                        $table_id = $table['tableId'];
                        $table_name = $table['tableName'];
                        $qrCode = $table['qrCodeIdentifier'];
                        $table_status = $table['isOccupied'];
                    ?>
                        <div class="col-md-4 col-lg-2 mb-4">
                            <div class="card menu-item-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($table_name); ?></h5>
                                        <span class="badge bg-<?php echo ($table_status == '0') ? 'success' : 'secondary'; ?> status-badge">
                                            <?php echo ($table_status == '0') ? 'Unoccupied' : 'Occupied'; ?>
                                        </span>
                                    </div>
                                    <div class="mb-2">
                                        <span class="badge bg-dark category-badge">Table</span>
                                    </div>
                                    <div class="mb-3 text-center">
                                        <div id="qrcode-<?php echo $table_id; ?>"></div>
                                        <button class="btn btn-sm btn-outline-secondary mt-2" onclick="downloadQRCode('<?php echo $table_id; ?>', '<?php echo htmlspecialchars($table_name); ?>')">
                                            <i class="bi bi-download"></i> Download QR
                                        </button>
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTableModal<?php echo $table_id; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#deleteTableModal<?php echo $table_id; ?>" class="btn btn-sm btn-outline-danger ms-2">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                if (typeof QRCode === 'undefined') {
                                    var script = document.createElement('script');
                                    script.src = "https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js";
                                    script.onload = function() {
                                        generateTableQRCode('<?php echo $table_id; ?>', '<?php echo addslashes($qrCode); ?>');
                                    };
                                    document.head.appendChild(script);
                                } else {
                                    generateTableQRCode('<?php echo $table_id; ?>', '<?php echo addslashes($qrCode); ?>');
                                }
                            });

                            function generateTableQRCode(tableId, qrData) {
                                var qrDiv = document.getElementById('qrcode-' + tableId);
                                if (qrDiv && !qrDiv.hasChildNodes()) {
                                    new QRCode(qrDiv, {
                                        text: qrData,
                                        width: 200,
                                        height: 200
                                    });
                                }
                            }

                            function downloadQRCode(tableId, tableName) {
                                var qrDiv = document.getElementById('qrcode-' + tableId);
                                if (!qrDiv) {
                                    alert('QR Code not found');
                                    return;
                                }

                                var qrImg = qrDiv.querySelector('img');
                                var qrCanvas = qrDiv.querySelector('canvas');

                                if (qrImg) {
                                    // If QR code is an image
                                    downloadFromImage(qrImg, tableName);
                                } else if (qrCanvas) {
                                    // If QR code is a canvas
                                    downloadFromCanvas(qrCanvas, tableName);
                                } else {
                                    alert('QR Code image not found');
                                }
                            }

                            function downloadFromImage(img, tableName) {
                                // Create a canvas to convert image to PNG
                                var canvas = document.createElement('canvas');
                                var ctx = canvas.getContext('2d');

                                canvas.width = img.width;
                                canvas.height = img.height;

                                ctx.drawImage(img, 0, 0);

                                // Convert canvas to blob and download
                                canvas.toBlob(function(blob) {
                                    downloadBlob(blob, tableName + '.png');
                                }, 'image/png');
                            }

                            function downloadFromCanvas(canvas, tableName) {
                                // Convert canvas to blob and download
                                canvas.toBlob(function(blob) {
                                    downloadBlob(blob, tableName + '.png');
                                }, 'image/png');
                            }

                            function downloadBlob(blob, filename) {
                                // Create download link
                                var link = document.createElement('a');
                                link.href = URL.createObjectURL(blob);
                                link.download = filename;

                                // Trigger download
                                document.body.appendChild(link);
                                link.click();
                                document.body.removeChild(link);

                                // Clean up
                                URL.revokeObjectURL(link.href);
                            }
                        </script>
                    <?php } ?>




                </div>


            </main>
        </div>
    </div>

    <!-- Add Table Modal -->
    <div class="modal fade" id="addTableModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Table</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addTableForm" action="../controllers/admin/admin_add_table.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Table Name</label>
                                <input type="text" name="tableName" placeholder="eg. Table1" class="form-control" required>
                            </div>
                        </div>




                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="addItem" class="btn btn-primary">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    foreach ($get_table as $table) {
        $table_id = $table['tableId'];
        $table_name = $table['tableName'];
        $qrCode = $table['qrCodeIdentifier'];
        $table_status = $table['isOccupied'];


    ?>
        <!-- Delete Item Modal -->
        <div class="modal fade" id="deleteTableModal<?php echo $table_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Table Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this table?</p>
                        <p><strong>Name: <?php echo $table_name; ?></strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../controllers/admin/admin_delete_table.php?deleteId=<?php echo $table_id; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Table Modal -->
        <div class="modal fade" id="editTableModal<?php echo $table_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Table</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editTableForm" action="../controllers/admin/admin_edit_table.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Table Name</label>
                                    <input type="text" name="editTableName" class="form-control" value="<?php echo $table_name; ?>" required>
                                    <input type="hidden" name="editTableId" value="<?php echo $table_id; ?>">
                                </div>

                            </div>



                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="editTable" class="btn btn-primary">Save Changes</button>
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