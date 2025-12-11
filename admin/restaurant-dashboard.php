<?php
$title = 'QuickBite - Dashboard';
require_once 'layout/header.php';

// === 1. Determine Scope (Restaurant & Branch) based on Role ===
try {
    if (in_array($role, ['restaurant_owner'])) {
        // Owner: Get their restaurant
        $stmt = $pdo->prepare("SELECT id, name FROM restaurants WHERE owner_id = ?");
        $stmt->execute([$userId]);
        $rest = $stmt->fetch(PDO::FETCH_ASSOC);
        $restaurantId   = $rest['id'] ?? null;
        $restaurantName = $rest['name'] ?? 'Your Restaurant';

    }
    // Admin sees global stats → no filtering needed
} catch (Exception $e) {
    $_SESSION['flash_error'] = "Error loading dashboard data.";
}

// === 2. Build Dynamic Stats Based on Role ===
$stats = [
    'todays_orders'     => 0,
    'yesterdays_orders' => 0,
    'todays_revenue'    => 0,
    'menu_count'        => 0,
    'avg_rating'        => 0,
    'review_count'      => 0
];

$whereClause = "WHERE restaurant_id = $restaurantId";
$params = [];

try {
    // Today's Orders
    $query = "SELECT COUNT(*) AS cnt FROM orders o $whereClause 
              AND DATE(o.created_at) = CURDATE()";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $stats['todays_orders'] = $stmt->fetchColumn();

    // Yesterday's Orders
    $query = "SELECT COUNT(*) AS cnt FROM orders o $whereClause 
              AND DATE(o.created_at) = CURDATE() - INTERVAL 1 DAY";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $stats['yesterdays_orders'] = $stmt->fetchColumn();

    // Today's Revenue (Delivered only)
    $query = "SELECT COALESCE(SUM(o.total_amount), 0) AS rev FROM orders o $whereClause 
              AND o.status = 'delivered' AND DATE(o.created_at) = CURDATE()";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $stats['todays_revenue'] = $stmt->fetchColumn();

    // Menu Count
    $menuWhere = $restaurantId ? "WHERE restaurant_id = ?" : "";
    $menuParams = $restaurantId ? [$restaurantId] : [];
    $query = "SELECT COUNT(*) FROM menu $menuWhere";
    $stmt = $pdo->prepare($query);
    $stmt->execute($menuParams);
    $stats['menu_count'] = $stmt->fetchColumn();

    // Average Rating & Count
    $reviewWhere = $restaurantId ? "WHERE restaurant_id = ? AND status = 'approved'" : "WHERE status = 'approved'";
    $reviewParams = $restaurantId ? [$restaurantId] : [];
    
    $stmt = $pdo->prepare("SELECT ROUND(AVG(rating), 1) AS avg_rating, COUNT(*) AS total FROM reviews $reviewWhere");
    $stmt->execute($reviewParams);
    $rating = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['avg_rating']   = $rating['avg_rating'] ?? 0;
    $stats['review_count'] = $rating['total'];

    // Recent Orders (scoped)
    $query = "SELECT order_code, status, total_amount, created_at 
              FROM orders o $whereClause 
              ORDER BY o.created_at DESC LIMIT 10";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $recentOrders = [];
    $_SESSION['flash_error'] = "Failed to load stats.";
}
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <?php if ($role === 'restaurant_owner'): ?>
          <h1>Welcome, <?= htmlspecialchars($restaurantName) ?> Owner!</h1>
          <p>Here's how your restaurant is performing today.</p>
        <?php endif; ?>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <h2>Today's Orders</h2>
          <div class="stat-value"><?= $stats['todays_orders'] ?></div>
          <p class="stat-label">
            +<?= $stats['yesterdays_orders'] ?> from yesterday
          </p>
          <?php if ($stats['yesterdays_orders'] > 0): ?>
            <div class="trend <?= $stats['todays_orders'] >= $stats['yesterdays_orders'] ? 'up' : 'down' ?>">
              <i class="fa fa-arrow-<?= $stats['todays_orders'] >= $stats['yesterdays_orders'] ? 'up' : 'down' ?>"></i>
              <?= round(abs($stats['todays_orders'] - $stats['yesterdays_orders']) / $stats['yesterdays_orders'] * 100) ?>%
            </div>
          <?php endif; ?>
        </div>

        <div class="stat-card">
          <h2>Revenue Today</h2>
          <div class="stat-value">₦<?= number_format($stats['todays_revenue'], 2) ?></div>
          <p class="stat-label">From delivered orders</p>
        </div>

        <?php if (in_array($role, ['restaurant_owner'])): ?>
        <div class="stat-card">
          <h2>Active Menu Items</h2>
          <div class="stat-value"><?= $stats['menu_count'] ?></div>
          <p class="stat-label">Available for customers</p>
        </div>
        <?php endif; ?>

        <div class="stat-card">
          <h2>Customer Rating</h2>
          <div class="stat-value"><?= $stats['avg_rating'] ?: 'N/A' ?></div>
          <p class="stat-label">Based on <?= $stats['review_count'] ?> review<?= $stats['review_count'] != 1 ? 's' : '' ?></p>
          <?php if ($stats['avg_rating']): ?>
            <span class="review-color">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="<?= $i <= $stats['avg_rating'] ? 'fas' : 'far' ?> fa-star"></i>
            <?php endfor; ?>
          </span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Recent Orders -->
      <?php if ($recentOrders): ?>
      <div class="recent-orders">
        <h2><i class="fa fa-clock"></i> Recent Orders</h2>
        <ul class="order-list">
          <?php foreach ($recentOrders as $order): ?>
            <li class="order-item">
              <div class="order-info">
                <div class="order-id">#<?= htmlspecialchars($order['order_code']) ?></div>
                <div class="order-time"><?= date('D, M d • g:i A', strtotime($order['created_at'])) ?></div>
              </div>
              <span class="order-status status-<?= strtolower($order['status']) ?>">
                <?= ucfirst($order['status']) ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php else: ?>
        <p>No orders yet today.</p>
      <?php endif; ?>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>