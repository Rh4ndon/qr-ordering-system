<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Gracen's Kainan - Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="" />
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


        #my-qr-reader {
            padding: 20px !important;
            border: 1.5px solid #b2b2b2 !important;
            border-radius: 8px;
        }

        #my-qr-reader img[alt="Info icon"] {
            display: none;
        }

        #my-qr-reader img[alt="Camera based scan"] {
            width: 100px !important;
            height: 100px !important;
        }

        button {
            padding: 10px 20px;
            border: 1px solid #b2b2b2;
            outline: none;
            border-radius: 0.25em;
            color: white;
            font-size: 15px;
            cursor: pointer;
            margin-top: 15px;
            margin-bottom: 10px;
            background-color: #1d9bf0ff;
            transition: 0.3s background-color;
        }

        button:hover {
            background-color: #0769aaff;
        }

        #html5-qrcode-anchor-scan-type-change {
            text-decoration: none !important;
            color: #1d9bf0;
        }

        video {
            width: 100% !important;
            border: 1px solid #b2b2b2 !important;
            border-radius: 0.25em;
        }

        body {
            padding: 0;
            margin: 0;
        }


        #map {
            height: 30vh;
            width: 100%;
        }

        /* Method 1: Hide the routing container completely */
        .leaflet-routing-container {
            display: none !important;
        }

        /* Method 2: Hide just the instructions panel */
        .leaflet-routing-alternatives-container {
            display: none !important;
        }

        /* Method 3: Hide your custom container class */
        .hidden-routing-container {
            display: none !important;
        }

        /* Method 4: More specific targeting of instruction elements */
        .leaflet-routing-container .leaflet-routing-alternatives {
            display: none !important;
        }

        .leaflet-routing-container .leaflet-routing-geocoders {
            display: none !important;
        }

        /* Method 5: Hide all routing UI elements but keep the route line */
        .leaflet-routing-container * {
            display: none !important;
        }

        /* Allow only the route line to show */
        .leaflet-routing-container .leaflet-overlay-pane {
            display: block !important;
        }
    </style>
    <!-- Additional CSS for hover effects of Gcash -->
    <style>
        .gcash-account-item:hover {
            background-color: #f8f9fa !important;
            border-color: #0d6efd !important;
        }

        .gcash-account-item:hover .btn {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        #qrCodeImage {
            transition: transform 0.3s ease;
        }

        #qrCodeImage:hover {
            transform: scale(1.05);
        }

        .payment-instructions li {
            margin-bottom: 0.25rem;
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
                <i class="bi bi-info-circle text-primary" onclick="showAlert('You can pay cash on the Rider ,If you use Gcash make it sure to show proof of payment to Rider', 'info')"></i>
            </div>

        </div>
    </header>

    <!-- Main Content Area -->
    <main class="container py-3" id="main-content">
        <!-- Payment Button Gcash or Maya -->
        <div class="text-center">
            <h1>Payment Options</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmGcashPaymentModal">Gcash</button>

            <!--button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#confirmPaymentModal"><i class="bi bi-paypal"></i> Pay Cash</!--button-->
        </div>
        <!-- Order Status -->
        <div class="card border-primary mb-3">
            <div class="card-header text-primary">
                Order Status
            </div>
            <div class="card-body">
                <h4 class="card-title">Order Number: <span id="order-number"></span></h4>
                <p class="card-text">Order Status: <span class="badge" id="order-status"></span></p>
                <p class="card-text">Order Type: <span id="order-type"></span></p>
                <p class="card-text">Total Amount: ₱<span id="total-amount"></span></p>
                <p class="card-text"><span id="rider-name"></span></p>
                <p class="card-text"><span id="rider-phone"></span></p>



            </div>

        </div>


        <div class="card border-primary mb-3">
            <div class="card-header text-primary">
                Your Location
            </div>
            <div class="card-body">
                <div id="map"></div>
            </div>

        </div>




        <!-- Cancel Button -->
        <!--div class="cancel-button text-center">
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelTransactionModal">
                <i class="bi bi-x-circle me-2"></i>Cancel Order
            </button>
        </!--div-->
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="#" class="text-decoration-none text-muted">
                    <i class="bi bi-house d-block"></i>
                    <small>Home</small>
                </a>
            </div>
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
                    <i class="bi bi-bicycle d-block"></i>
                    <small>Delivery</small>
                </a>
            </div>
            <!--div class="col-3">
                <a href="#" class="text-decoration-none text-muted position-relative">
                    <i class="bi bi-cart d-block"></i>
                    <small>Cart</small>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                        0
                    </span>
                </a>
            </!--div-->
            <div class="col-4">
                <a href="profile.php" class="text-decoration-none text-muted">
                    <i class="bi bi-person d-block"></i>
                    <small>Profile</small>
                </a>
            </div>
        </div>
    </nav>

    <!-- Cancel Transaction Modal -->
    <div class="modal fade" id="cancelTransactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to cancel the transaction?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button onclick="cancelTransaction()" data-bs-dismiss="modal" class="btn btn-primary">Yes</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap Modal Confirm Payment -->
    <div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-labelledby="confirmPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="confirmPaymentModalLabel">Confirm Payment</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Cash Payment Confirmation!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="payWithCash()">Confirm</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="confirmMayaPaymentModal" tabindex="-1" aria-labelledby="confirmPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="confirmPaymentModalLabel">Confirm Payment</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Maya Payment Confirmation!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="payWithMaya()">Confirm</button>
                </div>
            </div>
        </div>
    </div>




    <!-- GCash Account Selection Modal (Bootstrap) -->
    <div class="modal fade" id="confirmGcashPaymentModal" tabindex="-1" aria-labelledby="confirmPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="confirmPaymentModalLabel">Confirm Payment</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Select a GCash account to send your payment:</p>
                    <div class="gcash-accounts">
                        <?php
                        $gcashAccounts = getAllRecords('gcash');
                        foreach ($gcashAccounts as $account) { ?>
                            <div class="gcash-account-item border rounded p-3 mb-2" style="cursor: pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="account-info">
                                        <p class="account-name mb-0">Account #<?php echo $account['gcashId']; ?> </p>
                                        <strong><?php echo hideNameGCashStyle($account['gcashFirstName'], $account['gcashLastName']); ?></strong>
                                        <p class="phone-number mb-0 text-muted"><?php echo $account['gcashNumber']; ?></p>
                                    </div>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#gcashQrModal<?php echo $account['gcashId']; ?>">Select</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <?php foreach ($gcashAccounts as $account):
        $gcash_id = $account['gcashId'];
        $gcash_first_name = $account['gcashFirstName'];
        $gcash_last_name = $account['gcashLastName'];
        $gcash_number = $account['gcashNumber'];
        $qrCode = $account['gcashQrFile'];
    ?>
        <!-- GCash QR Modal (Bootstrap) -->
        <div class="modal fade" id="gcashQrModal<?php echo $gcash_id; ?>" tabindex="-1" aria-labelledby="gcashQrModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="gcashQrModalLabel">GCash Payment</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="payment-info bg-light p-3 rounded mb-3">
                            <h5>Send payment to:</h5>
                            <p class="mb-1"><strong id="selectedAccountName"><?php echo hideNameGCashStyle($gcash_first_name, $gcash_last_name); ?></strong></p>
                            <p class="text-muted mb-0" id="selectedAccountNumber"><?php echo $gcash_number; ?></p>
                        </div>

                        <div class="qr-container mb-3">
                            <img id="qrCodeImage" src="../gcash_qr/<?php echo $qrCode; ?>" alt="GCash QR Code" class="img-fluid border rounded" style="max-width: 250px;">
                            <div class="mt-2">

                                <a href="../controllers/customer/download-qr.php?path=<?php echo $qrCode; ?>" class="btn btn-outline-primary btn-sm" id="downloadQrLink"><i class="fas fa-download"></i>Download QR Code</a>
                            </div>
                        </div>

                        <div class="payment-instructions bg-warning bg-opacity-10 p-3 rounded text-start">
                            <h6 class="text-warning">Payment Instructions:</h6>
                            <ol class="mb-0">
                                <li>Open your GCash app</li>
                                <li>Tap "Send" or "Pay QR"</li>
                                <li>Scan the QR code above <strong>OR</strong> download and upload it to GCash</li>
                                <li>Enter the payment amount</li>
                                <li>Complete the transaction</li>
                                <li>Take a screenshot of the receipt</li>
                            </ol>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!--
                    <button type="button" class="btn btn-success" id="confirmPaymentBtn" onclick="confirmGcashPayment()">I've Sent the Payment</button>
                        -->
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>



    <script>
        // Updated JavaScript functions
        function payWithGcash() {
            // Show the GCash account selection modal
            const gcashModal = new bootstrap.Modal(document.getElementById('confirmGcashPaymentModal'));
            gcashModal.show();
        }


        function confirmGcashPayment() {
            const gcashId = document.getElementById('confirmPaymentBtn').getAttribute('data-gcash-id');

            // You can add logic here to:
            // 1. Save the payment attempt to database
            // 2. Show upload receipt form
            // 3. Send notification to admin
            // 4. Update order status

            // Hide QR modal
            const qrModal = bootstrap.Modal.getInstance(document.getElementById('gcashQrModal'));
            qrModal.hide();

            // Show success message
            showAlert('Payment confirmation received! Please wait for admin verification.', 'success');

            // Optional: You can make an AJAX call here to save payment info
            // savePaymentAttempt(gcashId);

            console.log('Payment confirmed for GCash ID:', gcashId);
        }

        // Optional: Function to save payment attempt
        function savePaymentAttempt(gcashId) {
            const orderId = localStorage.getItem('orderId');

            const userId = localStorage.getItem('userId');

            const formData = new FormData();
            formData.append('orderId', orderId);

            formData.append('userId', userId);


            fetch('../controllers/customer/paid-delivery.php?method=gcash', {
                    method: 'POST',
                    body: formData
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Order paid successfully!', 'success');
                        localStorage.removeItem('orderId');

                        localStorage.removeItem('orderType');
                        window.location.href = 'delivery.php?msg=Paid successfully using Gcash! Thank you!';
                    } else {
                        console.log(data);
                        showAlert('Error payment: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error payment', 'danger');
                });
        }

        // Add image error handling
        document.addEventListener('DOMContentLoaded', function() {
            const qrImage = document.getElementById('qrCodeImage');
            if (qrImage) {
                qrImage.onerror = function() {
                    this.src = '../images/qr-placeholder.png';
                    this.alt = 'QR Code not available';
                };
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet Routing Machine -->
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script>
        let routeControl = null;
        setTimeout(() => {
            // Initialize the map
            var map = L.map('map').setView([0, 0], 10);

            // Add tile layer
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // Create custom icon
            var customIcon = L.icon({
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                shadowSize: [41, 41]
            });

            // Create variables for marker and circle
            var marker, gracenLocation;

            var gracenIcon = L.icon({
                iconUrl: '../assets/images/logo.png', // Path to your PNG image
                iconSize: [38, 38], // Size of the icon in pixels
                iconAnchor: [19, 19], // Center of the icon (half of iconSize)
                popupAnchor: [0, -19] // Popup opens above the icon
            });

            var lat = window.lat;
            var lng = window.lng;

            console.log(lat, lng);


            if (marker) {
                map.removeLayer(marker);
            }

            if (gracenLocation) {
                map.removeLayer(gracenLocation);
            }

            gracenLocation = L.marker([16.8838330670317, 121.5911486159254], {
                    icon: gracenIcon
                }).addTo(map)
                .bindPopup('Gracen\'s Kainan Location').openPopup();



            marker = L.marker([lat, lng]).addTo(map).bindPopup("Delivery Location").openPopup();

            // Add event listeners for location events
            showRoute(lat, lng);

            function showRoute(latitude, longitude) {
                // Remove existing route if any
                if (routeControl) {
                    map.removeControl(routeControl);
                }
                // Create routing control with instruction panel disabled
                routeControl = L.Routing.control({
                    waypoints: [
                        L.latLng([16.8838330670317, 121.5911486159254]),
                        L.latLng(latitude, longitude)
                    ],
                    routeWhileDragging: false,
                    showAlternatives: false,
                    addWaypoints: false,
                    show: false, // Hide the instruction panel
                    createMarker: function() {
                        return null; // Don't create default markers
                    },
                    lineOptions: {
                        styles: [{
                            color: '#0066cc',
                            weight: 5
                        }]
                    }
                }).addTo(map);
            }

        }, 3000);
    </script>
    <script>
        // If it is set, redirect to menu.php
        setTimeout(() => {
            showAlert('You can pay cash on the Rider ,If you use Gcash make it sure to show proof of payment to Rider, click "i" on top to show again', 'info');
        }, 5000);

        if (localStorage.getItem('tableId')) {
            window.location.href = 'payment.php?info=You already occupied a table, you may now proceed to payment!';
        }
        if (!localStorage.getItem('orderId')) {
            window.location.href = 'delivery.php?warning=Please order first';
        }

        const orderId = localStorage.getItem('orderId');
        const userId = localStorage.getItem('userId');
        const userFirstName = localStorage.getItem('userFirstName');
        const userLastName = localStorage.getItem('userLastName');
        const userEmail = localStorage.getItem('userEmail');
        const userPhone = localStorage.getItem('userPhone');
        const userAddress = localStorage.getItem('userAddress');
        const userLat = localStorage.getItem('userLat');
        const userLong = localStorage.getItem('userLong');
        const is_logged_in = localStorage.getItem('is_logged_in');
        const login_time = localStorage.getItem('login_time');

        function cancelTransaction() {
            const formData1 = new FormData();
            formData1.append('userId', userId);
            formData1.append('orderId', orderId);

            fetch('../controllers/customer/cancel-delivery.php', {
                    method: 'POST',
                    body: formData1
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Transaction cancelled!', 'warning');
                        localStorage.clear();

                        localStorage.setItem('userId', userId);
                        localStorage.setItem('userFirstName', userFirstName);
                        localStorage.setItem('userLastName', userLastName);
                        localStorage.setItem('userEmail', userEmail);
                        localStorage.setItem('userPhone', userPhone);
                        localStorage.setItem('userAddress', userAddress);
                        localStorage.setItem('userLat', userLat);
                        localStorage.setItem('userLong', userLong);
                        localStorage.setItem('is_logged_in', is_logged_in);
                        localStorage.setItem('login_time', login_time);
                        setTimeout(() => {
                            window.location.href = 'delivery.php?warning=Delivery cancelled!';
                        }, 3000);

                    } else {
                        showAlert('Error cancelling transaction: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error cancelling transaction', 'danger');
                });
        }

        setInterval(() => {
            const orderFormData = new FormData();
            orderFormData.append('orderId', orderId);
            fetch('../controllers/customer/get-delivery-status.php', {
                    method: 'POST',
                    body: orderFormData
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.lat = data.userLat;
                        window.lng = data.userLng;
                        document.getElementById('order-number').textContent = data.orderId;
                        document.getElementById('order-status').textContent = data.status;
                        document.getElementById('total-amount').textContent = data.totalAmount;
                        let statusBgColor = '';
                        switch (data.status) {
                            case 'pending':
                                statusBgColor = 'bg-warning';
                                break;
                            case 'confirmed':
                                statusBgColor = 'bg-primary';
                                break;
                            case 'preparing':
                                statusBgColor = 'bg-info';
                                break;
                            case 'ready':
                                statusBgColor = 'bg-success';
                                break;
                            case 'completed':
                                statusBgColor = 'bg-success';
                                break;
                            case 'cancelled':
                                statusBgColor = 'bg-danger';
                                break;
                        }
                        document.getElementById('order-status').className = `badge ${statusBgColor}`;
                        const orderTypeText = (type) => {
                            switch (type) {
                                case 'dine_in':
                                    return `<i class="bi bi-egg-fried me-2"></i>Dine-in`;
                                case 'take_out':
                                    return `<i class="bi bi-bag me-2"></i>Take-out`;
                                case 'delivery':
                                    return `<i class="bi bi-bicycle me-2"></i>Delivery`;
                            }
                        };
                        document.getElementById('order-type').innerHTML = orderTypeText(data.orderType);

                        if (data.status === 'cancelled') {
                            cancelTransaction();
                        }

                        if (data.status === 'ready') {
                            window.riderLat = data.riderLat;
                            window.riderLng = data.riderLng;
                            window.riderId = data.riderId;
                            document.getElementById('rider-name').textContent = 'Rider: ' + data.riderFirstName + ' ' + data.riderLastName;
                            document.getElementById('rider-phone').textContent = 'Rider Phone: ' + data.riderPhone;

                        }

                        if (data.status === 'completed') {
                            showAlert('Ordered Delivered Successfully! Thanks for using our service', 'success');
                            localStorage.clear();

                            localStorage.setItem('userId', userId);
                            localStorage.setItem('userFirstName', userFirstName);
                            localStorage.setItem('userLastName', userLastName);
                            localStorage.setItem('userEmail', userEmail);
                            localStorage.setItem('userPhone', userPhone);
                            localStorage.setItem('userAddress', userAddress);
                            localStorage.setItem('userLat', userLat);
                            localStorage.setItem('userLong', userLong);
                            localStorage.setItem('is_logged_in', is_logged_in);
                            localStorage.setItem('login_time', login_time);
                            setTimeout(() => {
                                window.location.href = 'delivery.php?msg=Thank you for using our service!';
                            }, 3000);

                        }
                    }
                })
        }, 2000);





        // function paidWithMaya
        function payWithMaya() {
            showAlert('Maya payment is not supported yet', 'warning');
        }

        // function paid
        function payWithCash() {
            const orderId = localStorage.getItem('orderId');

            const userId = localStorage.getItem('userId');

            const formData = new FormData();
            formData.append('orderId', orderId);

            formData.append('userId', userId);


            fetch('../controllers/customer/paid-delivery.php?method=cash', {
                    method: 'POST',
                    body: formData
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Order paid successfully!', 'success');
                        localStorage.removeItem('orderId');

                        localStorage.removeItem('orderType');
                        window.location.href = 'delivery.php?msg=Paid successfully using cash! Thank you!';
                    } else {
                        console.log(data);
                        showAlert('Error payment: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error payment', 'danger');
                });
        }
    </script>
</body>

</html>