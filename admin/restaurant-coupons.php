<?php $title = 'QuickBite - Coupons & Discounts'; require_once 'layout/header.php';



$query = "SELECT code, discount_type, discount_value, usage_limit, used_count, expiry_date, active FROM coupons WHERE restaurant_id = $restaurantId;";
$stmt = $pdo->prepare($query);
$stmt->execute();

$query = "SELECT count(*) AS o FROM coupons WHERE restaurant_id = $restaurantId AND active = 1;";
$stat = $pdo->prepare($query);
$stat->execute();
$activeCoupon = $stat->fetch(PDO::FETCH_ASSOC);

$query = "SELECT SUM(used_count) AS t FROM coupons WHERE restaurant_id = $restaurantId;";
$stat = $pdo->prepare($query);
$stat->execute();
$totalUsage = $stat->fetch(PDO::FETCH_ASSOC);

$query = "SELECT 
    SUM(
        CASE 
            WHEN c.discount_type = 'percentage' THEN 
                LEAST(
                    (o.total_amount * c.discount_value / 100),  -- percentage discount
                    COALESCE(c.max_discount, o.total_amount) -- respect max_discount if exists
                )
            WHEN c.discount_type = 'fixed' THEN 
                LEAST(c.discount_value, o.total_amount)     -- fixed amount, can't exceed order value
            ELSE 0 
        END
    ) AS total_discount_given,
    
    SUM(o.grand_total) AS total_revenue_after_discount,
    SUM(o.total_amount)    AS total_revenue_before_discount,
    SUM(o.total_amount) - SUM(o.grand_total) AS total_discount_given_check

FROM orders o
JOIN coupons c ON o.coupon_code = c.code 
               AND o.restaurant_id = c.restaurant_id
               AND (c.branch_id IS NULL OR c.branch_id = o.branch_id)
WHERE o.status IN ('completed', 'delivered')  -- only successful orders
  AND o.coupon_code IS NOT NULL
  AND o.created_at <= c.expiry_date
  AND c.active = 1
  AND (c.usage_limit IS NULL OR c.used_count < c.usage_limit)
  AND o.restaurant_id = $restaurantId
  -- optional date range
  -- AND o.created_at BETWEEN '2025-01-01' AND '2025-12-31'
GROUP BY o.restaurant_id;";
$stat = $pdo->prepare($query);
$stat->execute();
$result = $stat->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Promotions & Coupons</h1>
        <button class="add-dish-btn"><i class="fas fa-plus"></i> Create Coupon</button>
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <h2>Active Coupons</h2>
          <div class="stat-value"><?=$activeCoupon['o'] ?></div>
        </div>
        <div class="stat-card">
          <h2>Total Redeemed</h2>
          <div class="stat-value"><?=$totalUsage['t'] ?></div>
        </div>
        <div class="stat-card">
          <h2>Revenue from Promo</h2>
          <div class="stat-value">₦<?php print_r($result) ?></div>
        </div>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Type</th>
            <th>Value</th>
            <th>Usage / Limit</th hierarchical>
            <th>Expires</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
          <tr>
              <td><strong><?= htmlspecialchars($rows['code']) ?></strong></td>
              <td><?= htmlspecialchars($rows['discount_type']) ?></td>
              
              <?php if ($rows['discount_type'] === 'percentage'): ?>
                  <td><span class="order-status status-active"><?= htmlspecialchars($rows['discount_value']) ?>% off</span></td>
              <?php elseif ($rows['discount_type'] === 'fixed'): ?>
                  <td><span class="order-status status-active">#<?= htmlspecialchars($rows['discount_value']) ?></span></td>
              <?php endif; ?>

              <td><?= htmlspecialchars($rows['used_count']) ?> / <?= htmlspecialchars($rows['usage_limit']) ?></td>
              <td><?= htmlspecialchars($rows['expiry_date']) ?></td>
              <td>
                <!-- real query if used count it grater than usage limit status should change to not active -->
                  <span class="order-status status-active">
                      <?php if ($rows['active'] === 1): ?>
                          ACTIVE
                      <?php else: ?>
                          NOT ACTIVE
                      <?php endif; ?>
                  </span>
              </td>
              <td class="table-actions">
                  <button><i class="fas fa-edit"></i></button>
              </td>
          </tr>
        <?php endwhile; ?>

        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>