<?php
$title = 'QuickBite - Payment Methods';
require_once 'layout/header.php';

if (isset($_SESSION['userId'])):

  $id = $_SESSION['userId'];

  $query = "SELECT *
  FROM payment_methods u
  WHERE u.user_id = $id;";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

  <main class="profile-page">
    <section class="profile-section container">
      <header class="page-header">
        <h1>Payment Methods</h1>
        <p>Manage cards & other payment options</p>
      </header>

      <?php if ($paymentMethods):?>
      <div class="payments-list">
        <?php foreach ($paymentMethods as $pm): ?>
          <article class="payment-card <?= $pm['is_default'] ? 'default' : '' ?>">
            <header class="payment-header">
              <h3 class="payment-title">
                <i class="fas fa-<?= $pm['type'] === 'card' ? 'credit-card' : 'university' ?>"></i>
                <?= ucfirst(str_replace('_', ' ', $pm['type'])) ?>
              </h3>
              <span class="d-badge <?= $pm['is_default'] ? 'default-badge' : '' ?>">
                <?= $pm['is_default'] ? 'Default' : 'Secondary' ?>
              </span>
            </header>

            <section class="payment-details">
              <?php $details = json_decode($pm['details'], true); ?>
              <?php if ($pm['type'] === 'card'): ?>
                <p class="payment-line">
                  <strong>Card:</strong> **** **** **** <?= htmlspecialchars($details['last_four'] ?? 'XXXX') ?>
                </p>
                <p class="payment-line">
                  <strong>Expiry:</strong> <?= htmlspecialchars($details['expiry'] ?? 'MM/YY') ?>
                </p>
              <?php elseif ($pm['type'] === 'bank_transfer'): ?>
                <p class="payment-line">
                  <strong>Bank:</strong> <?= htmlspecialchars($details['bank_name'] ?? '') ?>
                </p>
                <p class="payment-line">
                  <strong>Account:</strong> **** <?= htmlspecialchars($details['account_number_last4'] ?? 'XXXX') ?>
                </p>
              <?php endif; ?>
            </section>

            <footer class="payment-footer">
              <small class="text-muted">
                Added: <?= date('M d, Y', strtotime($pm['created_at'])) ?>
              </small>
              <div class="payment-actions">
                <a href="edit-payment.php?id=<?= $pm['id'] ?>" class="btn-sm btn-edit">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <?php if (!$pm['is_default']): ?>
                  <a href="set-default-payment.php?id=<?= $pm['id'] ?>" class="btn-sm btn-default">
                    Set Default
                  </a>
                <?php endif; ?>
                <a href="delete-payment.php?id=<?= $pm['id'] ?>" 
                  class="btn-sm btn-delete" 
                  onclick="return confirm('Delete this payment method?')">
                  <i class="fas fa-trash"></i> Delete
                </a>
              </div>
            </footer>
          </article>
        <?php endforeach; ?>
      </div>
      <?php else:?>
        <h2>Add your first payment method</h2>
      <?php endif; ?>

<!-- Add New Payment Button (if not using inline form) -->
<div class="add-new-payment">
  <a href="./payment.php" class="btn-primary">
    <i class="fas fa-plus"></i> Add New Payment Method
  </a>
</div>
    </section>
  </main>

  <?php else:?>

  <!-- Main Content -->
<main class="profile-page">
  <section class="profile-section container">
    <!-- Page Header -->
    <header class="page-header">
      <h1>Payment Setting</h1>
      <p>Manage your payment settings</p>
    </header>

    <nav class="settings-list" aria-label="Account settings">
      <a href="login.php" class="setting-item">
        <i class="fa fa-sign-in-alt" aria-hidden="true"></i>
        <div class="setting-content">
          <h3>Login</h3>
          <p>Login to gain full access</p>
        </div>
        <i class="fa fa-chevron-right" aria-hidden="true"></i>
      </a>
    </nav>
  </section>
</main>

<?php
endif;

require_once 'layout/footer.php';?>