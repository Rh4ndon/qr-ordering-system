<?php
include '../controllers/sessions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracen's Kainan - Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body {
            padding-bottom: 60px;
        }

        #bottom-nav {
            z-index: 1030;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #dee2e6;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .quantity-btn:hover {
            background: #f8f9fa;
        }

        .cart-section {
            background: white;
            border-top: 2px solid #dee2e6;
            margin-top: 2rem;
            padding: 1rem 0;
        }

        .cart-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            background: white;
        }

        .order-type-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .menu-item-card {
            transition: transform 0.2s;
        }

        .menu-item-card:hover {
            transform: translateY(-2px);
        }

        #userMap {
            height: 200px;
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
                <h1 class="h4 mb-0 text-primary">Gracen's Kainan</h1>
                <div id="cart-badge" class="badge bg-primary rounded-pill" style="display: none;">0</div>
                <i class="bi bi-info-circle text-primary" onclick="showAlert('Shipping fee around 15km is free but more than 15km will have a shipping fee at ₱20 per km', 'info')"></i>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="container py-3" id="main-content">

        <!-- Order Type Selection -->
        <div class="order-type-section">
            <h5 class="mb-3">Order Type</h5>
            <div class="row">
                <div class="col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="orderType" id="dineIn" value="delivery" checked>
                        <label class="form-check-label" for="dineIn">
                            <i class="bi bi-bicycle me-2"></i>Delivery
                        </label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label class="form-label">Location on Map</label>
                        <p class="form-text">Please select your location on the map or use your device's location.</p>
                        <p class="form-text mb-0"><strong>Distance from store:</strong> <span id="distance"></span></p>
                        <p class="form-text mt-0"><strong>Additional Fee:</strong> ₱ <span id="additionalFee"></span></p>
                        <div id="userMap"></div>
                        <input type="hidden" id="userLat">
                        <input type="hidden" id="userLong">
                        <button class="btn btn-primary w-100 mt-2" onclick="getLocation()"><i class="bi bi-geo-alt me-1"></i>Use Device Location</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items Grid -->
        <div class="row" id="menuItemsGrid">
            <?php
            $get_menu = getAllRecords('menu');
            $menu = getRecord('menu', "isAvailable = '1' ORDER BY itemName ASC LIMIT 1");
            foreach ($get_menu as $menu) {
                $menu_id = $menu['itemId'];
                $menu_name = $menu['itemName'];
                $menu_category = $menu['category'];
                $menu_price = $menu['itemPrice'];
                $menu_status = $menu['isAvailable'];
                $menu_description = $menu['itemDescription'];
                $menu_image = $menu['imageUrl'];
            ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card menu-item-card">
                        <?php if (!empty($menu_image)): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($menu_image); ?>" alt="<?php echo htmlspecialchars($menu_name); ?>" class="card-img-top" style="object-fit:cover; height:200px; width:100%;">
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0"><?php echo $menu_name; ?></h5>
                                <span class="badge bg-<?php echo ($menu_status == '1') ? 'success' : 'secondary'; ?> status-badge">
                                    <?php echo ($menu_status == '1') ? 'Available' : 'Unavailable'; ?></span>
                            </div>
                            <?php
                            $category_map = [
                                'main_course' => ['label' => 'Main Course', 'badge' => 'primary'],
                                'appetizer'   => ['label' => 'Appetizer',   'badge' => 'success'],
                                'dessert'     => ['label' => 'Dessert',     'badge' => 'warning'],
                                'beverage'    => ['label' => 'Beverage',    'badge' => 'info'],
                                'breakfast'   => ['label' => 'Breakfast',   'badge' => 'secondary'],
                            ];
                            $cat = isset($category_map[$menu_category]) ? $category_map[$menu_category] : ['label' => ucfirst($menu_category), 'badge' => 'dark'];
                            ?>
                            <span class="badge bg-<?php echo $cat['badge']; ?> category-badge"><?php echo $cat['label']; ?></span>
                            <?php
                            $description_list = explode(',', $menu_description);
                            if (count($description_list) > 1) {
                            ?>
                                <p class="card-text text-muted mt-2">Add Ons:</p>
                                <ul class="ml-3">
                                    <?php
                                    foreach ($description_list as $list_item) {
                                    ?>
                                        <li><?php echo $list_item; ?></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            <?php
                            } else {
                            ?>
                                <p class="card-text text-muted mt-2"><?php echo $menu_description; ?></p>
                            <?php
                            }
                            ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-primary mb-0">₱<?php echo $menu_price; ?></h6>
                                </div>
                                <div class="quantity-controls">
                                    <button class="quantity-btn" onclick="decreaseQuantity('<?php echo $menu_id; ?>')" <?php echo ($menu_status != '1') ? 'disabled' : ''; ?>>
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <span id="qty-<?php echo $menu_id; ?>" class="mx-2">0</span>
                                    <button class="quantity-btn" onclick="increaseQuantity('<?php echo $menu_id; ?>', '<?php echo $menu_name; ?>', <?php echo $menu_price; ?>)" <?php echo ($menu_status != '1') ? 'disabled' : ''; ?>>
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <?php if ($menu_status == '1'): ?>
                                <button class="btn btn-primary btn-sm w-100 mt-2" onclick="addToCart('<?php echo $menu_id; ?>', '<?php echo $menu_name; ?>', <?php echo $menu_price; ?>)">
                                    <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm w-100 mt-2" disabled>
                                    <i class="bi bi-x-circle me-1"></i>Unavailable
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Cart Section -->
        <div class="cart-section" id="cartSection" style="display: none;">
            <div class="container">
                <h4 class="mb-3">
                    <i class="bi bi-cart3 me-2"></i>Your Order
                    <span class="badge bg-primary ms-2" id="cartItemCount">0</span>
                </h4>

                <div id="cartItems">
                    <!-- Cart items will be populated here -->
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="specialInstructions" class="form-label">Special Instructions</label>
                                    <textarea class="form-control" id="specialInstructions" rows="2" placeholder="Any special requests or instructions..."></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Delivery Fee:</h5>
                                    <h5 class="mb-0 text-primary">₱<span id="deliveryAmount">0.00</span> </h5>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Item Amount:</h5>
                                    <h5 class="mb-0 text-primary">₱<span id="itemAmount">0.00</span> </h5>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Total Amount:</h5>
                                    <h5 class="mb-0 text-primary">₱<span id="totalAmount">0.00</span> </h5>
                                </div>

                                <div class="d-grid gap-2">
                                    <button class="btn btn-success btn-lg" onclick="submitOrder()">
                                        <i class="bi bi-check-circle me-2"></i>Place Order
                                    </button>
                                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmClearCartModal">
                                        <i class="bi bi-trash me-2"></i>Clear Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>





    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="qr-scan.php" class="text-decoration-none text-muted">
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
            <!--div class="col-4">
                <a href="#cartSection" class="text-decoration-none text-muted">
                    <i class="bi bi-cart d-block"></i>
                    <small>Cart</small>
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

    <!-- Clear Cart Modal -->
    <div class="modal fade" id="confirmClearCartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Clear Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to clear the cart?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button onclick="clearCart()" data-bs-dismiss="modal" class="btn btn-primary">Yes</button>
                </div>

            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Leaflet Routing Machine -->
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
        setTimeout(() => {
            showAlert('Shipping fee around 15km is free but more than 15km will have a shipping fee at ₱20 per km, click "i" on top to show again', 'info');
        }, 5000);
        // Gracen's Kainan, 16.8838330670317, 121.5911486159254
        localStorage.setItem('storeId', <?php echo $menu['storeId']; ?>);

        let cart = [];
        let totalAmount = 0;

        let routeControl = null;



        function increaseQuantity(itemId) {
            const qtyElement = document.getElementById(`qty-${itemId}`);
            let currentQty = parseInt(qtyElement.textContent);
            qtyElement.textContent = currentQty + 1;
        }

        function decreaseQuantity(itemId) {
            const qtyElement = document.getElementById(`qty-${itemId}`);
            let currentQty = parseInt(qtyElement.textContent);
            if (currentQty > 0) {
                qtyElement.textContent = currentQty - 1;
            }
        }

        function addToCart(itemId, itemName, itemPrice) {
            const quantity = parseInt(document.getElementById(`qty-${itemId}`).textContent);

            if (quantity <= 0) {
                showAlert('Please select quantity first', 'warning');
                return;
            }

            // Check if item already exists in cart
            const existingItemIndex = cart.findIndex(item => item.itemId === itemId);

            if (existingItemIndex !== -1) {
                // Update existing item
                cart[existingItemIndex].quantity += quantity;
            } else {
                // Add new item
                cart.push({
                    itemId: itemId,
                    itemName: itemName,
                    itemPrice: itemPrice,
                    quantity: quantity
                });
            }

            // Reset quantity display
            document.getElementById(`qty-${itemId}`).textContent = '0';

            updateCartDisplay();
            showAlert('Item added to cart!', 'success');
        }

        function updateCartDisplay() {
            const cartSection = document.getElementById('cartSection');
            const cartItems = document.getElementById('cartItems');
            const cartBadge = document.getElementById('cart-badge');
            const cartItemCount = document.getElementById('cartItemCount');
            const additionalFee = document.getElementById('additionalFee');




            if (cart.length === 0) {
                cartSection.style.display = 'none';
                cartBadge.style.display = 'none';
                return;
            }

            cartSection.style.display = 'block';
            cartBadge.style.display = 'inline';

            let itemsHtml = '';
            totalAmount = 0;
            let totalItems = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.itemPrice * item.quantity;
                totalAmount += itemTotal;
                totalItems += item.quantity;

                itemsHtml += `
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <h6 class="mb-1">${item.itemName}</h6>
                                <small class="text-muted">₱${item.itemPrice} each</small>
                            </div>
                            <div class="col-3">
                                <div class="quantity-controls justify-content-center">
                                    <button class="quantity-btn" onclick="updateCartQuantity(${index}, -1)">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <span class="mx-2">${item.quantity}</span>
                                    <button class="quantity-btn" onclick="updateCartQuantity(${index}, 1)">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-2">
                                <strong>₱${itemTotal.toFixed(2)}</strong>
                            </div>
                            <div class="col-1">
                                <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            if (additionalFee.textContent === '') {
                showAlert('Please select a delivery location first or use your current location.', 'warning');
                throw new Error('Please select a delivery location first or use your current location.');
            }


            cartItems.innerHTML = itemsHtml;
            document.getElementById('deliveryAmount').textContent = additionalFee.textContent;
            document.getElementById('itemAmount').textContent = totalAmount.toFixed(2);
            totalAmount = totalAmount + parseFloat(additionalFee.textContent);
            document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
            cartBadge.textContent = totalItems;
            cartItemCount.textContent = cart.length;
        }

        function updateCartQuantity(index, change) {
            cart[index].quantity += change;

            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }

            updateCartDisplay();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartDisplay();
        }

        function clearCart() {
            cart = [];
            totalAmount = 0;
            updateCartDisplay();
            showAlert('Cart cleared!', 'success');
        }

        // Initialize map
        var map = L.map('userMap').setView([16.8838330670317, 121.5911486159254], 15); // Default to Gracen's location

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var marker;

        var gracenLocation;

        var gracenIcon = L.icon({
            iconUrl: '../assets/images/logo.png', // Path to your PNG image
            iconSize: [38, 38], // Size of the icon in pixels
            iconAnchor: [19, 19], // Center of the icon (half of iconSize)
            popupAnchor: [0, -19] // Popup opens above the icon
        });

        gracenLocation = L.marker([16.8838330670317, 121.5911486159254], {
                icon: gracenIcon
            }).addTo(map)
            .bindPopup('Gracen\'s Kainan Location').openPopup();

        map.on('click', function(e) {
            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker(e.latlng).addTo(map)
                .bindPopup('Delivery Location').openPopup();

            console.log(e.latlng.lat, e.latlng.lng)

            document.getElementById('userLat').value = e.latlng.lat;
            document.getElementById('userLong').value = e.latlng.lng;

            showRoute(e.latlng.lat, e.latlng.lng);
        });

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                showAlert("Geolocation is not supported by this browser.", 'danger');
            }
        }

        function showPosition(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            //make latitude and longitude global
            document.getElementById('userLat').value = latitude;
            document.getElementById('userLong').value = longitude;
            console.log("Latitude:", latitude);
            console.log("Longitude:", longitude);

            // Update location on the map
            map.setView([latitude, longitude], 15);

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([latitude, longitude]).addTo(map)
                .bindPopup('Delivery Location').openPopup();

            showRoute(latitude, longitude);

        }

        function showError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    showAlert("User denied the request for Geolocation.", 'danger');
                    break;
                case error.POSITION_UNAVAILABLE:
                    showAlert("Location information is unavailable.", 'danger');
                    break;
                case error.TIMEOUT:
                    showAlert("The request to get user location timed out.", 'danger');
                    break;
                case error.UNKNOWN_ERROR:
                    showAlert("An unknown error occurred.", 'danger');
                    break;
            }
        }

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
                    const additionalFee = document.getElementById('additionalFee');

                    if (distanceElement) {
                        distanceElement.textContent = `${distance} km`;
                    }
                    if (durationElement) {
                        durationElement.textContent = `${duration} mins`;
                    }
                    if (routeInfoElement) {
                        routeInfoElement.style.display = 'block';
                    }
                    if (additionalFee) {
                        // Calculate distance if > 15km
                        if (distance > 15) {
                            payable_distance = distance - 15;
                            additional_fee = payable_distance * 20;
                            additionalFee.textContent = additional_fee.toFixed(2);
                        } else {
                            additionalFee.textContent = 0;
                        }
                    }


                }
            });


        }

        function submitOrder() {
            if (cart.length === 0) {

                showAlert('Your cart is empty!', 'warning');
                return;
            }

            // Get order type
            const orderType = document.querySelector('input[name="orderType"]:checked').value;
            const specialInstructions = document.getElementById('specialInstructions').value;
            const userLat = document.getElementById('userLat').value;
            const userLong = document.getElementById('userLong').value;
            // Get from localStorage
            const userId = localStorage.getItem('userId');
            const storeId = localStorage.getItem('storeId');

            if (!userId || !storeId) {
                showAlert('Missing required information. Please scan QR code again.', 'warning');
                return;
            }

            if (!userLat || !userLong) {
                showAlert('Please select a delivery location or use your current location.', 'warning');
                return;
            }


            // Prepare order data
            const orderData = {
                orderType: orderType,
                totalAmount: totalAmount,
                userId: userId,
                storeId: storeId,
                specialInstructions: specialInstructions,
                userLat: userLat,
                userLong: userLong,
                items: cart.map(item => ({
                    itemId: item.itemId,
                    quantity: item.quantity,
                    itemPrice: item.itemPrice
                }))
            };

            // Here you would typically send the data to your server
            console.log('Order Data:', orderData);

            // Example AJAX call (uncomment and modify as needed)

            fetch('../controllers/customer/submit-delivery.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(orderData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Order placed successfully!', 'success');
                        clearCart();
                        localStorage.setItem('orderId', data.orderId);
                        localStorage.setItem('orderType', 'delivery');
                        window.location.href = 'for-delivery.php?msg=Order placed successfully wait for rider!';
                    } else {
                        showAlert('Error placing order: ' + data.message, 'danger');
                        console.log(data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error placing order', 'danger');
                });



        }


        // Check if localStorage items are set
        if (localStorage.getItem('orderId')) {
            window.location.href = 'for-delivery.php?msg=Order placed successfully wait for rider!';
        }
    </script>

</body>

</html>