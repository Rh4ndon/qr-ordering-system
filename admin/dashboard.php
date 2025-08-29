<?php
include '../controllers/sessions.php';

// Get today's date for filtering
$today = date('Y-m-d');

// Calculate today's revenue (completed orders only)
$completed_orders = getAllRecords('orders', "WHERE orderStatus = 'completed' AND DATE(createdAt) = '$today'");
$today_revenue = 0;
foreach ($completed_orders as $order) {
    $today_revenue += $order['totalAmount'];
}

// Calculate total orders (completed today)
$total_orders = count($completed_orders);

// Calculate pending orders
$pending_orders = countAllRecords('orders', "orderStatus = 'pending'");

// Calculate total profit
$profit = 0;
foreach ($completed_orders as $order) {
    $order_id = $order['orderId'];
    $order_items = getAllRecords('order_items', "WHERE orderId = '$order_id'");

    foreach ($order_items as $item) {
        $item_id = $item['itemId'];
        $quantity = $item['quantity'];

        // Get item details including cost
        $menu_item = getRecord('menu', "itemId = '$item_id'");
        if ($menu_item) {
            $item_cost = $menu_item['itemCost'];
            $item_price = $menu_item['itemPrice'];
            $item_profit = ($item_price - $item_cost) * $quantity;
            $profit += $item_profit;
        }
    }
}

// Get recent orders (last 5 completed orders)
$recent_orders = getAllRecords('orders', "WHERE orderStatus = 'completed' ORDER BY createdAt DESC LIMIT 5");

// Get order counts by status
$pending_count = countAllRecords('orders', "orderStatus = 'pending'");
$confirmed_count = countAllRecords('orders', "orderStatus = 'confirmed'");
$preparing_count = countAllRecords('orders', "orderStatus = 'preparing'");
$ready_count = countAllRecords('orders', "orderStatus = 'ready'");
$completed_count = countAllRecords('orders', "orderStatus = 'completed'");
$cancelled_count = countAllRecords('orders', "orderStatus = 'cancelled'");

// Calculate weekly revenue
$week_start = date('Y-m-d', strtotime('monday this week'));
$weekly_orders = getAllRecords('orders', "WHERE orderStatus = 'completed' AND DATE(createdAt) >= '$week_start'");
$weekly_revenue = 0;
foreach ($weekly_orders as $order) {
    $weekly_revenue += $order['totalAmount'];
}

// Calculate monthly revenue
$month_start = date('Y-m-01');
$monthly_orders = getAllRecords('orders', "WHERE orderStatus = 'completed' AND DATE(createdAt) >= '$month_start'");
$monthly_revenue = 0;
foreach ($monthly_orders as $order) {
    $monthly_revenue += $order['totalAmount'];
}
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
                            <a class="nav-link active text-white" href="#">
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
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Today</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Week</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Month</button>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h5 class="card-title">₱<?php echo number_format($today_revenue, 2); ?></h5>
                                <p class="card-text">Today's Revenue</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $total_orders; ?></h5>
                                <p class="card-text">Total Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $pending_orders; ?></h5>
                                <p class="card-text">Pending Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <h5 class="card-title">₱<?php echo number_format($profit, 2); ?></h5>
                                <p class="card-text">Today's Profit</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Stats Cards -->
                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="card text-white bg-secondary mb-3">
                            <div class="card-body">
                                <h5 class="card-title">₱<?php echo number_format($weekly_revenue, 2); ?></h5>
                                <p class="card-text">This Week</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-dark mb-3">
                            <div class="card-body">
                                <h5 class="card-title">₱<?php echo number_format($monthly_revenue, 2); ?></h5>
                                <p class="card-text">This Month</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-danger mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $cancelled_count; ?></h5>
                                <p class="card-text">Cancelled Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $completed_count; ?></h5>
                                <p class="card-text">Completed Orders</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Recent Orders</h6>
                        <div>
                            <button id="toggleRefresh" class="btn btn-sm btn-warning" onclick="toggleAutoRefresh()">
                                <i class="bi bi-pause"></i> Pause Auto-Refresh
                            </button>
                            <span id="countdown" class="ms-2 text-muted"></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <?php
                                        // Get customer name
                                        $customer = getRecord('user', "userId = {$order['userId']}");
                                        $customer_name = $customer ? $customer['userFirstName'] . ' ' . $customer['userLastName'] : 'Unknown Customer';

                                        // Format status badge
                                        $status_badge = '';
                                        switch ($order['orderStatus']) {
                                            case 'pending':
                                                $status_badge = '<span class="badge bg-warning">Pending</span>';
                                                break;
                                            case 'confirmed':
                                                $status_badge = '<span class="badge bg-primary">Confirmed</span>';
                                                break;
                                            case 'preparing':
                                                $status_badge = '<span class="badge bg-info">Preparing</span>';
                                                break;
                                            case 'ready':
                                                $status_badge = '<span class="badge bg-success">Ready</span>';
                                                break;
                                            case 'completed':
                                                $status_badge = '<span class="badge bg-success">Completed</span>';
                                                break;
                                            case 'cancelled':
                                                $status_badge = '<span class="badge bg-danger">Cancelled</span>';
                                                break;
                                            default:
                                                $status_badge = '<span class="badge bg-secondary">Unknown</span>';
                                        }

                                        // Format time
                                        $order_time = date('M j, Y g:i A', strtotime($order['createdAt']));
                                        ?>
                                        <tr>
                                            <td>#<?php echo $order['orderId']; ?></td>
                                            <td><?php echo htmlspecialchars($customer_name); ?></td>
                                            <td>₱<?php echo number_format($order['totalAmount'], 2); ?></td>
                                            <td><?php echo $status_badge; ?></td>
                                            <td><?php echo $order_time; ?></td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <?php if (empty($recent_orders)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No recent orders found</td>
                                        </tr>
                                    <?php endif; ?>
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