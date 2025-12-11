<?php
$title = 'QuickBite - Content Management';
require_once 'layout/header.php';

// Fetch all banners
$stmt = $pdo->prepare("
    SELECT b.*, r.name as restaurant_name 
    FROM banners b 
    LEFT JOIN restaurants r ON b.restaurant_id = r.id 
    ORDER BY b.position, b.created_at DESC
");
$stmt->execute();
$banners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Content Management</h1>
        <a href="add-banner.php"class="btn-primary">
          <i class="fas fa-plus"></i> Add New Banner
        </a>
      </div>

      <!-- Tabs -->
      <ul class="nav-tabs">
        <li class="active"><i class="fas fa-images"></i> Banners <span class="badge"><?= count($banners) ?></span></li>
        <li><i class="fas fa-file-alt"></i> Pages</li>
        <li><i class="fas fa-blog"></i> Blog</li>
      </ul>

      <!-- Banners Grid -->
      <div class="section-card">
        <div class="section-header">
          <h2>Active Banners</h2>
          <p>Manage promotional banners across your platform</p>
        </div>

        <?php if (empty($banners)): ?>
          <div class="alert alert-info text-center">
            <i class="fas fa-images fa-3x mb-3" style="opacity:0.3"></i>
            <p>No banners yet. Click "Add New Banner" to get started!</p>
          </div>
        <?php else: ?>
          <div class="banners-grid">
            <?php foreach ($banners as $banner): ?>
              <div class="banner-card" data-id="<?= $banner['id'] ?>">
                <div class="banner-image">
                  <img src="../uploads/banners/<?= htmlspecialchars($banner['image']) ?>" alt="<?= htmlspecialchars($banner['title']) ?>">
                  <div class="banner-overlay">
                    <span class="position-badge"><?= ucfirst($banner['position']) ?></span>
                  </div>
                </div>

                <div class="banner-content">
                  <h3><?= htmlspecialchars($banner['title']) ?></h3>
                  <p><?= htmlspecialchars($banner['description'] ?: 'No description') ?></p>

                  <?php if ($banner['link']): ?>
                    <a href="<?= htmlspecialchars($banner['link']) ?>" target="_blank" class="banner-link">
                      <i class="fas fa-external-link-alt"></i> <?= parse_url($banner['link'], PHP_URL_HOST) ?>
                    </a>
                  <?php endif; ?>

                  <div class="banner-meta">
                    <small>
                      <i class="fas fa-store"></i> <?= htmlspecialchars($banner['restaurant_name'] ?? 'All Restaurants') ?>
                    </small>
                    <small>•</small>
                    <small><i class="fas fa-clock"></i> <?= date('M j, Y', strtotime($banner['created_at'])) ?></small>
                  </div>
                </div>

                <div class="banner-actions">
                  <!-- Toggle Active Status -->
                  <?php if ($banner['active']): ?>
                    <a href="toggle-banner.php?id=<?= $banner['id'] ?>&&status=0" class="toggle-switch <?= $banner['active'] ? 'active' : '' ?>">
                        <span class="slider"></span>
                    </a>
                  <?php else: ?>
                    <a href="toggle-banner.php?id=<?= $banner['id'] ?>&&status=1" class="toggle-switch <?= $banner['active'] ? 'active' : '' ?>">
                        <span class="slider"></span>
                    </a>
                  <?php endif; ?>

                  <div class="banner-btns">
                    <a href="add-banner.php?id=<?= $banner['id'] ?>"class="btn-sm btn-view"><i class="fas fa-edit"></i></a>
                    <a href="delete-banner.php?id=<?= $banner['id'] ?>" class="btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>
</div>


<?php require_once 'layout/footer.php'; ?>