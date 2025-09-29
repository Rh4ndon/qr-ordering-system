   <!-- Sidebar Navigation -->
   <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
       <div class="position-sticky pt-3">
           <!-- Close button for mobile (inside sidebar) -->
           <div class="d-md-none text-end mb-3">
               <button class="btn btn-sm btn-outline-light" onclick="closeSidebar()">
                   <i class="bi bi-x-lg"></i>
               </button>
           </div>

           <div class="text-center mb-4">
               <h5 class="text-white">Gracen's Kainan</h5>
               <p class="text-muted">Admin Panel</p>
           </div>
           <ul class="nav flex-column">
               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['dashboard.php']) ? 'active' : ''; ?>" href="dashboard.php">
                       <i class="bi bi-speedometer2 me-2"></i>
                       Dashboard
                   </a>
               </li>
               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['order-management.php']) ? 'active' : ''; ?>" href="order-management.php">
                       <i class="bi bi-cart me-2"></i>
                       Orders
                   </a>
               </li>
               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['menu-management.php']) ? 'active' : ''; ?>" href="menu-management.php">
                       <i class="bi bi-menu-button me-2"></i>
                       Menu Management
                   </a>
               </li>
               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['table-management.php']) ? 'active' : ''; ?>" href="table-management.php">
                       <i class="bi bi-ticket-detailed me-2"></i>
                       QR Management
                   </a>
               </li>

               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['rider-management.php']) ? 'active' : ''; ?>" href="rider-management.php">
                       <i class="bi bi-people me-2"></i>
                       Rider Management
                   </a>
               </li>
               <li class="nav-item">
                   <a class="nav-link text-white <?php echo in_array(basename($_SERVER['PHP_SELF']), ['admin-management.php']) ? 'active' : ''; ?>" href="admin-management.php">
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