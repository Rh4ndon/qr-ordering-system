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
    <link rel="stylesheet" href="../assets/css/sidebar.css">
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
    <?php include 'toggle-button.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">QR Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-primary me-2 mt-1" data-bs-toggle="modal" data-bs-target="#addTableModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New QR <i class="bi bi-qr-code"></i>
                        </button>
                        <button class="btn btn-primary me-2 mt-1" data-bs-toggle="modal" data-bs-target="#addGcashModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New G-Cash QR <i class="bi bi-wallet"></i>
                        </button>
                    </div>
                </div>

                <!-- Menu Items Grid -->
                <div class="row" id="menuItemsGrid">
                    <!-- title -->
                    <h4>QR Management</h4>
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
                                        <!--
                                        <span class="badge bg-<?php echo ($table_status == '0') ? 'success' : 'secondary'; ?> status-badge">
                                            <?php echo ($table_status == '0') ? 'Unoccupied' : 'Occupied'; ?>
                                        </span>
                                        -->
                                    </div>
                                    <div class="mb-2">
                                        <span class="badge bg-dark category-badge">QR</span>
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

                <!-- Menu Items Grid -->
                <div class="row" id="menuItemsGrid">
                    <!-- title -->
                    <h4>Gcash QR Management</h4>
                    <?php
                    $get_gcash = getAllRecords('gcash');
                    foreach ($get_gcash as $gcash) {
                        $gcash_id = $gcash['gcashId'];
                        $gcash_name = hideNameGCashStyle($gcash['gcashFirstName'], $gcash['gcashLastName']);
                        $gcash_number = $gcash['gcashNumber'];
                        $qrCode = $gcash['gcashQrFile'];

                    ?>
                        <div class="col-md-4 col-lg-2 mb-4">
                            <div class="card menu-item-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($gcash_name); ?></h5>
                                    </div>
                                    <div class="mb-2">
                                        <span class="badge bg-primary category-badge">Gcash QR</span>
                                    </div>
                                    <div class="mb-3 text-center">
                                        <img src="../gcash_qr/<?php echo $qrCode; ?>" alt="<?php echo $gcash_name ?>" class="card-img-top" style="object-fit:cover; height:250px; width:100%;">

                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editGcashModal<?php echo $gcash_id; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#deleteGcashModal<?php echo $gcash_id; ?>" class="btn btn-sm btn-outline-danger ms-2">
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

    <!-- Add Table Modal -->
    <div class="modal fade" id="addTableModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New QR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addTableForm" action="../controllers/admin/admin_add_table.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">QR Name</label>
                                <input type="text" name="tableName" placeholder="eg. GRACENSSTORE01" class="form-control" required>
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

    <!-- Add Table Modal -->
    <div class="modal fade" id="addGcashModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-wallet"></i> Add New Gcash QR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addGcashForm" action="../controllers/admin/admin_add_gcash.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gcash First Name</label>
                                <input type="text" name="gcashFirstName" placeholder="eg. Juan" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gcash Last Name</label>
                                <input type="text" name="gcashLastName" placeholder="eg. Dela Cruz" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gcash Number</label>
                                <input type="tel" name="gcashNumber" placeholder="eg. 09123456789" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gcash QR</label>
                                <input type="file" name="gcashQR" accept="image/*" class="form-control" required>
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
                        <h5 class="modal-title">Delete QR Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this QR?</p>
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
                        <h5 class="modal-title">Edit QR</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editTableForm" action="../controllers/admin/admin_edit_table.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">QR Name</label>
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


    <?php
    $get_gcash = getAllRecords('gcash');
    foreach ($get_gcash as $gcash) {
        $gcash_id = $gcash['gcashId'];
        $gcash_first_name = $gcash['gcashFirstName'];
        $gcash_last_name = $gcash['gcashLastName'];
        $gcash_number = $gcash['gcashNumber'];
        $qrCode = $gcash['gcashQrFile'];

    ?>
        <!-- Delete Gcash Modal -->
        <div class="modal fade" id="deleteGcashModal<?php echo $gcash_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete QR Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this Gcash QR?</p>
                        <p><strong>Name: <?php echo $gcash_first_name . ' ' . $gcash_last_name; ?></strong></p>
                        <p><strong>Number: <?php echo $gcash_number; ?></strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../controllers/admin/admin_delete_gcash.php?deleteId=<?php echo $gcash_id; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Gcash Modal -->
        <div class="modal fade" id="editGcashModal<?php echo $gcash_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit QR</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editGcashForm" action="../controllers/admin/admin_edit_gcash.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Gcash Name</label>
                                    <input type="text" name="editGcashFirstName" class="form-control" value="<?php echo $gcash_first_name; ?>" required>
                                    <input type="hidden" name="editGcashId" value="<?php echo $gcash_id; ?>">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Gcash Last Name</label>
                                    <input type="text" name="editGcashLastName" class="form-control" value="<?php echo $gcash_last_name; ?>" required>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Gcash Number</label>
                                    <input type="tel" name="editGcashNumber" class="form-control" value="<?php echo $gcash_number; ?>" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Gcash QR</label>
                                    <input type="file" name="editGcashQR" accept="image/*" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="editGcash" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script src="../assets/js/sidebar.js"></script>


</body>

</html>