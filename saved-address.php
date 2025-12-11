<?php
$title = 'QuickBite - Saved Addresses';
require_once 'layout/header.php';

if (isset($_SESSION['userId'])):

?>

    <main class="profile-page">
      <section class="profile-section container">
        <header class="page-header">
          <h1>Saved Addresses</h1>
          <p>Manage where you want food delivered</p>
        </header>

        
        <div class="addresses-container">
 

  <?php
  // Example query - replace with your actual query
  $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
  $stmt->execute([$_SESSION['userId']]);
  $addresses = $stmt->fetchAll();

  foreach ($addresses as $addr):
  ?>
    <article class="address-card <?= $addr['is_default'] ? 'default' : '' ?>">
      <header class="address-header">
        <h3 class="address-title">
          <i class="fas fa-map-marker-alt"></i>
          <?= htmlspecialchars($addr['title']) ?>
        </h3>
        <span class="d-badge <?= $addr['is_default'] ? 'default-badge' : '' ?>">
          <?= $addr['is_default'] ? 'Default' : 'Secondary' ?>
        </span>
      </header>

      <section class="address-details">
        <p class="address-line">
          <strong>Street:</strong> <?= htmlspecialchars($addr['street']) ?>
        </p>
        <p class="address-line">
          <?= htmlspecialchars($addr['city']) ?>, 
          <?= htmlspecialchars($addr['state']) ?> 
          <?= htmlspecialchars($addr['zip_code']) ?>
        </p>
        <p class="address-line">
          <strong>Country:</strong> <?= htmlspecialchars($addr['country']) ?>
        </p>
      </section>

      <footer class="address-footer">
        <small class="text-muted">
          Added: <?= date('M d, Y', strtotime($addr['created_at'])) ?>
        </small>
        <div class="address-actions">
          <a href="edit-address.php?id=<?= $addr['id'] ?>" class="btn-sm btn-edit">
            <i class="fas fa-edit"></i> Edit
          </a>
          <?php if (!$addr['is_default']): ?>
            <a href="set-default-address.php?id=<?= $addr['id'] ?>" class="btn-sm btn-default">
              Set Default
            </a>
          <?php endif; ?>
          <a href="delete-address.php?id=<?= $addr['id'] ?>" 
             class="btn-sm btn-delete" 
             onclick="return confirm('Delete this address?')">
            <i class="fas fa-trash"></i> Delete
          </a>
        </div>
      </footer>
    </article>
  <?php endforeach; ?>
</div>

<!-- Add New Address Button -->
<div class="add-new-address">
  <a href="add-address.php" class="btn-primary">
    <i class="fas fa-plus"></i> Add New Address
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
      <h1>Address Setting</h1>
      <p>Manage your addrerss settings</p>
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