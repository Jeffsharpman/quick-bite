<?php
$title = 'QuickBite - Dashboard';
require_once 'layout/header.php';

$userId   = $_SESSION['userId'];
$userRole = $_SESSION['role'];

// Initialize variables
$restaurantId = null;
$branchId     = null;
$branchName   = null;
$restaurantName = 'QuickBite User';

// === 1. Determine Scope (Restaurant & Branch) based on Role ===
try {
    if (in_array($userRole, ['restaurant_owner'])) {
        // Owner: Get their restaurant
        $stmt = $pdo->prepare("SELECT id, name FROM restaurants WHERE owner_id = ?");
        $stmt->execute([$userId]);
        $rest = $stmt->fetch(PDO::FETCH_ASSOC);
        $restaurantId   = $rest['id'] ?? null;
        $restaurantName = $rest['name'] ?? 'Your Restaurant';

    } elseif (in_array($userRole, ['branch_manager', 'staff'])) {
        // Staff & Branch Manager: Get from users table
        $stmt = $pdo->prepare("SELECT restaurant_id, branch_id FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $restaurantId = $user['restaurant_id'] ?? null;
        $branchId     = $user['branch_id'] ?? null;

        // Get branch name
        if ($branchId) {
            $stmt = $pdo->prepare("SELECT branch_name FROM branches WHERE id = ?");
            $stmt->execute([$branchId]);
            $b = $stmt->fetch(PDO::FETCH_ASSOC);
            $branchName = $b['branch_name'] ?? 'Unknown Branch';
        }

        // Get restaurant name
        if ($restaurantId) {
            $stmt = $pdo->prepare("SELECT name FROM restaurants WHERE id = ?");
            $stmt->execute([$restaurantId]);
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            $restaurantName = $r['name'] ?? 'Your Branch';
        }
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

$whereClause = "";
$params = [];

// Build WHERE clause based on scope
if ($restaurantId && in_array($userRole, ['restaurant_owner', 'branch_manager', 'staff'])) {
    $whereClause = "WHERE o.restaurant_id = ?";
    $params[] = $restaurantId;

    if ($branchId && $userRole !== 'restaurant_owner') {
        $whereClause .= " AND o.branch_id = ?";
        $params[] = $branchId;
    }
}
// Admin → no filter

try {
    // Today's Orders
    $query = "SELECT COUNT(*) AS cnt FROM orders o $whereClause 
              WHERE DATE(o.created_at) = CURDATE()";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $stats['todays_orders'] = $stmt->fetchColumn();

    // Yesterday's Orders
    $query = "SELECT COUNT(*) AS cnt FROM orders o $whereClause 
              WHERE DATE(o.created_at) = CURDATE() - INTERVAL 1 DAY";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $stats['yesterdays_orders'] = $stmt->fetchColumn();

    // Today's Revenue (Delivered only)
    $query = "SELECT COALESCE(SUM(o.total_amount), 0) AS rev FROM orders o $whereClause 
              WHERE o.status = 'delivered' AND DATE(o.created_at) = CURDATE()";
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
        <?php if ($userRole === 'admin'): ?>
          <h1>Welcome back, Admin!</h1>
          <p>Manage the entire QuickBite platform from here.</p>

        <?php elseif ($userRole === 'restaurant_owner'): ?>
          <h1>Welcome, <?= htmlspecialchars($restaurantName) ?> Owner!</h1>
          <p>Here's how your restaurant is performing today.</p>

        <?php elseif ($userRole === 'branch_manager'): ?>
          <h1>Hi Manager! (<?= htmlspecialchars($branchName) ?> Branch)</h1>
          <p>Manage your branch operations efficiently.</p>

        <?php elseif ($userRole === 'staff'): ?>
          <h1>Hello Staff! (<?= htmlspecialchars($branchName) ?>)</h1>
          <p>Ready to take orders and serve customers?</p>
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

        <?php if (in_array($userRole, ['restaurant_owner', 'branch_manager', 'staff'])): ?>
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
            <div style="color: hsl(45 90% 55%); margin-top: 0.5rem; font-size: 1.5rem;">
              <?= str_repeat('★', floor($stats['avg_rating'])) ?>
              <?= ($stats['avg_rating'] - floor($stats['avg_rating']) >= 0.5) ? '½' : '' ?>
            </div>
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