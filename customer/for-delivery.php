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
        <!-- Payment Button Gcash or Maya -->
        <div class="text-center">
            <h1>Payment Options</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmGcashPaymentModal">Gcash</button>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmMayaPaymentModal">Maya</button>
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

    <div class="modal fade" id="confirmGcashPaymentModal" tabindex="-1" aria-labelledby="confirmPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="confirmPaymentModalLabel">Confirm Payment</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Gcash Payment Confirmation!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="payWithGcash()">Confirm</button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script>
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
            var marker, circle;

            var lat = window.lat;
            var lng = window.lng;

            console.log(lat, lng);

            // Function to handle location found
            /*
            function onLocationFound(e) {
                var radius = e.accuracy;
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;

                // Remove existing marker and circle if they exist
                if (marker) {
                    map.removeLayer(marker);
                }
                if (circle) {
                    map.removeLayer(circle);
                }

                // Add marker at the detected location
                marker = L.marker(e.latlng, {
                        icon: customIcon
                    }).addTo(map)
                    .bindPopup(`Your location: (${lat.toFixed(6)}, ${lng.toFixed(6)})<br>Accuracy: ${radius.toFixed(2)} meters`).openPopup();

                // Add circle to show accuracy
                circle = L.circle(e.latlng, radius).addTo(map);

                // Fit the map to the accuracy circle
                map.fitBounds(circle.getBounds());
            } 
            // Function to handle location error
            function onLocationError(e) {
                alert("Location access denied or failed. Please enable location services and try again.");
                console.error(e);
            }
            map.on('locationfound', onLocationFound);
            map.on('locationerror', onLocationError);
            map.locate({
                setView: true,
                maxZoom: 16
            });
            */

            if (marker) {
                map.removeLayer(marker);
            }
            if (circle) {
                map.removeLayer(circle);
            }
            marker = L.marker([lat, lng]).addTo(map).bindPopup("Your Location When You Ordered Is Here").openPopup();

            circle = L.circle([lat, lng], 10).addTo(map);

            map.fitBounds(circle.getBounds());

            // Add event listeners for location events

        }, 3000);
    </script>
    <script>
        // If it is set, redirect to menu.php
        setTimeout(() => {
            showAlert('You can pay cash on the delivery Rider if you dont want to use Maya or Gcash', 'info');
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
                            showAlert('TOrdered Delivered Successfully! Thanks for using our service', 'success');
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



        // function paidWithGcash
        function payWithGcash() {
            showAlert('Gcash payment is not supported yet', 'warning');
        }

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


            fetch('../controllers/customer/finish-delivery.php', {
                    method: 'POST',
                    body: formData
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Order placed successfully!', 'success');
                        localStorage.removeItem('orderId');

                        localStorage.removeItem('orderType');
                        window.location.href = 'delivery.php?msg=Order placed and paid successfully! Thank you!';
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