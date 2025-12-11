<?php $title = 'QuickBite - Customers'; require_once 'layout/header.php'; 

// === USER STATISTICS ===
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

$active_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'active'")->fetchColumn();

$banned_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'banned'")->fetchColumn();

$new_users_today = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND status = 'active' AND DATE(created_at) = CURDATE()")->fetchColumn();

// === ACTIVITY LOGS (Last 100 actions) ===
$users_per_page = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $users_per_page;

// Count total customers
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$total_pages = ceil($total_users / $users_per_page);

// Fetch customers with proper LIMIT/OFFSET binding
$stmt = $pdo->prepare("
    SELECT 
        id, name, email, phone_number, status, created_at 
    FROM users 
    WHERE role = 'customer' 
    ORDER BY created_at DESC 
    LIMIT :limit OFFSET :offset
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
        <div>
        <h1>QuickBite Customers Page </h1>
        <p>Monitor customers and manage users effectively.</p>
       </div>
        <button class="add-dish-btn"><i class="fas fa-download"></i> Export</button>
      </div>

    

      <!-- User Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <h2>Total Customers</h2>
          <div class="stat-value"><?php echo number_format($total_users); ?></div>
          <div class="trend"><a href="admin-customers.php">View All</a></div>
        </div>

        <div class="stat-card">
          <h2>Active Users</h2>
          <div class="stat-value"><?php echo number_format($active_users); ?></div>
          <div class="trend up">Healthy</div>
        </div>

        <div class="stat-card">
          <h2>Banned Users</h2>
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
          <input type="text" placeholder="Search customers...">
          <i class="fas fa-search"></i>
        </div>
      </div>
      


      <!-- Activity Logs Section -->
      <div class="section-card mt-5">
        <div class="section-header">
          <h2><i class="fas fa-history"></i> Recent Customers</h2>
          <p>Track all Customers</p>
        </div>

        <?php if (empty($users)): ?>
          <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> No activity logs found.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $user): ?>
                  <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td class="status-<?php echo strtolower($user['status']); ?>"><?php echo $user['status']; ?></td>
                    <td><?php echo date('D, M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                      <!-- Actions: Ban/Unban, Edit, Delete -->
                      <?php if ($user['status'] === 'active'): ?>
                        <a href="ban-user.php?id=<?php echo $user['id']; ?>&&status=banned" class=" btn-primary btn-danger">Ban</a>
                      <?php else: ?>
                        <a href="ban-user.php?id=<?php echo $user['id']; ?>&&status=active" class="btn btn-primary btn-success">Unban</a>
                      <?php endif; ?>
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