<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gracen's Kainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>

<body>



    <!-- Sidebar -->
    <div class="container-fluid">
        <div class="row">
            <!-- Mobile Friendly Sidebar -->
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
                            <a class="nav-link active text-white" href="#">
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
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-5">
                <!-- Header -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Orders</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Today</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Week</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Month</button>
                        </div>
                        <button id="toggleRefresh" class="btn btn-sm btn-warning" onclick="toggleAutoRefresh()">
                            <i class="bi bi-pause"></i> Pause Auto-Refresh
                        </button>
                        <span id="countdown" class="ms-2 mt-1 text-muted"></span>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">


                    <div class="col-md-3">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-body">
                                <h5 class="card-title">8</h5>
                                <p class="card-text">Pending Orders</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Pending Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Pending Orders</h6>
                        <p class="text-muted mb-0 small">(Order received from customers and waiting for preparation)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Type</th>
                                        <th>Customer</th>
                                        <th>Table#</th>
                                        <th>Instructions</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_pending_orders = getAllRecords('orders', "WHERE orderStatus = 'pending' ORDER BY createdAt DESC");
                                    $get_riders = getAllRecords('rider', "WHERE riderStatus = 1 ORDER BY riderId ASC");
                                    foreach ($get_pending_orders as $pending_order) {
                                        $pending_order_id = $pending_order['orderId'];
                                        if ($pending_order['orderType'] == 'dine_in') {
                                            $pending_order_type = '<i class="bi bi-egg-fried"></i> Dine-in';
                                        } else if ($pending_order['orderType'] == 'take_out') {
                                            $pending_order_type = '<i class="bi bi-bag"></i> Take-out';
                                        } else {
                                            $pending_order_type = '<i class="bi bi-bicycle"></i> Delivery';
                                        }

                                        $get_customer = getRecord('user', "userId = $pending_order[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $get_table = null;
                                        $pending_order_table = null;
                                        if (isset($pending_order['tableId'])) {
                                            $get_table = getRecord('dinein_tables', "tableId = $pending_order[tableId]");
                                            $pending_order_table = $get_table['tableName'];
                                        }



                                        $pending_order_instructions = $pending_order['specialInstructions'];
                                        $pending_order_amount = $pending_order['totalAmount'];

                                        if ($pending_order['orderStatus'] == 'pending') {
                                            $pending_order_status = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($pending_order['orderStatus'] == 'confirmed') {
                                            $pending_order_status = '<span class="badge bg-primary">Confirmed</span>';
                                        } else if ($pending_order['orderStatus'] == 'preparing') {
                                            $pending_order_status = '<span class="badge bg-info">Preparing</span>';
                                        } else if ($pending_order['orderStatus'] == 'ready') {
                                            $pending_order_status = '<span class="badge bg-success">Ready</span>';
                                        } else if ($pending_order['orderStatus'] == 'completed') {
                                            $pending_order_status = '<span class="badge bg-success">Completed</span>';
                                        } else if ($pending_order['orderStatus'] == 'cancelled') {
                                            $pending_order_status = '<span class="badge bg-danger">Cancelled</span>';
                                        }


                                        $pending_order_time = date('F j, Y \a\t g:i A', strtotime($pending_order['createdAt']));

                                        $get_items = getAllRecords('order_items', "WHERE orderId = '$pending_order_id'");
                                    ?>
                                        <tr>
                                            <td>#<?php echo $pending_order_id ?></td>
                                            <td><?php echo $pending_order_type ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td><?php echo $pending_order_table ?></td>
                                            <td><?php echo $pending_order_instructions ?></td>
                                            <td>
                                                <?php foreach ($get_items as $item) {
                                                    $item_id = $item['itemId'];
                                                    $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                    $item_name = $get_item['itemName'];
                                                    $item_price = $get_item['itemPrice'];
                                                    $quantity = $item['quantity'];
                                                ?>

                                                    <div class="item-row d-flex justify-content-start">
                                                        <div>
                                                            <?php echo $item_name ?>
                                                            <?php echo $quantity ?>
                                                            <?php if ($quantity > 1) {
                                                                echo 'pcs';
                                                            } else {
                                                                echo 'pc';
                                                            } ?></div>

                                                    </div>
                                                <?php } ?>

                                            </td>
                                            <td>₱<?php echo $pending_order_amount ?></td>
                                            <td><?php echo $pending_order_status ?></td>
                                            <td><?php echo $pending_order_time ?></td>
                                            <td>


                                                <?php if ($pending_order['orderType'] == 'delivery') { ?>

                                                    <div class="dropdown">
                                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bi bi-check-circle"></i> Send to Rider
                                                        </button>
                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                            <?php foreach ($get_riders as $rider) { ?>
                                                                <li><a class="dropdown-item" type="button" href="#" data-bs-toggle="modal" data-bs-target="#confirmSendModal<?php echo $pending_order_id ?><?php echo $rider['riderId'] ?>">Send to <?php echo $rider['riderFirstName'] ?> <?php echo $rider['riderLastName'] ?></a></li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>



                                                <?php } else { ?>

                                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmModal<?php echo $pending_order_id ?>">
                                                        <i class="bi bi-check-circle"></i> Serve
                                                    </button>
                                                <?php } ?>





                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal<?php echo $pending_order_id ?>">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>




                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php
                foreach ($get_pending_orders as $pending_order) {
                    $current_order_id = $pending_order['orderId'];
                ?>

                    <?php foreach ($get_riders as $rider) { ?>
                        <div class="modal fade" id="confirmSendModal<?php echo $current_order_id ?><?php echo $rider['riderId'] ?>" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="confirmModalLabel">Confirm Send to Rider</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Confirm to send this order to rider <strong><?php echo $rider['riderFirstName'] ?> <?php echo $rider['riderLastName'] ?> </strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <a class="btn btn-success" href="../controllers/admin/admin_order_delivery.php?orderId=<?php echo $current_order_id ?>&action=confirm&riderId=<?php echo $rider['riderId'] ?>">Confirm</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="modal fade" id="confirmModal<?php echo $current_order_id ?>" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="confirmModalLabel">Confirm to Serve Order</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to confirm to serve this order?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a class="btn btn-success" href="../controllers/admin/admin_order_actions.php?orderId=<?php echo $current_order_id ?>&action=confirm">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="cancelModal<?php echo $current_order_id ?>" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="cancelModalLabel">Cancel Order</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to cancel this order?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a class="btn btn-danger" href="../controllers/admin/admin_order_actions.php?orderId=<?php echo $current_order_id ?>&action=cancel">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>




                <?php } ?>


                <!-- /Pending Orders Table -->




                <!-- Ready Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Ready Orders</h6>
                        <p class="text-muted mb-0 small">(Orders that are ready to serve for takeout or currently in dine-in)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Type</th>
                                        <th>Customer</th>
                                        <th>Table#</th>
                                        <th>Instructions</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_ready_orders = getAllRecords('orders', "WHERE orderStatus = 'ready' AND orderType != 'delivery' ORDER BY createdAt DESC");
                                    foreach ($get_ready_orders as $ready_order) {
                                        $ready_order_id = $ready_order['orderId'];
                                        if ($ready_order['orderType'] == 'dine_in') {
                                            $ready_order_type = '<i class="bi bi-egg-fried"></i> Dine-in';
                                        } else if ($ready_order['orderType'] == 'take_out') {
                                            $ready_order_type = '<i class="bi bi-bag"></i> Take-out';
                                        } else {
                                            $ready_order_type = '<i class="bi bi-bicycle"></i> Delivery';
                                        }

                                        $get_customer = getRecord('user', "userId = $ready_order[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $get_table = null;
                                        $ready_order_table = null;
                                        if (isset($ready_order['tableId'])) {
                                            $get_table = getRecord('dinein_tables', "tableId = $ready_order[tableId]");
                                            $ready_order_table = $get_table['tableName'];
                                        }

                                        $ready_order_instructions = $ready_order['specialInstructions'];
                                        $ready_order_amount = $ready_order['totalAmount'];

                                        if ($ready_order['orderStatus'] == 'pending') {
                                            $ready_order_status = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($ready_order['orderStatus'] == 'confirmed') {
                                            $ready_order_status = '<span class="badge bg-primary">Confirmed</span>';
                                        } else if ($ready_order['orderStatus'] == 'preparing') {
                                            $ready_order_status = '<span class="badge bg-info">Preparing</span>';
                                        } else if ($ready_order['orderStatus'] == 'ready') {
                                            $ready_order_status = '<span class="badge bg-success">Ready</span>';
                                        } else if ($ready_order['orderStatus'] == 'completed') {
                                            $ready_order_status = '<span class="badge bg-success">Completed</span>';
                                        } else if ($ready_order['orderStatus'] == 'cancelled') {
                                            $ready_order_status = '<span class="badge bg-danger">Cancelled</span>';
                                        }


                                        $ready_order_time = date('F j, Y \a\t g:i A', strtotime($ready_order['createdAt']));

                                        $get_items = getAllRecords('order_items', "WHERE orderId = '$ready_order_id'");
                                    ?>
                                        <tr>
                                            <td>#<?php echo $ready_order_id ?></td>
                                            <td><?php echo $ready_order_type ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td><?php echo $ready_order_table ?></td>
                                            <td><?php echo $ready_order_instructions ?></td>
                                            <td>
                                                <?php foreach ($get_items as $item) {
                                                    $item_id = $item['itemId'];
                                                    $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                    $item_name = $get_item['itemName'];
                                                    $item_price = $get_item['itemPrice'];
                                                    $quantity = $item['quantity'];
                                                ?>

                                                    <div class="item-row d-flex justify-content-start">
                                                        <div>
                                                            <?php echo $item_name ?>
                                                            <?php echo $quantity ?>
                                                            <?php if ($quantity > 1) {
                                                                echo 'pcs';
                                                            } else {
                                                                echo 'pc';
                                                            } ?></div>

                                                    </div>
                                                <?php } ?>

                                            </td>
                                            <td>₱<?php echo $ready_order_amount ?></td>
                                            <td><?php echo $ready_order_status ?></td>
                                            <td><?php echo $ready_order_time ?></td>
                                            <td>
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#confirmPayModal<?php echo $ready_order_id ?>">
                                                    <i class="bi bi-check-circle"></i> Paid
                                                </button>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelReadyModal<?php echo $ready_order_id ?>">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php
                foreach ($get_ready_orders as $ready_order) {
                    $current_ready_order_id = $ready_order['orderId'];
                ?>

                    <div class="modal fade" id="confirmPayModal<?php echo $current_ready_order_id ?>" tabindex="-1" aria-labelledby="confirmPayModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="cancelModalLabel">Payment Confirmation</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure this order has been paid?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a class="btn btn-info" href="../controllers/admin/admin_order_actions.php?orderId=<?php echo $current_ready_order_id ?>&action=paid">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="modal fade" id="cancelReadyModal<?php echo $current_ready_order_id ?>" tabindex="-1" aria-labelledby="cancelReadyModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="cancelModalLabel">Cancel Order</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to cancel this order?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a class="btn btn-danger" href="../controllers/admin/admin_order_actions.php?orderId=<?php echo $current_ready_order_id ?>&action=cancel">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>


                <?php } ?>

                <!-- Delivery Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Delivery Orders</h6>
                        <p class="text-muted mb-0 small">(Orders that are ready for delivery or in transit)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Type</th>
                                        <th>Customer</th>
                                        <th>Rider</th>
                                        <th>Instructions</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_delivery_orders = getAllRecords('delivery', "WHERE status = 'pending' ORDER BY createdAt DESC");

                                    foreach ($get_delivery_orders as $delivery_order) {
                                        $delivery_order_id = $delivery_order['orderId'];

                                        $get_order_details = getRecord('orders', "orderId = $delivery_order[orderId]");
                                        if ($get_order_details['orderType'] == 'dine_in') {
                                            $get_order_details_type = '<i class="bi bi-egg-fried"></i> Dine-in';
                                        } else if ($get_order_details['orderType'] == 'take_out') {
                                            $get_order_details_type = '<i class="bi bi-bag"></i> Take-out';
                                        } else {
                                            $get_order_details_type = '<i class="bi bi-bicycle"></i> Delivery';
                                        }

                                        $get_customer = getRecord('user', "userId = $get_order_details[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $get_rider = getRecord('rider', "riderId = $delivery_order[riderId]");
                                        $rider_name = $get_rider['riderFirstName'] . ' ' . $get_rider['riderLastName'];



                                        $get_order_details_instructions = $get_order_details['specialInstructions'];
                                        $get_order_details_amount = $get_order_details['totalAmount'];

                                        if ($get_order_details['orderStatus'] == 'pending') {
                                            $get_order_details_status = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($get_order_details['orderStatus'] == 'confirmed') {
                                            $get_order_details_status = '<span class="badge bg-primary">Confirmed</span>';
                                        } else if ($get_order_details['orderStatus'] == 'preparing') {
                                            $get_order_details_status = '<span class="badge bg-info">Preparing</span>';
                                        } else if ($get_order_details['orderStatus'] == 'ready') {
                                            $get_order_details_status = '<span class="badge bg-success">Ready</span>';
                                        } else if ($get_order_details['orderStatus'] == 'completed') {
                                            $get_order_details_status = '<span class="badge bg-success">Completed</span>';
                                        } else if ($get_order_details['orderStatus'] == 'cancelled') {
                                            $get_order_details_status = '<span class="badge bg-danger">Cancelled</span>';
                                        }


                                        $get_order_details_time = date('F j, Y \a\t g:i A', strtotime($get_order_details['createdAt']));

                                        $get_items = getAllRecords('order_items', "WHERE orderId = '$delivery_order_id'");
                                    ?>
                                        <tr>
                                            <td>#<?php echo $delivery_order_id ?></td>
                                            <td><?php echo $get_order_details_type ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td><?php echo $rider_name ?></td>
                                            <td><?php echo $get_order_details_instructions ?></td>
                                            <td>
                                                <?php foreach ($get_items as $item) {
                                                    $item_id = $item['itemId'];
                                                    $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                    $item_name = $get_item['itemName'];
                                                    $item_price = $get_item['itemPrice'];
                                                    $quantity = $item['quantity'];
                                                ?>

                                                    <div class="item-row d-flex justify-content-start">
                                                        <div>
                                                            <?php echo $item_name ?>
                                                            <?php echo $quantity ?>
                                                            <?php if ($quantity > 1) {
                                                                echo 'pcs';
                                                            } else {
                                                                echo 'pc';
                                                            } ?></div>

                                                    </div>
                                                <?php } ?>

                                            </td>
                                            <td>₱<?php echo $get_order_details_amount ?></td>
                                            <td><?php echo $get_order_details_status ?></td>
                                            <td><?php echo $get_order_details_time ?></td>
                                            <td>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelDeliveryModal<?php echo $delivery_order_id  ?>">
                                                    <i class="bi bi-x-circle"></i> Cancel
                                                </button>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php
                foreach ($get_delivery_orders as $delivery_order) {
                    $current_delivery_order_id = $delivery_order['orderId'];
                ?>


                    <div class="modal fade" id="cancelDeliveryModal<?php echo $current_delivery_order_id  ?>" tabindex="-1" aria-labelledby="cancelDeliveryModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="cancelModalLabel">Cancel Order</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to cancel this order?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <a class="btn btn-danger" href="../controllers/admin/admin_order_actions.php?orderId=<?php echo $current_delivery_order_id  ?>&action=cancel">Confirm</a>
                                </div>
                            </div>
                        </div>
                    </div>


                <?php } ?>

                <!-- Completed Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Completed Orders</h6>
                        <p class="text-muted mb-0 small">(History of completed orders)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Type</th>
                                        <th>Customer</th>
                                        <th>Table#</th>
                                        <th>Instructions</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>

                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_complete_orders = getAllRecords('orders', "WHERE orderStatus = 'completed' ORDER BY createdAt DESC");
                                    foreach ($get_complete_orders as $complete_order) {
                                        $complete_order_id = $complete_order['orderId'];
                                        if ($complete_order['orderType'] == 'dine_in') {
                                            $complete_order_type = '<i class="bi bi-egg-fried"></i> Dine-in';
                                        } else if ($complete_order['orderType'] == 'take_out') {
                                            $complete_order_type = '<i class="bi bi-bag"></i> Take-out';
                                        } else {
                                            $complete_order_type = '<i class="bi bi-bicycle"></i> Delivery';
                                        }

                                        $get_customer = getRecord('user', "userId = $complete_order[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $get_table = null;
                                        $complete_order_table = null;
                                        if (isset($complete_order['tableId'])) {
                                            $get_table = getRecord('dinein_tables', "tableId = $complete_order[tableId]");
                                            $complete_order_table = $get_table['tableName'];
                                        }


                                        $complete_order_instructions = $complete_order['specialInstructions'];
                                        $complete_order_amount = $complete_order['totalAmount'];

                                        if ($complete_order['orderStatus'] == 'pending') {
                                            $complete_order_status = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($complete_order['orderStatus'] == 'confirmed') {
                                            $complete_order_status = '<span class="badge bg-primary">Confirmed</span>';
                                        } else if ($complete_order['orderStatus'] == 'preparing') {
                                            $complete_order_status = '<span class="badge bg-info">Preparing</span>';
                                        } else if ($complete_order['orderStatus'] == 'ready') {
                                            $complete_order_status = '<span class="badge bg-success">Ready</span>';
                                        } else if ($complete_order['orderStatus'] == 'completed') {
                                            $complete_order_status = '<span class="badge bg-info">Completed</span>';
                                        } else if ($complete_order['orderStatus'] == 'cancelled') {
                                            $complete_order_status = '<span class="badge bg-danger">Cancelled</span>';
                                        }


                                        $complete_order_time = date('F j, Y \a\t g:i A', strtotime($complete_order['createdAt']));

                                        $get_items = getAllRecords('order_items', "WHERE orderId = '$complete_order_id'");
                                    ?>
                                        <tr>
                                            <td>#<?php echo $complete_order_id ?></td>
                                            <td><?php echo $complete_order_type ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td><?php echo $complete_order_table ?></td>
                                            <td><?php echo $complete_order_instructions ?></td>
                                            <td>
                                                <?php foreach ($get_items as $item) {
                                                    $item_id = $item['itemId'];
                                                    $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                    $item_name = $get_item['itemName'];
                                                    $item_price = $get_item['itemPrice'];
                                                    $quantity = $item['quantity'];
                                                ?>

                                                    <div class="item-row d-flex justify-content-start">
                                                        <div>
                                                            <?php echo $item_name ?>
                                                            <?php echo $quantity ?>
                                                            <?php if ($quantity > 1) {
                                                                echo 'pcs';
                                                            } else {
                                                                echo 'pc';
                                                            } ?></div>

                                                    </div>
                                                <?php } ?>

                                            </td>
                                            <td>₱<?php echo $complete_order_amount ?></td>
                                            <td><?php echo $complete_order_status ?></td>
                                            <td><?php echo $complete_order_time ?></td>

                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>




                <!-- Cancel Orders Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Cancel Orders</h6>
                        <p class="text-muted mb-0 small">(Orders that are cancelled)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Type</th>
                                        <th>Customer</th>
                                        <th>Table#</th>
                                        <th>Instructions</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>

                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_orders = getAllRecords('orders', "WHERE orderStatus = 'cancelled' ORDER BY createdAt DESC");
                                    foreach ($get_orders as $order) {
                                        $order_id = $order['orderId'];
                                        if ($order['orderType'] == 'dine_in') {
                                            $order_type = '<i class="bi bi-egg-fried"></i> Dine-in';
                                        } else if ($order['orderType'] == 'take_out') {
                                            $order_type = '<i class="bi bi-bag"></i> Take-out';
                                        } else {
                                            $order_type = '<i class="bi bi-bicycle"></i> Delivery';
                                        }

                                        $get_customer = getRecord('user', "userId = $order[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $get_table = null;
                                        $order_table = null;
                                        if (isset($order['tableId'])) {
                                            $get_table = getRecord('dinein_tables', "tableId = $order[tableId]");
                                            $order_table = $get_table['tableName'];
                                        }


                                        $order_instructions = $order['specialInstructions'];
                                        $order_amount = $order['totalAmount'];

                                        if ($order['orderStatus'] == 'pending') {
                                            $order_status = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($order['orderStatus'] == 'confirmed') {
                                            $order_status = '<span class="badge bg-primary">Confirmed</span>';
                                        } else if ($order['orderStatus'] == 'preparing') {
                                            $order_status = '<span class="badge bg-info">Preparing</span>';
                                        } else if ($order['orderStatus'] == 'ready') {
                                            $order_status = '<span class="badge bg-success">Ready</span>';
                                        } else if ($order['orderStatus'] == 'completed') {
                                            $order_status = '<span class="badge bg-success">Completed</span>';
                                        } else if ($order['orderStatus'] == 'cancelled') {
                                            $order_status = '<span class="badge bg-danger">Cancelled</span>';
                                        }


                                        $order_time = date('F j, Y \a\t g:i A', strtotime($order['createdAt']));

                                        $get_items = getAllRecords('order_items', "WHERE orderId = '$order_id'");
                                    ?>
                                        <tr>
                                            <td>#<?php echo $order_id ?></td>
                                            <td><?php echo $order_type ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td><?php echo $order_table ?></td>
                                            <td><?php echo $order_instructions ?></td>
                                            <td>
                                                <?php foreach ($get_items as $item) {
                                                    $item_id = $item['itemId'];
                                                    $get_item = getRecord('menu', "itemId = '" . $item_id . "'");
                                                    $item_name = $get_item['itemName'];
                                                    $item_price = $get_item['itemPrice'];
                                                    $quantity = $item['quantity'];
                                                ?>

                                                    <div class="item-row d-flex justify-content-start">
                                                        <div>
                                                            <?php echo $item_name ?>
                                                            <?php echo $quantity ?>
                                                            <?php if ($quantity > 1) {
                                                                echo 'pcs';
                                                            } else {
                                                                echo 'pc';
                                                            } ?></div>

                                                    </div>
                                                <?php } ?>

                                            </td>
                                            <td>₱<?php echo $order_amount ?></td>
                                            <td><?php echo $order_status ?></td>
                                            <td><?php echo $order_time ?></td>

                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <!-- Payments Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">Payments</h6>
                        <p class="text-muted mb-0 small">(History of payments)</p>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Payment ID</th>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                        <th>Time</th>

                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $get_payments = getAllRecords('payments', "ORDER BY createdAt DESC");
                                    foreach ($get_payments as $payment) {
                                        $payment_id = $payment['paymentId'];
                                        $order_id = $payment['orderId'];
                                        $get_order = getRecord('orders', "orderId = $order_id");
                                        $get_customer = getRecord('user', "userId = $payment[userId]");
                                        $customer_name = $get_customer['userFirstName'] . ' ' . $get_customer['userLastName'];

                                        $amount = $payment['amount'];
                                        $payment_method = $payment['paymentMethod'];
                                        $payment_status = $payment['paymentStatus'];
                                        $transaction_id = $payment['transactionId'];
                                        $payment_time = date('F j, Y \a\t g:i A', strtotime($payment['createdAt']));

                                        if ($payment_status == 'pending') {
                                            $payment_status_badge = '<span class="badge bg-warning">Pending</span>';
                                        } else if ($payment_status == 'completed') {
                                            $payment_status_badge = '<span class="badge bg-success">Completed</span>';
                                        } else if ($payment_status == 'failed') {
                                            $payment_status_badge = '<span class="badge bg-danger">Failed</span>';
                                        } else if ($payment_status == 'refunded') {
                                            $payment_status_badge = '<span class="badge bg-info">Refunded</span>';
                                        }

                                    ?>
                                        <tr>
                                            <td>#<?php echo $payment_id ?></td>
                                            <td>#<?php echo $order_id ?></td>
                                            <td><?php echo $customer_name ?></td>
                                            <td>₱<?php echo $amount ?></td>
                                            <td><?php echo ucfirst($payment_method) ?></td>
                                            <td><?php echo $payment_status_badge ?></td>
                                            <td><?php echo $payment_time ?></td>

                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>





            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
        // Auto-refresh functionality with user control
        let refreshInterval = null;
        let countdownInterval = null;
        let timeLeft = 15; // seconds

        function startAutoRefresh() {
            // Clear any existing intervals
            if (refreshInterval) clearInterval(refreshInterval);
            if (countdownInterval) clearInterval(countdownInterval);

            // Set refresh interval to 15 seconds (less frequent than 10)
            refreshInterval = setInterval(function() {
                location.reload();
            }, 15000);

            // Update countdown display
            timeLeft = 15;
            updateCountdownDisplay();

            countdownInterval = setInterval(function() {
                timeLeft--;
                updateCountdownDisplay();

                if (timeLeft <= 0) {
                    timeLeft = 15;
                }
            }, 1000);

            // Update button text
            const toggleButton = document.getElementById('toggleRefresh');
            if (toggleButton) {
                toggleButton.innerHTML = '<i class="bi bi-pause"></i> Pause Auto-Refresh';
                toggleButton.classList.remove('btn-success');
                toggleButton.classList.add('btn-warning');
            }
        }

        function stopAutoRefresh() {
            if (refreshInterval) clearInterval(refreshInterval);
            if (countdownInterval) clearInterval(countdownInterval);

            // Update button text
            const toggleButton = document.getElementById('toggleRefresh');
            if (toggleButton) {
                toggleButton.innerHTML = '<i class="bi bi-play"></i> Resume Auto-Refresh';
                toggleButton.classList.remove('btn-warning');
                toggleButton.classList.add('btn-success');
            }

            // Clear countdown display
            const countdownElement = document.getElementById('countdown');
            if (countdownElement) {
                countdownElement.textContent = '';
            }
        }

        function toggleAutoRefresh() {
            const toggleButton = document.getElementById('toggleRefresh');
            if (toggleButton.innerHTML.includes('Pause')) {
                stopAutoRefresh();
            } else {
                startAutoRefresh();
            }
        }

        function updateCountdownDisplay() {
            const countdownElement = document.getElementById('countdown');
            if (countdownElement) {
                countdownElement.textContent = timeLeft + 's';
            }
        }

        // Start auto-refresh when page loads
        document.addEventListener('DOMContentLoaded', function() {
            startAutoRefresh();
        });
    </script>
</body>

</html>