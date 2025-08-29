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
                            <a class="nav-link active text-white" href="#">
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
                    <h1 class="h2">Menu Management</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="bi bi-plus-circle me-1"></i> Add New Item
                        </button>
                    </div>
                </div>

                <!-- Filters and Search -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search menu items..." id="searchInput">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="main_course">Main Course</option>
                            <option value="appetizer">Appetizer</option>
                            <option value="dessert">Dessert</option>
                            <option value="beverage">Beverage</option>
                            <option value="breakfast">Breakfast</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="available">Available</option>
                            <option value="unavailable">Unavailable</option>
                        </select>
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
                        $menu_cost = $menu['itemCost'];
                        $menu_status = $menu['isAvailable'];
                        $menu_description = $menu['itemDescription'];
                        $menu_image = $menu['imageUrl'];


                    ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card menu-item-card">
                                <?php if (!empty($menu_image)): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($menu_image); ?>" alt="<?php echo htmlspecialchars($menu_name); ?>" class="card-img-top" style="object-fit:cover; height:250px; width:100%;">
                                <?php endif; ?>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo $menu_name; ?></h5>
                                        <span class="badge bg-<?php echo ($menu_status == '1') ? 'success' : 'secondary'; ?> status-badge">
                                            <?php echo ($menu_status == '1') ? 'Available' : 'Unavailable'; ?></span>
                                    </div>
                                    <?php
                                    // Map category value to display name and badge color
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
                                    <p class="card-text text-muted mt-2"><?php echo $menu_description; ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-primary mb-0">₱<?php echo $menu_price; ?></h6>
                                            <small class="text-muted">Cost: ₱<?php echo $menu_cost; ?></small>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editItemModal<?php echo $menu_id; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" data-bs-toggle="modal" data-bs-target="#deleteItemModal<?php echo $menu_id; ?>" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>




                </div>


            </main>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Menu Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addItemForm" action="../controllers/admin/admin_add_item.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Item Name</label>
                                <input type="text" name="itemName" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="main_course">Main Course</option>
                                    <option value="appetizer">Appetizer</option>
                                    <option value="dessert">Dessert</option>
                                    <option value="beverage">Beverage</option>
                                    <option value="breakfast">Breakfast</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="itemDescription" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Sale Price (₱)</label>
                                <input name="itemPrice" type="number" class="form-control" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Cost Price (₱)</label>
                                <input name="itemCost" type="number" class="form-control" step="0.01" min="0" required>
                            </div>

                        </div>
                        <div class="mb-3">
                            <label class="form-label">Item Image</label>
                            <input name="imageUrl" type="file" class="form-control" accept="image/*">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input name="isAvailable" type="hidden" value="0">
                            <input class="form-check-input" name="isAvailable" type="checkbox" id="availableSwitch" value="1" checked>
                            <label class="form-check-label" for="availableSwitch">Available for ordering</label>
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
    foreach ($get_menu as $menu) {
        $menu_id = $menu['itemId'];
        $menu_name = $menu['itemName'];
        $menu_category = $menu['category'];
        $menu_price = $menu['itemPrice'];
        $menu_cost = $menu['itemCost'];
        $menu_status = $menu['isAvailable'];
        $menu_description = $menu['itemDescription'];
        $menu_image = $menu['imageUrl'];


    ?>
        <!-- Delete Item Modal -->
        <div class="modal fade" id="deleteItemModal<?php echo $menu_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Menu Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this menu item?</p>
                        <p><strong>Name: <?php echo $menu_name; ?></strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="../controllers/admin/admin_delete_item.php?deleteId=<?php echo $menu_id; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div class="modal fade" id="editItemModal<?php echo $menu_id; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Menu Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editItemForm" action="../controllers/admin/admin_edit_item.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Item Name</label>
                                    <input type="text" name="editItemName" class="form-control" value="<?php echo $menu_name; ?>" required>
                                    <input type="hidden" name="editItemId" value="<?php echo $menu_id; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="editCategory" class="form-select" required>
                                        <option value="main_course" <?php echo ($menu_category == 'main_course') ? 'selected' : ''; ?>>Main Course</option>
                                        <option value="appetizer" <?php echo ($menu_category == 'appetizer') ? 'selected' : ''; ?>>Appetizer</option>
                                        <option value="dessert" <?php echo ($menu_category == 'dessert') ? 'selected' : ''; ?>>Dessert</option>
                                        <option value="beverage" <?php echo ($menu_category == 'beverage') ? 'selected' : ''; ?>>Beverage</option>
                                        <option value="breakfast" <?php echo ($menu_category == 'breakfast') ? 'selected' : ''; ?>>Breakfast</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="editDescription" rows="3"><?php echo $menu_description; ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Sale Price (₱)</label>
                                    <input type="number" name="editSalePrice" class="form-control" value="<?php echo $menu_price; ?>" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Cost Price (₱)</label>
                                    <input type="number" name="editCostPrice" class="form-control" value="<?php echo $menu_cost; ?>" step="0.01" min="0" required>
                                </div>

                            </div>
                            <div class="mb-3">
                                <label class="form-label">Item Image</label>
                                <input type="file" name="editItemImage" class="form-control" accept="image/*">
                                <label class="form-label">Current Image</label><br>
                                <img src="../uploads/<?php echo $menu_image; ?>" alt="" class="img-fluid" style="height: 150px;">
                            </div>
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="editAvailableSwitch" value="0">
                                <input class="form-check-input" name="editAvailableSwitch" value="1" type="checkbox" id="editAvailableSwitch" <?php echo ($menu_status == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="editAvailableSwitch">Available for ordering</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="editItem" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/show-alert.js"></script>
    <script>
        // Filter menu items
        document.addEventListener('DOMContentLoaded', function() {
            const categoryFilter = document.getElementById('categoryFilter');
            const statusFilter = document.getElementById('statusFilter');
            const menuItemsGrid = document.getElementById('menuItemsGrid');
            const searchInput = document.getElementById('searchInput');

            function filterMenuItems() {
                const category = categoryFilter.value;
                const status = statusFilter.value;
                const searchValue = searchInput.value.toLowerCase();

                const cards = menuItemsGrid.querySelectorAll('.menu-item-card');

                cards.forEach(card => {
                    const cardCategory = card.querySelector('.category-badge')?.textContent.trim().toLowerCase() || '';
                    const cardStatus = card.querySelector('.status-badge')?.textContent.trim().toLowerCase() || '';
                    const cardTitle = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                    const cardDesc = card.querySelector('.card-text')?.textContent.toLowerCase() || '';

                    // Map display category to value
                    let cardCategoryValue = '';
                    if (cardCategory === 'main course') cardCategoryValue = 'main_course';
                    else if (cardCategory === 'appetizer') cardCategoryValue = 'appetizer';
                    else if (cardCategory === 'dessert') cardCategoryValue = 'dessert';
                    else if (cardCategory === 'beverage') cardCategoryValue = 'beverage';
                    else if (cardCategory === 'breakfast') cardCategoryValue = 'breakfast';

                    let cardStatusValue = '';
                    if (cardStatus === 'available') cardStatusValue = 'available';
                    else if (cardStatus === 'unavailable') cardStatusValue = 'unavailable';

                    let show = true;

                    if (category && cardCategoryValue !== category) show = false;
                    if (status && cardStatusValue !== status) show = false;
                    if (searchValue && !(cardTitle.includes(searchValue) || cardDesc.includes(searchValue))) show = false;

                    card.parentElement.style.display = show ? '' : 'none';
                });
            }

            categoryFilter.addEventListener('change', filterMenuItems);
            statusFilter.addEventListener('change', filterMenuItems);
            searchInput.addEventListener('input', filterMenuItems);
        });

        // Search menu items

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const menuItemsGrid = document.getElementById('menuItemsGrid');

            searchInput.addEventListener('input', function() {
                const searchValue = searchInput.value.toLowerCase();
                const cards = menuItemsGrid.querySelectorAll('.menu-item-card');

                cards.forEach(card => {
                    const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                    const desc = card.querySelector('.card-text')?.textContent.toLowerCase() || '';
                    if (title.includes(searchValue) || desc.includes(searchValue)) {
                        card.parentElement.style.display = '';
                    } else {
                        card.parentElement.style.display = 'none';
                    }
                });
            });
        });
    </script>
    <script>
        // Simple JavaScript for dynamic functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate profit when cost or price changes
            const costInputs = document.querySelectorAll('input[type="number"]');
            costInputs.forEach(input => {
                input.addEventListener('input', calculateProfit);
            });

            function calculateProfit() {
                // This would be implemented to calculate profit in real-time
                console.log('Calculating profit...');
            }

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', filterMenuItems);

            function filterMenuItems() {
                // This would filter menu items based on search input
                console.log('Filtering menu items...');
            }
        });
    </script>
</body>

</html>