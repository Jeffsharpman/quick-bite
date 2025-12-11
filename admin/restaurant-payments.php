<?php
$title = 'QuickBite - Payments';
require_once 'layout/header.php';

// === USER STATISTICS ===
$total_transaction = $pdo->query("SELECT COUNT(*) FROM payment_transactions")->fetchColumn();
$successful_transaction = $pdo->query("SELECT COUNT(*) FROM payment_transactions WHERE status = 'success'")->fetchColumn();
$failed_transaction = $pdo->query("SELECT COUNT(*) FROM payment_transactions WHERE status IN ('failed', 'pending', 'abandoned', 'cancelled', 'refunded')")->fetchColumn();
$new_transaction_today = $pdo->query("SELECT COUNT(*) FROM payment_transactions WHERE status = 'success' AND DATE(paid_at) = CURDATE()")->fetchColumn();

// === PAGINATION ===
$per_page = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$total_pages = ceil($total_transaction / $per_page);

// === FETCH TRANSACTIONS ===
$stmt = $pdo->prepare("
    SELECT pt.*, o.order_code, u.name AS customer_name
    FROM payment_transactions pt
    LEFT JOIN orders o ON pt.order_id = o.id
    LEFT JOIN users u ON pt.user_id = u.id
    ORDER BY pt.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Payments & Transactions</h1>
        <a href="export-payments.php" class="add-dish-btn">
          <i class="fas fa-download"></i> Export CSV
        </a>
      </div>

      <!-- Stats Cards -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon text-primary"><i class="fas fa-receipt"></i></div>
          <div>
            <h3><?= number_format($total_transaction) ?></h3>
            <p>Total Transactions</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon text-success"><i class="fas fa-check-circle"></i></div>
          <div>
            <h3><?= number_format($successful_transaction) ?></h3>
            <p>Successful</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon text-danger"><i class="fas fa-times-circle"></i></div>
          <div>
            <h3><?= number_format($failed_transaction) ?></h3>
            <p>Failed / Pending</p>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon text-info"><i class="fas fa-calendar-day"></i></div>
          <div>
            <h3><?= number_format($new_transaction_today) ?></h3>
            <p>Today Successful</p>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="controls">
        <div class="filter-select">
          <select id="statusFilter" onchange="filterTable()">
            <option value="">All Status</option>
            <option value="success">Success</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
            <option value="abandoned">Abandoned</option>
            <option value="cancelled">Cancelled</option>
            <option value="refunded">Refunded</option>
          </select>
          <i class="fas fa-filter"></i>
        </div>
      </div>

      <!-- Transactions Table -->
      <div class="section-card mt-5">
        <div class="section-header">
          <h2><i class="fas fa-history"></i> Recent Transactions</h2>
          <p>Complete payment history across all gateways</p>
        </div>

        <?php if (empty($transactions)): ?>
          <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> No transactions found.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover" id="transactionsTable">
              <thead>
                <tr>
                  <th>Ref ID</th>
                  <th>Order</th>
                  <th>Customer</th>
                  <th>Amount</th>
                  <th>Gateway</th>
                  <th>Method</th>
                  <th>Status</th>
                  <th>Paid At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($transactions as $t): ?>
                  <tr data-status="<?= strtolower($t['status']) ?>">
                    <td><code><?= htmlspecialchars($t['gateway_reference']) ?></code></td>
                    <td>#<?= htmlspecialchars($t['order_code'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($t['customer_name'] ?? 'Guest') ?></td>
                    <td><strong>₦<?= number_format($t['amount'], 2) ?></strong></td>
                    <td>
                      <span class="gateway-badge <?= $t['gateway'] ?>">
                        <?= strtoupper($t['gateway']) ?>
                      </span>
                    </td>
                    <td><?= ucfirst($t['payment_method']) ?></td>
                    <td>
                      <?php
                      $status = $t['status'];
                      $badge = match($status) {
                        'success' => 'status-success',
                        'pending' => 'status-pending',
                        'failed' => 'status-failed',
                        'abandoned' => 'status-abandoned',
                        'cancelled' => 'status-cancelled',
                        'refunded' => 'status-refunded',
                        default => 'status-pending'
                      };
                      ?>
                      <span class="order-status <?= $badge ?>"><?= ucfirst($status) ?></span>
                    </td>
                    <td><?= $t['paid_at'] ? date('M j, Y H:i', strtotime($t['paid_at'])) : '-' ?></td>
                    <td class="table-actions">
                      <a href="view-transaction.php?id=<?= $t['id'] ?>" class="btn-sm btn-view">
                        <i class="fas fa-eye"></i>
                      </a>
                      <?php if ($t['status'] === 'success'): ?>
                        <a href="refund.php?id=<?= $t['id'] ?>" class="btn-sm btn-warning" onclick="return confirm('Issue refund for this transaction?')">
                          <i class="fas fa-undo"></i>
                        </a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <?php if ($total_pages > 1): ?>
            <nav aria-label="Transactions pagination" class="mt-4">
              <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                  <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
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

                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                  <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                </li>
              </ul>
            </nav>
          <?php endif; ?>

          <div class="text-center text-muted small mt-3">
            Showing page <?= $page ?> of <?= $total_pages ?>
            (Total: <?= number_format($total_transaction) ?> transactions)
          </div>
        <?php endif; ?>
      </div>

      <!-- Payment Gateways Toggle -->
      <div class="settings-card" style="margin-top:2rem;">
        <h3><i class="fas fa-credit-card"></i> Active Payment Gateways</h3>
        <div class="toggle-group">
          <span>Paystack</span>
          <div class="availability-toggle active"></div>
        </div>
        <div class="toggle-group">
          <span>Flutterwave</span>
          <div class="availability-toggle"></div>
        </div>
        <div class="toggle-group">
          <span>Stripe</span>
          <div class="availability-toggle"></div>
        </div>
      </div>
    </section>
  </main>
</div>

<script>
// Simple client-side filter
function filterTable() {
  const filter = document.getElementById('statusFilter').value.toLowerCase();
  const rows = document.querySelectorAll('#transactionsTable tbody tr');

  rows.forEach(row => {
    const status = row.getAttribute('data-status');
    row.style.display = (filter === '' || status === filter) ? '' : 'none';
  });
}
</script>

<?php require_once 'layout/footer.php'; ?>