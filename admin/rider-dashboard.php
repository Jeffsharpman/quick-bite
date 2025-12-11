<?php
$title = 'QuickBite - Restaurant Dashboard';
require_once 'layout/header.php';

$query = "SELECT order_code, status, total_amount, created_at FROM orders WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND DATE(created_at) = CURRENT_DATE AND status IN ('ready', 'out_for_delivery', 'delivered')  ORDER BY status;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'preparing' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$preparingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'ready' AND rider_id = null AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$readyCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'out_for_delivery' AND rider_id = $userId AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$outForDeliveryCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'delivered' AND rider_id = $userId AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$deliveredCount = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!-- Main Content -->
<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Welcome, <?=$userName ?>!</h1>
        <p>Here are all Availabe orders today.</p>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
      
        <div class="stat-card">
          <h2>Preparing Orders</h2>
          <div class="stat-value"><?=($preparingCount['t'] ?? 0.00); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Ready Orders</h2>
          <div class="stat-value"><?=($readyCount  ['t']); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Out For Delivery</h2>
          <div class="stat-value"><?=($outForDeliveryCount  ['t']); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Delivered Orders</h2>
          <div class="stat-value"><?=($deliveredCount  ['t']); 
          ?></div>
        </div>

      </div>

      <!-- Recent Orders -->
      <div class="recent-orders">
        <h2><i class="fa fa-clock"></i> Recent Orders</h2>
        <ul class="order-list">
          <?php foreach ($orders as $key):?>
          <li class="order-item">
            <div class="order-info">
              <div class="order-id">#<?=$key['order_code'] ?></div>
              <div class="order-time"><?= date('D, M d, Y', strtotime($key['created_at'])); ?></div>
            </div>
            <span class="order-status status-<?=$key['status'] ?>"><?=$key['status'] ?></span>
          </li>
          <?php endforeach ?>
        </ul>
      </div>
    </section>
  </main>
</div>



<?php require_once 'layout/footer.php'; ?>