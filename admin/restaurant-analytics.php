<?php 
$title = 'QuickBite - Analytics'; 
require_once 'layout/header.php'; 

// === 1. Total Sales (This Month) - All Branches ===
$thisMonthStart = date('Y-m-01');
$thisMonthEnd   = date('Y-m-d');

$thisMonthOrders = getRestaurantOrdersInRange($pdo, $restaurantId, $thisMonthStart, $thisMonthEnd);
$totalSales = array_sum(array_column($thisMonthOrders, 'grand_total'));

// Last month
$lastMonthStart = date('Y-m-01', strtotime('-1 month'));
$lastMonthEnd   = date('Y-m-t', strtotime('-1 month'));
$lastMonthOrders = getRestaurantOrdersInRange($pdo, $restaurantId, $lastMonthStart, $lastMonthEnd);
$lastMonthSales = array_sum(array_column($lastMonthOrders, 'grand_total'));

$salesGrowth = $lastMonthSales > 0 
    ? (($totalSales - $lastMonthSales) / $lastMonthSales) * 100 
    : ($totalSales > 0 ? 100 : 0);

// === 2. Average Order Value ===
$totalOrders = count($thisMonthOrders);
$avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

// === 3. Top Selling Item (This Month - All Branches) ===
$topItemQuery = $pdo->prepare("
    SELECT m.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN orders o ON o.id = oi.order_id
    JOIN menu m ON m.id = oi.menu_id
    WHERE o.restaurant_id = ? 
      AND o.status IN ('pending_payment', 'pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'failed') 
      AND MONTH(o.created_at) = MONTH(CURRENT_DATE())
      AND YEAR(o.created_at) = YEAR(CURRENT_DATE())
    GROUP BY oi.menu_id, m.name
    ORDER BY total_sold DESC 
    LIMIT 1
");
$topItemQuery->execute([$restaurantId]);
$topItem = $topItemQuery->fetch(PDO::FETCH_ASSOC);
$topItemName = $topItem['name'] ?? 'No sales yet';
$topItemQty  = $topItem['total_sold'] ?? 0;

// === 4. Abandoned Carts (Last 30 Days - All Branches) ===
$abandoned = $pdo->prepare("
    SELECT COUNT(*) FROM orders 
    WHERE restaurant_id = ? 
      AND status IN ('pending_payment', 'cancelled', 'pending', 'failed')
      AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
$abandoned->execute([$restaurantId]);
$abandonedCount = $abandoned->fetchColumn();

$totalCarts = $pdo->prepare("
    SELECT COUNT(*) FROM orders 
    WHERE restaurant_id = ? 
      AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
$totalCarts->execute([$restaurantId]);
$totalCartsCount = $totalCarts->fetchColumn();

$abandonRate = $totalCartsCount > 0 ? round(($abandonedCount / $totalCartsCount) * 100, 1) : 0;

// === CHART DATA: Restaurant-wide Only ===

?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Analytics & Reports</h1>
        <button class="add-dish-btn"><i class="fas fa-download"></i> Export Report</button>
      </div>

      <div class="controls">
        <div class="filter-select">
          <select>
            <option>This Month</option>
            <option>Last Month</option>
            <option>This Year</option>
            <option>All Time</option>
          </select>
          <i class="fas fa-calendar-alt"></i>
        </div>
      </div>

      <!-- STATS GRID - Restaurant Wide -->
      <div class="stats-grid">
        <div class="stat-card">
          <h2>Total Sales</h2>
          <div class="stat-value">₦<?= number_format($totalSales, 0) ?></div>
          <p class="stat-label">This month (all branches)</p>
          <div class="trend <?= $salesGrowth >= 0 ? 'up' : 'down' ?>">
            <i class="fa fa-arrow-<?= $salesGrowth >= 0 ? 'up' : 'down' ?>"></i> 
            <?= $salesGrowth >= 0 ? '+' : '' ?><?= round($salesGrowth, 1) ?>%
          </div>
        </div>

        <div class="stat-card">
          <h2>Avg. Order Value</h2>
          <div class="stat-value">₦<?= number_format($avgOrderValue, 0) ?></div>
          <p class="stat-label">Based on <?= number_format($totalOrders) ?> orders</p>
        </div>

        <div class="stat-card">
          <h2>Top Selling Item</h2>
          <div class="stat-value"><?= htmlspecialchars($topItemName) ?></div>
          <p class="stat-label"><?= number_format($topItemQty) ?> sold this month</p>
        </div>

        <div class="stat-card">
          <h2>Abandoned Carts</h2>
          <div class="stat-value"><?= $abandonedCount ?></div>
          <p class="stat-label"><?= $abandonRate ?>% rate (last 30 days)</p>
          <div class="trend down"><i class="fa fa-arrow-down"></i> Needs attention</div>
        </div>
      </div>

      <!-- Chart Section -->
      <div class="analytics-section">
        <div class="section-header">
          <h2><i class="fas fa-chart-line"></i> Order Trends (All Branches)</h2>
          <div class="filter-buttons">
            <button class="filter-btn active" data-period="daily">Daily</button>
            <button class="filter-btn" data-period="monthly">Monthly</button>
            <button class="filter-btn" data-period="yearly">Yearly</button>
          </div>
        </div>

        <div class="chart-container">
          <canvas id="ordersChart"></canvas>
        </div>

        <div class="growth-summary">
          <div class="growth-item">
            <span>Total Orders</span>
            <strong id="totalOrders">0</strong>
          </div>
          <div class="growth-item">
            <span>Growth vs Previous</span>
            <strong id="growthRate" class="up">+0%</strong>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const orderData = {
  daily: <?= json_encode(getRestaurantDailyOrders($pdo, $restaurantId)) ?>,
  monthly: <?= json_encode(getRestaurantMonthlyOrders($pdo, $restaurantId)) ?>,
  yearly: <?= json_encode(getYearlyOrders($pdo, $restaurantId)) ?>
};

  let chart;

  function renderChart(period = 'daily') {
    const data = orderData[period];
    const labels = data.map(d => d.label);
    const values = data.map(d => d.count);

    const ctx = document.getElementById('ordersChart').getContext('2d');

    if (chart) chart.destroy();

    chart = new Chart(ctx, {
      type: period === 'daily' ? 'line' : 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Number of Orders',
          data: values,
          backgroundColor: period === 'daily' 
            ? 'rgba(0, 102, 255, 0.1)' 
            : 'rgba(0, 102, 255, 0.6)',
          borderColor: '#0066ff',
          borderWidth: 3,
          pointBackgroundColor: '#0066ff',
          tension: 0.4,
          fill: period === 'daily'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => `${ctx.formattedValue} orders`
            }
          }
        },
        scales: {
          y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
      }
    });

    // Update Summary
    const total = values.reduce((a, b) => a + b, 0);
    document.getElementById('totalOrders').textContent = total.toLocaleString();

    // Calculate growth
    const mid = Math.floor(values.length / 2);
    const recent = values.slice(-mid).reduce((a, b) => a + b, 0);
    const previous = values.slice(0, mid).reduce((a, b) => a + b, 0);
    const growth = previous === 0 ? 100 : ((recent - previous) / previous) * 100;

    const growthEl = document.getElementById('growthRate');
    growthEl.textContent = (growth > 0 ? '+' : '') + growth.toFixed(1) + '%';
    growthEl.className = growth >= 0 ? 'up' : 'down';
  }

  // Initialize
  document.addEventListener('DOMContentLoaded', () => {
    renderChart('daily');

    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderChart(btn.dataset.period);
      });
    });
  });
</script>
<?php require_once 'layout/footer.php'; ?>