<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rider App - Gracen's Kainan</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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

    <style>
        /* Header Styles */
        .sticky-top {
            z-index: 1050;
        }

        .badge {
            font-size: 0.7rem;
        }

        /* Main Container */
        .main-container {
            padding: 10px;
        }

        /* Mobile-First Card Design */
        .card {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            border: none;
            border-radius: 12px;
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            padding: 12px 16px;
        }

        .card-body {
            padding: 16px;
        }

        /* Map Container - Full Width on Mobile */
        .map-container {
            position: relative;
        }

        #map {
            height: 300px;
            width: 100%;
            border-radius: 8px;
            z-index: 1;
        }

        /* Customer List - Horizontal Scroll on Mobile */
        .customer-section {
            margin-bottom: 15px;
        }

        .customer-list {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 10px 0;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .customer-list::-webkit-scrollbar {
            display: none;
        }

        .customer-item {
            min-width: 250px;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 12px;
            border: 1px solid #dee2e6;
            background: white;
            padding: 12px;
            text-decoration: none;
            color: inherit;
            flex-shrink: 0;
        }

        .customer-item:hover {
            background-color: #f0f8ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            color: inherit;
            text-decoration: none;
        }

        .customer-item.selected {
            background-color: #e3f2fd !important;
            border: 2px solid #2196F3;
            transform: translateY(-2px);
        }

        /* Controls Section */
        .controls-section {
            position: sticky;
            top: 80px;
            z-index: 100;
            background: white;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .btn-primary {
            background: linear-gradient(to right, #2193b0, #6dd5ed);
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
        }

        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(to right, #1c7f99, #57c0db);
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            border-radius: 8px;
            padding: 12px 20px;
            width: 100%;
        }

        /* Status Card - Compact Design */
        .status-card {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
            color: white;
            text-align: center;
        }

        .gps-status {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
            font-size: 0.9rem;
        }

        .gps-active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .gps-inactive {
            background-color: rgba(220, 53, 69, 0.8);
            color: white;
        }

        .distance-badge {
            background: linear-gradient(to right, #ff9966, #ff5e62);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Route Info */
        #routeInfo {
            background: rgba(33, 147, 176, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
        }



        /* Responsive adjustments */
        @media (min-width: 768px) {
            body {
                padding-bottom: 20px;
                padding-top: 20px;
            }

            .main-container {
                padding: 20px;
            }

            #map {
                height: 500px;
            }

            .customer-list {
                display: block;
                overflow-y: auto;
                max-height: 300px;
            }

            .customer-item {
                min-width: auto;
                margin-bottom: 8px;
            }

            .controls-section {
                position: relative;
                top: auto;
            }

            .sticky-top,
            #bottom-nav {
                display: none;
            }

            .header {
                display: block;
                background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
                color: white;
                padding: 20px 0;
                border-radius: 10px;
                margin-bottom: 25px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }
        }

        @media (max-width: 576px) {
            .main-container {
                padding: 8px;
            }

            .card-body {
                padding: 12px;
            }

            #map {
                height: 65vh;
            }

            .customer-item {
                min-width: 220px;
            }
        }

        /* Hidden on mobile, shown on desktop */
        .header {
            display: none;
        }

        .instructions {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #6a11cb;
        }

        /* Customer item content styling */
        .customer-name {
            font-weight: 600;
            margin-bottom: 4px;
            color: #333;
        }

        .customer-address {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0;
        }

        /* Loading indicator */
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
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

        <!-- Status Card -->
        <div class="card status-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <h6 class="card-title mb-1">GPS Status</h6>
                    </div>
                    <div class="col-2">
                        <div id="gpsStatus" class="gps-status gps-inactive">Inactive</div>
                    </div>
                    <div class="col-6 text-end">
                        <i class="bi bi-geo-alt-fill" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <p class="mt-2 mb-0 small" id="currentLocation">Waiting for GPS...</p>
            </div>
        </div>

        <!-- Map Section -->
        <div class="card border-primary map-container">
            <div class="card-header text-primary bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-map me-2"></i>Delivery Map</h6>
                <div id="routeInfo" class="text-muted small" style="display: none;">
                    <span id="distance"></span> • <span id="duration"></span>
                </div>
            </div>
            <div class="card-body p-2">
                <div id="map"></div>
            </div>
        </div>

        <!-- Customers Section -->
        <div class="card customer-section border-info">
            <div class="card-header text-info bg-light">
                <h6 class="mb-0"><i class="bi bi-people-fill me-2"></i>Customers</h6>
            </div>
            <div class="card-body">
                <div class="customer-list">
                    <?php foreach ($get_delivery as $delivery) : ?>
                        <?php $customer = getRecord('user', "userId = '" . $delivery['userId'] . "'"); ?>
                        <a href="#" class="customer-item" data-id="<?= $delivery['deliveryId'] ?>">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="customer-name"><?= $delivery['deliveryId'] ?>. <?= $customer['userFirstName'] . ' ' . $customer['userLastName'] ?></div>
                                <!--span class="distance-badge">2.5 km</!--span-->
                            </div>
                            <p class="customer-address"><i class="bi bi-geo-alt-fill me-1"></i><?= $customer['userAddress'] ?></p>

                        </a>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <!-- Controls Section -->
        <div class="card controls-section border-primary">
            <div class="card-header text-primary bg-light">
                <h6 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Controls</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label small">Select Destination:</label>
                        <select id="customerSelect" class="form-select">
                            <option value="">-- Choose a customer --</option>
                            <?php foreach ($get_delivery as $delivery) : ?>
                                <?php $customer = getRecord('user', "userId = '" . $delivery['userId'] . "'"); ?>
                                <option value="<?= $delivery['deliveryId'] ?>"><?= $delivery['deliveryId'] ?>. <?= $customer['userAddress'] ?> (<?= $customer['userFirstName'] . ' ' . $customer['userLastName'] ?>)</option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="col-6">
                        <button id="startNavigation" class="btn btn-primary" disabled>
                            <i class="bi bi-navigation me-1"></i>Navigate
                        </button>
                    </div>
                    <div class="col-6">
                        <button id="clearRoute" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>





        <div class="instructions d-md-block d-none">
            <h6>How to use this app:</h6>
            <ol class="small">
                <li>Allow location access when prompted</li>
                <li>Select a customer destination from the list or dropdown</li>
                <li>Click "Navigate" to see the route</li>
                <li>Move around to see your position update in real-time</li>
                <li>Use "Clear" to remove the current navigation</li>
            </ol>
            <p class="mb-0 small"><strong>Note:</strong> For best results, use on a mobile device with GPS enabled.</p>
        </div>

    </main>



    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="dashboard.php" class="text-decoration-none text-muted">
                    <i class="bi bi-speedometer d-block"></i>
                    <small>Dashboard</small>
                </a>
            </div>
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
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
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet Routing Machine -->
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

    <script>
        const riderId = localStorage.getItem('riderId');

        // Initialize map centered on San Mateo, Isabela
        const map = L.map('map').setView([16.8793, 121.5870], 14);

        // Add tile layer (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Customer locations in San Mateo, Isabela
        // Use let instead of const since you're reassigning
        let customers = {};

        fetch("../controllers/rider/get-customers.php?riderId=" + riderId)
            .then(response => response.json())
            .then(data => {

                customers = data.customers;

                console.log(customers);

                // Initialize the map
                initMap();

                // Start GPS when page loads
                startGPS();

                // Setup event listeners
                setupEventListeners();


            })
            .catch(error => console.error('Fetch error:', error));

        /*
                 const customers = {

                    1: {
                        name: "San Mateo Municipal Hall",
                        address: "Rizal Street, San Mateo, Isabela",
                        coords: [16.8820, 121.5890]
                    },
                    2: {
                        name: "San Mateo Public Market",
                        address: "Market Road, San Mateo, Isabela",
                        coords: [16.8775, 121.5920]
                    },
                    3: {
                        name: "Isabela State University",
                        address: "San Mateo Campus, Isabela",
                        coords: [16.8720, 121.5800]
                    }
                };
                */

        // Map markers and layers
        let riderMarker, customerMarkers = {},
            routeControl;
        let selectedCustomerId = null;
        let watchId = null;
        let currentLocation = null;

        // Custom rider icon
        const riderIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        // Initialize map with markers
        function initMap() {
            // Add customer markers
            for (const id in customers) {
                const customer = customers[id];
                customerMarkers[id] = L.marker(customer.coords)
                    .addTo(map)
                    .bindPopup(`<b>${customer.name}</b><br>${customer.address}`)
                    .on('click', () => {
                        document.getElementById('customerSelect').value = id;
                        selectCustomer(parseInt(id));
                    });
            }

            // Add a circle to show the central area
            /*
            L.circle([16.8793, 121.5870], {
                color: 'blue',
                fillColor: '#0388fc',
                fillOpacity: 0.1,
                radius: 500
            }).addTo(map).bindPopup("Central San Mateo");
            */
        }

        // Start watching GPS position
        function startGPS() {
            if ("geolocation" in navigator) {
                // Update status
                document.getElementById('gpsStatus').textContent = "Active";
                document.getElementById('gpsStatus').className = "gps-status gps-active";

                // Get current position first
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        updateLocation(position);
                    },
                    (error) => {
                        console.error("Error getting location:", error);
                        document.getElementById('currentLocation').textContent = "Error getting location: " + error.message;
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );

                // Watch for position changes
                watchId = navigator.geolocation.watchPosition(
                    (position) => {
                        updateLocation(position);
                    },
                    (error) => {
                        console.error("Error watching location:", error);
                        document.getElementById('currentLocation').textContent = "Error watching location: " + error.message;
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                document.getElementById('currentLocation').textContent = "Geolocation is not supported by this browser.";
            }
        }

        // Update location on the map
        function updateLocation(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            currentLocation = [lat, lng];

            // Format coordinates for display
            const latDisplay = lat.toFixed(6);
            const lngDisplay = lng.toFixed(6);
            document.getElementById('currentLocation').textContent = `Lat: ${latDisplay}, Lng: ${lngDisplay}`;

            // Update or create rider marker
            if (riderMarker) {
                riderMarker.setLatLng([lat, lng]);
            } else {
                riderMarker = L.marker([lat, lng], {
                        icon: riderIcon,
                        className: 'rider-marker'
                    })
                    .addTo(map)
                    .bindPopup('Your Location')
                    .openPopup();

                // Center map on rider's location
                map.setView([lat, lng], 15);
            }

            // If a customer is selected, update the route
            if (selectedCustomerId && currentLocation) {
                updateRoute();
            }
        }

        // Calculate and display route to customer
        // Calculate and display route to customer
        function updateRoute() {
            // Remove existing route if any
            if (routeControl) {
                map.removeControl(routeControl);
            }

            const customer = customers[selectedCustomerId];

            // Create routing control with instruction panel disabled
            routeControl = L.Routing.control({
                waypoints: [
                    L.latLng(currentLocation[0], currentLocation[1]),
                    L.latLng(customer.coords[0], customer.coords[1])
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

            // Show route info when it's ready
            routeControl.on('routesfound', function(e) {
                const routes = e.routes;
                if (routes && routes.length > 0) {
                    const route = routes[0];
                    const distance = (route.summary.totalDistance / 1000).toFixed(1);
                    const duration = Math.ceil(route.summary.totalTime / 60);

                    // Safely update DOM elements with null checks
                    const distanceElement = document.getElementById('distance');
                    const durationElement = document.getElementById('duration');
                    const routeInfoElement = document.getElementById('routeInfo');

                    if (distanceElement) {
                        distanceElement.textContent = `${distance} km`;
                    }
                    if (durationElement) {
                        durationElement.textContent = `${duration} mins`;
                    }
                    if (routeInfoElement) {
                        routeInfoElement.style.display = 'block';
                    }

                    // Update distance badge with null check
                    const distanceBadge = document.querySelector(`.customer-item[data-id="${selectedCustomerId}"] .distance-badge`);
                    if (distanceBadge) {
                        distanceBadge.textContent = `${distance} km`;
                    }
                }
            });

            // Handle routing errors
            routeControl.on('routingerror', function(e) {
                console.error('Routing error:', e);
                alert('Could not find route to destination. Please try again.');
            });
        }
        // Select a customer
        function selectCustomer(customerId) {
            selectedCustomerId = customerId;
            document.getElementById('startNavigation').disabled = false;

            // Highlight selected customer in the list
            document.querySelectorAll('.customer-item').forEach(item => {
                if (parseInt(item.dataset.id) === customerId) {
                    item.classList.add('selected');
                } else {
                    item.classList.remove('selected');
                }
            });

            // If we have current location, show route
            if (currentLocation) {
                updateRoute();
            }
        }

        // Clear the current route
        function clearRoute() {
            // Remove route
            if (routeControl) {
                map.removeControl(routeControl);
                routeControl = null;
            }

            // Clear selection
            selectedCustomerId = null;
            document.getElementById('customerSelect').value = '';
            document.getElementById('startNavigation').disabled = true;
            document.getElementById('routeInfo').style.display = 'none';

            // Remove highlights from customer list
            document.querySelectorAll('.customer-item').forEach(item => {
                item.classList.remove('selected');
            });
        }

        // Setup event listeners
        function setupEventListeners() {
            // Event listeners
            document.getElementById('customerSelect').addEventListener('change', function() {
                const customerId = parseInt(this.value);
                if (customerId) {
                    selectCustomer(customerId);
                } else {
                    clearRoute();
                }
            });

            document.getElementById('startNavigation').addEventListener('click', function() {
                if (selectedCustomerId && currentLocation) {
                    updateRoute();
                }
            });

            document.getElementById('clearRoute').addEventListener('click', clearRoute);

            // Customer list item clicks
            document.querySelectorAll('.customer-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const customerId = parseInt(this.dataset.id);
                    document.getElementById('customerSelect').value = customerId;
                    selectCustomer(customerId);
                });
            });

        }
    </script>
</body>

</html>