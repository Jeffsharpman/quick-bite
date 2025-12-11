<?php
$title = 'QuickBite - Admin Dashboard';
require_once 'layout/header.php';

// === ACTIVITY LOGS (Last 100 actions) ===
$logs_per_page = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $logs_per_page;

$total_logs = $pdo->query("SELECT COUNT(*) FROM logs")->fetchColumn();
$total_pages = ceil($total_logs / $logs_per_page);

$stmt = $pdo->prepare("
    SELECT l.*, u.name, u.email, u.role 
    FROM error_logs l 
    LEFT JOIN users u ON l.user_id = u.id 
    ORDER BY l.created_at DESC 
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $logs_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Welcome, QuickBite Admin Dashboard</h1>
        <p>Monitor system activity and manage users effectively.</p>
      </div>

  

      <!-- Activity Logs Section -->
      <div class="section-card mt-5">
        <div class="section-header">
          <h2><i class="fas fa-history"></i> Recent System Activity</h2>
          <p>Track all admin and staff actions</p>
        </div>

        <?php if (empty($logs)): ?>
          <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> No activity logs found.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Time</th>
                  <th>User</th>
                  <th>Action</th>
                  <th>Description</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($logs as $log): ?>
                  <tr>
                    <td>
                      <small class="text-muted">
                        <?php echo date('M j, Y', strtotime($log['created_at'])); ?><br>
                        <strong><?php echo date('g:i A', strtotime($log['created_at'])); ?></strong>
                      </small>
                    </td>
                    <td>
                      <?php if ($log['user_id'] && $log['name']): ?>
                        <div>
                          <strong><?= htmlspecialchars($log['name']) ?></strong><br>
                          <small class="text-muted"><?= htmlspecialchars($log['email']) ?></small><br>
                          <span class="badge badge-<?= $log['role'] === 'admin' ? 'danger' : 'primary' ?>">
                            <?= ucfirst($log['role']) ?>
                          </span>
                        </div>
                      <?php else: ?>
                        <em class="text-muted">System / Deleted User</em>
                      <?php endif; ?>
                    </td>
                    <td>
                      <strong><?= htmlspecialchars($log['action']) ?></strong>
                    </td>
                    <td>
                      <?= htmlspecialchars($log['description'] ?? '—') ?>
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
            (Total: <?= number_format($total_logs) ?> logs)
          </div>
        <?php endif; ?>
      </div>

    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>