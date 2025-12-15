<?php
require_once '../includes/db.php';
require_once '../includes/config_session.php';
require_once '../includes/functions.php';
// === AUTHENTICATION & AUTHORIZATION ===
if (!isset($_SESSION['userId']) || !in_array($_SESSION['role'], ['admin', 'rider', 'branch_manager', 'restaurant_owner', 'staff'])) {
    $_SESSION['flash_error'] = 'You are not authorized to access this page.';
    header('Location: ' . (!isset($_SESSION['userId']) ? '../login.php' : '../unauthorized.php'));
    exit;
}
$restaurantName = "new";
$userId = $_SESSION['userId'];
$userName = $_SESSION['name'];
$role = $_SESSION['role'];

if ($_SESSION['role'] === 'restaurant_owner') {
  $query = "SELECT id, name FROM restaurants WHERE owner_id = $userId;";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $restaurant = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($restaurant) {
    $restaurantId = $restaurant['id'];
    $restaurantName = $restaurant['name'];
  }
}
 
if ($_SESSION['role'] && in_array($_SESSION['role'], ['branch_manager', 'staff', 'rider'])) {
  try {
    $query = "SELECT restaurant_id, branch_id FROM users WHERE id = $userId;";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $restaurantId = $result['restaurant_id'];
    $branchId = $result['branch_id'];

  } catch(Exception $e) {
    $error[] = "1 Error: " . $e->getMessage();
    $_SESSION['error'] = $error;
  }

  try {
    $query = "SELECT name FROM restaurants WHERE id = $restaurantId;";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $restaurantName = $result['name'];

  } catch(Exception $e) {
    $error[] = "1 Error: " . $e->getMessage();
    $_SESSION['error'] = $error;
  }

  try {
    $query = "SELECT branch_name FROM branches WHERE id = $branchId;";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $branchName = $result['branch_name'];

  } catch(Exception $e) {
    $error[] = "1 Error: " . $e->getMessage();
    $_SESSION['error'] = $error;
  }

  try {
    $query = "SELECT id, branch_name FROM branches WHERE restaurant_id = $restaurantId;";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch(Exception $e) {
    $error[] = "2 Error: " . $e->getMessage();
    $_SESSION['error'] = $error;
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?=$title; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">  <link rel="stylesheet" href="./src/global.css">
  <link rel="stylesheet" href="./src/sidebar.css">
  <link rel="stylesheet" href="./src/menu.css">
  <link rel="stylesheet" href="./src/order.css">
  <link rel="stylesheet" href="./src/profile.css">
  <link rel="stylesheet" href="./src/review.css">
  <link rel="stylesheet" href="./src/dashboard.css">
  <link rel="stylesheet" href="./src/analytics.css">
  <link rel="stylesheet" href="./src/add-inventory.css">
  <link rel="stylesheet" href="./src/restaurant-settings.css">
  <link rel="stylesheet" href="./src/add-branch.css">
  <link rel="stylesheet" href="./src/payment.css">
    <link rel="stylesheet" href="./src/admin-settings.css">
    <link rel="stylesheet" href="./src/banner.css">

</head>
<body>

  <!-- Mobile Sidebar Toggle -->
  <button class="sidebar-toggle" id="sidebarToggle">
    <i class="fa fa-bars"></i>
  </button>

  <!-- Sidebar Overlay (Mobile) -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <?php if ($_SESSION['role'] && in_array($_SESSION['role'], ['branch_manager', 'staff', 'rider'])):?>
    <div class="sidebar-header">
        <div class="sidebar-logo">
          <span class="logo-icon">Pizza</span>
          <span>
            <?=$restaurantName ?>
          </span>
        </div>
    </div>
    <div class="sidebar-header">
        <div class="sidebar-logo">
          <span>
            <?=$branchName ?>
          </span>
        </div>
    </div>
    <?php endif ?>

    <?php if ($_SESSION['role'] && in_array($_SESSION['role'], ['restaurant_owner'])):?>
    <div class="sidebar-header">
        <div class="sidebar-logo">
          <span class="logo-icon">Pizza</span>
          <span>
            <?=$restaurantName ?>
          </span>
        </div>
    </div>
    <?php endif ?>

    <nav>
  <ul class="sidebar-nav">
    <!-- <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
      <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
    </li> -->

    <?php if (in_array($_SESSION['role'], ['staff'])): ?>
      <li><a href="staff-dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'staff-dashboard.php' ? 'active' : '' ?>">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
      </li>

      <li><a href="staff-orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'staff-orders.php' ? 'active' : '' ?>">
        <i class="fa fa-shopping-bag"></i><span>Orders</span></a>
      </li>

      <li><a href="staff-inventory.php" class="<?= basename($_SERVER['PHP_SELF']) == 'staff-inventory.php' ? 'active' : '' ?>">
        <i class="fas fa-boxes"></i><span>Inventory</span></a>
      </li>
         
    <?php endif; ?>

    <?php if (in_array($_SESSION['role'], ['rider'])): ?>
      <li><a href="rider-dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'rider-dashboard.php' ? 'active' : '' ?>">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
      </li>

      <li><a href="rider-orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'rider-orders.php' ? 'active' : '' ?>">
        <i class="fa fa-shopping-bag"></i><span>Orders</span></a>
      </li>

    <?php endif; ?>

    <?php if (in_array($_SESSION['role'], ['branch_manager'])): ?>
      <li><a href="branch-dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'branch-dashboard.php' ? 'active' : '' ?>">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
      </li>

      <li><a href="branch-reviews.php " class="<?= basename($_SERVER['PHP_SELF']) == 'branch-reviews.php' ? 'active' : '' ?>">
        <i class="fas fa-tags"></i><span>reviews</span></a>
      </li>

      <li><a href="branch-staff.php" class="<?= basename($_SERVER['PHP_SELF']) == 'branch-staff.php' ? 'active' : '' ?>">
        <i class="fas fa-plus-circle"></i><span>Staff</span></a>
      </li>

      <li><a href="branch-rider.php" class="<?= basename($_SERVER['PHP_SELF']) == 'branch-rider.php' ? 'active' : '' ?>">
        <i class="fas fa-plus-circle"></i><span>Rider</span></a>
      </li>

       <li><a href="branch-analytics.php" class="<?= basename($_SERVER['PHP_SELF']) == 'branch-analytics.php' ? 'active' : '' ?>">
        <i class="fas fa-tags"></i><span>Analytics</span></a>
      </li>

      <!-- <li><a href="" class="<?= basename($_SERVER['PHP_SELF']) == 'jj.php' ? 'active' : '' ?>">
        <i class="fas fa-plus-circle"></i><span>Extras</span></a>
      </li> -->

    <?php endif; ?>

    <?php if (in_array($_SESSION['role'], ['admin'])): ?>

      <li><a href="admin-dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-dashboard.php' ? 'active' : '' ?>">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
      </li>

      <li><a href="admin-customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-customers.php' ? 'active' : '' ?>">
        <i class="fa fa-users"></i><span>Customers</span></a>
      </li>

      <li><a href="admin-analytics.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-analytics.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Analytics</span></a>
      </li>

      
      <li><a href="restaurant-payments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-payments.php' ? 'active' : '' ?>">
        <i class="fas fa-credit-card"></i><span>Payments</span></a>
      </li>

      <li><a href="content-management.php" class="<?= basename($_SERVER['PHP_SELF']) == 'content-management.php' ? 'active' : '' ?>">
        <i class="fas fa-file-alt"></i><span>Content Management</span></a>
      </li>

      <li><a href="admin-restaurant-owner.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-restaurant-owner.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Restaurant Owner</span></a>
      </li>

      <li><a href="admin-restaurants.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-restaurant-owner.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Restaurants</span></a>
      </li>

      <li><a href="admin-activity-log.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-activity-log.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Activity Log</span></a>
      </li>

      <!-- tatal orders total revenue analytics  -->
      <li><a href="admin-error-log.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-error-log.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Error log</span></a>
      </li>
      <!-- tatal orders total revenue analytics  -->
      <li><a href="admin-settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin-settings.php' ? 'active' : '' ?>">
        <i class="fa fa-user"></i><span>Settings</span></a>
      </li>
    <?php endif; ?>
    <?php if (in_array($_SESSION['role'], ['restaurant_owner'])): ?>
        <li><a href="restaurant-dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-dashboard.php' ? 'active' : '' ?>">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span></a>
      </li>

       <li><a href="restaurant-categories.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-categories.php' ? 'active' : '' ?>">
        <i class="fas fa-tags"></i><span>Categories</span></a>
      </li>
      
      <li><a href="restaurant-menu.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-menu.php' ? 'active' : '' ?>">
        <i class="fa fa-utensils"></i><span>Menu</span></a>
      </li>

       <li><a href="restaurant-addons.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-addons.php' ? 'active' : '' ?>">
        <i class="fas fa-plus-circle"></i><span>Add-ons & Extras</span></a>
      </li>

      <li><a href="restaurant-coupons.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-coupons.php' ? 'active' : '' ?>">
        <i class="fas fa-ticket-alt"></i><span>Coupons & Promos</span></a>
      </li>

      <li><a href="restaurant-analytics.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-analytics.php' ? 'active' : '' ?>">
        <i class="fas fa-chart-bar"></i><span>Analytics</span></a>
      </li>

      <li><a href="restaurant-manager.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-manager.php' ? 'active' : '' ?>">
        <i class="fa fa-cog"></i><span>Manager</span></a>
      </li>

      <li><a href="restaurant-branches.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-branches.php' ? 'active' : '' ?>">
        <i class="fas fa-map-marker-alt"></i><span>Branches</span></a>
      </li>

      <li><a href="restaurant-reviews.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-reviews.php' ? 'active' : '' ?>">
        <i class="fas fa-star"></i><span>Reviews</span></a>
      </li>

      <li><a href="restaurant-settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'restaurant-settings.php' ? 'active' : '' ?>">
        <i class="fa fa-cog"></i><span>Settings</span></a>
      </li>

    <?php endif; ?>

    
  </ul>
</nav>
    <a href="../logout.php" class="logout-btn">
      <i class="fa fa-sign-out-alt"></i><span>Logout</span>
    </a>
  </aside>