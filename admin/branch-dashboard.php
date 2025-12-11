<?php
$title = 'QuickBite - Restaurant Dashboard';
require_once 'layout/header.php';

$query = "SELECT order_code, status, total_amount, created_at FROM orders WHERE restaurant_id = $restaurantId AND branch_id = $branchId ORDER BY id DESC;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// SELECT SUM(used_count) AS t FROM coupons;
$query = "SELECT SUM(total_amount) AS t FROM orders   WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'delivered' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$totalAmount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT ROUND(AVG(rating), 1) AS a FROM reviews  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'approved';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$averageRating = $stmt->fetch(PDO::FETCH_ASSOC);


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

$query = "SELECT COUNT(rating) AS o FROM reviews  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'approved';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$ratingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS o FROM menu  WHERE restaurant_id = $restaurantId AND branch_id = $branchId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$menuCount = $stmt->fetch(PDO::FETCH_ASSOC);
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
          <p class="stat-label">+<?=($yesterdaysOrder['o']); ?> from yesterday</p>
          <div class="trend up"><i class="fa fa-arrow-up"></i> 25%</div>
        </div>

        <div class="stat-card">
          <h2>Revenue Today</h2>
          <div class="stat-value">₦<?=($totalAmount['t'] ?? 0.00); 
          ?></div>
          <p class="stat-label">Total earnings</p>
          <div class="trend up"><i class="fa fa-arrow-up"></i> 18%</div>
        </div>

        <div class="stat-card">
          <h2>Active Menu Items</h2>
          <div class="stat-value"><?=($menuCount  ['o']); 
          ?></div>
          <p class="stat-label">Available for order</p>
        </div>

        <div class="stat-card">
          <h2>Customer Rating</h2>
          <div class="stat-value"><?=($averageRating['a']); 
          ?></div>
          <p class="stat-label">Based on <?=($ratingCount['o']); ?> reviews</p>
          <div style="color: hsl(45 90% 55%); margin-top: 0.5rem;">
            <span class="review-rating" style="color:#ff9800; font-size:1rem;">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="<?= $i <= $averageRating['a'] ? 'fas' : 'far' ?> fa-star"></i>
              <?php endfor; ?>
            </span>
          </div>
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