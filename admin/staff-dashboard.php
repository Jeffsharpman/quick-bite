<?php
$title = 'QuickBite - Restaurant Dashboard';
require_once 'layout/header.php';

$query = "SELECT order_code, status, total_amount, created_at FROM orders WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND DATE(created_at) = CURRENT_DATE ORDER BY status;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS o FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$todaysOrder = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS o
FROM orders
 WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND created_at >= CURDATE() - INTERVAL 1 DAY
  AND created_at < CURDATE();
";
$stmt = $pdo->prepare($query);
$stmt->execute();
$yesterdaysOrder = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'pending' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$pendingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'preparing' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$preparingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'ready' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$readyCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'pending_payment' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$pendingPaymentCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'confirmed' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$confirmedCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'failed' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$failedCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'out_for_delivery' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$outCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'cancelled' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$cancelledCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'delivered' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$deliveredCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'payment_completed' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$completedCount = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!-- Main Content -->
<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Welcome, Mama's Kitchen!</h1>
        <p>Here's what's happening with your restaurant today.</p>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <h2>Today's Orders</h2>
          <div class="stat-value"><?=($todaysOrder['o']); ?></div>
        </div>

        <div class="stat-card">
          <h2>Pending payment Orders</h2>
          <div class="stat-value"><?=($pendingPaymentCount['t'] ?? 0.00); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Completed Online Payment Orders</h2>
          <div class="stat-value"><?=($completedCount['t'] ?? 0.00); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Pending Orders</h2>
          <div class="stat-value"><?=($pendingCount['t'] ?? 0.00); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Confirmed Orders</h2>
          <div class="stat-value"><?=($confirmedCount['t'] ?? 0.00); 
          ?></div>
        </div>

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
          <h2>Out for Delivery Orders</h2>
          <div class="stat-value"><?=($outCount['t'] ?? 0.00); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Delivered Orders</h2>
          <div class="stat-value"><?=($deliveredCount  ['t']); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Cancelled Orders</h2>
          <div class="stat-value"><?=($cancelledCount  ['t']); 
          ?></div>
        </div>

        <div class="stat-card">
          <h2>Failed Orders</h2>
          <div class="stat-value"><?=($failedCount  ['t']); 
          ?></div>
        </div>

        <!-- <div class="stat-card">
          <h2>Customer Rating</h2>
          <div class="stat-value"><?
          // =($averageRating['a']); 
          ?></div>
          <p class="stat-label">Based on <?
          // =($ratingCount['o']); ?> reviews</p>
          <div style="color: hsl(45 90% 55%); margin-top: 0.5rem;">
            <span class="review-rating" style="color:#ff9800; font-size:1rem;">
              <?php 
              // for ($i = 1; $i <= 5; $i++): ?>
                <i class="<?
                // = $i <= $averageRating['a'] ? 'fas' : 'far' ?> fa-star"></i>
              <?php 
            // endfor; ?>
            </span>
          </div>
        </div> -->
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