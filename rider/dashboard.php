<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rider App - Gracen's Kainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        body {
            padding-bottom: 60px;
        }

        #bottom-nav {
            z-index: 1030;
            /* Ensure it stays above other content */
        }
    </style>
</head>

<body class="bg-light">

    <!-- Header -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0 text-primary">Rider Dashboard</h1>
                <span class="badge bg-success">Online</span>
            </div>
        </div>
    </header>
    <?php
    $get_delivery = getAllRecords('delivery', "WHERE riderId = '" . $_SESSION['riderId'] . "' AND status = 'pending' ORDER BY createdAt DESC");
    $get_completed = getAllRecords('delivery', "WHERE riderId = '" . $_SESSION['riderId'] . "' AND status = 'delivered' OR status = 'cancelled' ORDER BY createdAt DESC");


    ?>

    <!-- Main Content -->
    <main class="container py-3">
        <!-- Delivery Stats -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body py-2">
                        <h6 class="card-title mb-0"><?= count($get_delivery) ?></h6>
                        <small>Remaining Delivery</small>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card text-center bg-success text-white">
                    <div class="card-body py-2">
                        <h6 class="card-title mb-0"><?= count($get_completed) ?></h6>
                        <small>Completed</small>
                    </div>
                </div>
            </div>
            <!--div class="col-4">
                <div class="card text-center bg-warning text-white">
                    <div class="card-body py-2">
                        <h6 class="card-title mb-0">₱1,250</h6>
                        <small>Earnings</small>
                    </div>
                </div>
            </!--div-->
        </div>

        <!-- Current Delivery -->
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Current Delivery</h6>
            </div>
            <?php
            if (!$get_delivery) {
                echo '<div class="card-body">No delivery at the moment.</div>';
            }
            foreach ($get_delivery as $delivery) {
                $order_id = $delivery['orderId'];
                $get_order = getRecord('orders', "orderId = $order_id");
                $get_items = getAllRecords('order_items', "WHERE orderId = '" . $order_id . "'");
                $get_customer = getRecord('user', "userId = " . $get_order['userId']);
                $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

            ?>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong>Order #<?php echo $order_id ?></strong>
                            <p class="mb-1 text-muted"><?php echo count($get_items); ?> items</p>
                        </div>
                        <span class="badge bg-warning">In Transit</span>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Customer:</small>
                            <p class="mb-1"><?php echo $customer_name ?></p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Phone:</small>
                            <p class="mb-1"><?php echo $get_customer['userPhone'] ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">From:</small>
                            <p class="mb-1">Gracen's Kainan</p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">To:</small>
                            <p class="mb-1"><?php echo $get_customer['userAddress'] ?></p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success btn-sm w-100 mt-2" data-bs-toggle="modal" data-bs-target="#deliveredModal<?php echo $order_id ?>">
                        Mark as Delivered
                    </button>
                </div>
            <?php } ?>
        </div>
        <?php
        foreach ($get_delivery as $delivery) {
            $current_order_id = $delivery['orderId'];
            $current_order = getRecord('orders', "orderId = $current_order_id");
        ?>
            <div class="modal fade" id="deliveredModal<?php echo $current_order_id ?>" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="confirmModalLabel">Confirm Delivery</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Confirm delivery and payment of order #<?php echo $current_order_id ?>?
                            <br>
                            Amounting ₱<?php echo $current_order['totalAmount'] ?>
                            <br>
                            If user pay using Gcash make sure to check the proof of payment and take a photo an press "Paid w/ Gcash".
                            <br>
                            If user pay using Cash press "Paid w/ Cash".
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a class="btn btn-success" href="../controllers/rider/delivery-action.php?orderId=<?php echo $current_order_id ?>&action=delivered&method=cash">Paid w/ Cash</a>
                            <a class="btn btn-primary" href="../controllers/rider/delivery-action.php?orderId=<?php echo $current_order_id ?>&action=delivered&method=gcash">Paid w/ Gcash</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <!-- Delivery History -->
        <h6 class="text-muted mb-3">Recent Deliveries</h6>
        <div class="list-group">
            <?php
            foreach ($get_completed as $completed) {
                $order_id = $completed['orderId'];
                $order_done = date('F j, Y \a\t g:i A', strtotime($completed['doneAt']));

            ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>Order #<?php echo $order_id ?></strong>
                            <p class="mb-1 text-muted"><?php echo $order_done ?></p>
                        </div>
                        <?php if ($completed['status'] == 'delivered') { ?>
                            <span class="badge bg-success" style="height: 20px;">Delivered</span>
                        <?php } else { ?>
                            <span class="badge bg-danger" style="height: 20px;">Cancelled</span>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>

        </div>
    </main>



    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
                    <i class="bi bi-speedometer d-block"></i>
                    <small>Dashboard</small>
                </a>
            </div>
            <div class="col-4">
                <a href="delivery.php" class="text-decoration-none text-muted">
                    <i class="bi bi-map d-block"></i>
                    <small>Map</small>
                </a>
            </div>
            <div class="col-4">
                <a href="profile.php" class="text-decoration-none text-muted">
                    <i class="bi bi-person-fill d-block"></i>
                    <small>Profile</small>
                </a>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
</body>

</html>