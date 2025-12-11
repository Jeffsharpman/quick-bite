<?php $title = 'QuickBite - Restaurants'; require_once 'layout/header.php'; 

// === USER STATISTICS ===
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'restaurant_owner'")->fetchColumn();

$active_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'restaurant_owner' AND status = 'active'")->fetchColumn();

$banned_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'restaurant_owner' AND status = 'banned'")->fetchColumn();

$new_users_today = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'restaurant_owner' AND status = 'active' AND DATE(created_at) = CURDATE()")->fetchColumn();

// === ACTIVITY LOGS (Last 100 actions) ===
$users_per_page = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $users_per_page;

// Count total restaurant_owners
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'restaurant_owner'")->fetchColumn();
$total_pages = ceil($total_users / $users_per_page);

// Fetch restaurant_owners with proper LIMIT/OFFSET binding
$stmt = $pdo->prepare("

    SELECT
                r.id,
                r.name,
                r.phone_number,
                COUNT(o.id) AS total_delivered_orders,
                SUM(o.total_amount) AS total_revenue,
                MAX(o.created_at) AS last_order_date
            FROM
                users r
            LEFT JOIN
                orders o ON r.id = o.restaurant_id AND o.status = 'delivered'
            WHERE r.role = 'restaurant_owner'
            GROUP BY
                r.id, r.name, r.phone_number
           
                ORDER BY r.created_at DESC 
    LIMIT :limit OFFSET :offset;
");

$stmt->bindValue(':limit', $users_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Restaurants</h1>
        <button class="add-dish-btn"><i class="fas fa-download"></i> Export</button>
      </div>

      <div class="page-header">
        <a href="admin-add-restaurant-owner.php" class="add-dish-btn">
          <i class="fas fa-plus"></i> Add Restaurant Owner
        </a>
      </div>

      <!-- User Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <h2>Total Restaurants</h2>
          <div class="stat-value"><?php echo number_format($total_users); ?></div>
          <div class="trend"><a href="admin-Restaurants.php">View All</a></div>
        </div>

        <div class="stat-card">
          <h2>Active Restaurant</h2>
          <div class="stat-value"><?php echo number_format($active_users); ?></div>
          <div class="trend up">Healthy</div>
        </div>

        <div class="stat-card">
          <h2>Banned Restaurant</h2>
          <div class="stat-value"><?php echo number_format($banned_users); ?></div>
          <div class="trend down">Under Review</div>
        </div>

        <div class="stat-card">
          <h2>New Today</h2>
          <div class="stat-value"><?php echo number_format($new_users_today); ?></div>
          <div class="trend up">+<?php echo $new_users_today; ?> today</div>
        </div>
      </div>

      <div class="controls">
        <div class="search-box">
          <input type="text" placeholder="Search restaurants...">
          <i class="fas fa-search"></i>
        </div>
      </div>


       <!-- Activity Logs Section -->
      <div class="section-card mt-5">
        <div class="section-header">
          <h2><i class="fas fa-history"></i> Recent Restaurants</h2>
          <p>Track all Restaurants</p>
        </div>
       <?php if (empty($users)): ?>
          <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> No activity logs found.
          </div>
        <?php else: ?>
          <div class="table-responsive">  
      <table class="data-table table table-hover">
        <thead>
          <tr> 
            <th>Name</th>
            <th>Phone</th>
            <th>Orders</th>
            <th>Total Revenue</th>
            <th>Last Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $restaurant_stats):
              $orderCount = (int)$restaurant_stats['total_delivered_orders'];
              $totalRevenue = (float)($restaurant_stats['total_revenue'] ?? 0);
              $lastOrderDate = $restaurant_stats['last_order_date'];

              $formattedDate = $lastOrderDate ? date('D, M d, Y', strtotime($lastOrderDate)) : 'N/A';
          ?>
            <tr>
                <!-- <td><?= htmlspecialchars($restaurant_stats['name']) ?></td> -->
                <td><?=  $restaurant_stats['name']  ?></td>
                <td><?= htmlspecialchars($restaurant_stats['phone_number']) ?></td>
                <td><?= $orderCount ?></td>
                <td>₦<?= number_format($totalRevenue, 2) ?></td>
                <td><?= $formattedDate ?></td>
                <td class="table-actions">
                    <button><i class="fas fa-eye"></i></button>
                    <a href="edit-restaurant.php?id=<?= $restaurant_stats['id'] ?>"><i class="fas fa-edit"></i></a>
                    <button onclick="if(confirm('Are you sure you want to delete this restaurant?')) { window.location.href='delete-restaurant.php?id=<?= $restaurant_stats['id'] ?>'; }"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
          <?php endforeach; ?>
         </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <?php if ($total_pages > 1): ?>
            <nav aria-label="Logs pagination" class="mt-4">
              <ul class="pagination justify-content-center">
                <li just the class="page-item ">
                  <a class="page-link <?= $page <= 1 ? 'disabled' : '' ?>" href="?page=<?= $page - 1 ?>">Previous</a>
                </li>

                <?php 
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                for ($i = $start; $i <= $end; $i++): 
                ?>
                  <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                  </li>
                <?php endfor; ?>

                <li class="page-item ">
                  <a class="page-link <?= $page >= $total_pages ? 'disabled' : '' ?>" href="?page=<?= $page + 1 ?>">Next</a>
                </li>
              </ul>
            </nav>
          <?php endif; ?>
          <div class="text-center text-muted small mt-3">
            Showing page <?= $page ?> of <?= $total_pages ?> 
            (Total: <?= number_format($total_users) ?> logs)
          </div>
        <?php endif; ?>
                </div>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>