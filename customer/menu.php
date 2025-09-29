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
    </style>
</head>

<body class="bg-light">

    <!-- Header -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h4 mb-0 text-primary">Gracen's Kainan</h1>
                <div id="cart-badge" class="badge bg-primary rounded-pill" style="display: none;">0</div>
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
                        <input class="form-check-input" type="radio" name="orderType" id="dineIn" value="dine_in" checked>
                        <label class="form-check-label" for="dineIn">
                            <i class="bi bi-house-door me-2"></i>Dine In
                        </label>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="orderType" id="takeOut" value="take_out">
                        <label class="form-check-label" for="takeOut">
                            <i class="bi bi-bag me-2"></i>Take Out
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items Grid -->
        <div class="row" id="menuItemsGrid">
            <?php
            $get_menu = getAllRecords('menu');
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
                                    <h5 class="mb-0">Total Amount:</h5>
                                    <h5 class="mb-0 text-primary">₱<span id="totalAmount">0.00</span></h5>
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

        <!-- Cancel Button -->
        <div class="cancel-button text-center">
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelTransactionModal">
                <i class="bi bi-x-circle me-2"></i>Cancel Transaction
            </button>
        </div>



    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed-bottom bg-white border-top p-2" id="bottom-nav">
        <div class="row text-center">
            <div class="col-4">
                <a href="#" class="text-decoration-none text-primary">
                    <i class="bi bi-house d-block"></i>
                    <small>Home</small>
                </a>
            </div>
            <div class="col-4">
                <a href="delivery.php" class="text-decoration-none text-muted">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
        let cart = [];
        let totalAmount = 0;
        const tableId = localStorage.getItem('tableId');
        const userId = localStorage.getItem('userId');;
        const userFirstName = localStorage.getItem('userFirstName');
        const userLastName = localStorage.getItem('userLastName');
        const userEmail = localStorage.getItem('userEmail');
        const userPhone = localStorage.getItem('userPhone');
        const userAddress = localStorage.getItem('userAddress');
        const userLat = localStorage.getItem('userLat');
        const userLong = localStorage.getItem('userLong');
        const is_logged_in = localStorage.getItem('is_logged_in');
        const login_time = localStorage.getItem('login_time');
        const storeId = localStorage.getItem('storeId');

        function cancelTransaction() {


            const formData1 = new FormData();
            formData1.append('tableId', tableId);
            formData1.append('userId', userId);

            fetch('../controllers/customer/cancel-transaction.php', {
                    method: 'POST',
                    body: formData1
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Transaction cancelled!', 'success');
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
                            window.location.href = 'qr-scan.php?msg=Transaction cancelled!';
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

            cartItems.innerHTML = itemsHtml;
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

        function submitOrder() {
            if (cart.length === 0) {

                showAlert('Your cart is empty!', 'warning');
                return;
            }

            // Get order type
            const orderType = document.querySelector('input[name="orderType"]:checked').value;
            const specialInstructions = document.getElementById('specialInstructions').value;


            if (!tableId || !userId || !storeId) {
                showAlert('Missing required information. Please scan QR code again.', 'warning');
                return;
            }

            // Prepare order data
            const orderData = {
                orderType: orderType,
                totalAmount: totalAmount,
                tableId: tableId,
                userId: userId,
                storeId: storeId,
                specialInstructions: specialInstructions,
                items: cart.map(item => ({
                    itemId: item.itemId,
                    quantity: item.quantity,
                    itemPrice: item.itemPrice
                }))
            };

            // Here you would typically send the data to your server
            console.log('Order Data:', orderData);

            // Example AJAX call (uncomment and modify as needed)

            fetch('../controllers/customer/submit-order.php', {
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
                        window.location.href = 'payment.php?msg=Order placed successfully proceed to payment!';
                    } else {
                        showAlert('Error placing order: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error placing order', 'danger');
                });



        }


        // Check if localStorage items are set

        if (!localStorage.getItem('tableId')) {
            window.location.href = 'qr-scan.php?warning=Please scan the QR Code first';
        }

        if (localStorage.getItem('orderId')) {
            window.location.href = 'payment.php?msg=Order placed successfully proceed to payment!';
        }
    </script>

</body>

</html>