<?php
$title = 'QuickBite - All Branches';
require_once 'layout/header.php';

// Fetch all branches with restaurant name
$query = "SELECT b.*, r.name, r.cover_image AS restaurant_name 
          FROM branches b 
          JOIN restaurants r ON b.restaurant_id = r.id 
          WHERE b.restaurant_id = $restaurantId
          ORDER BY b.branch_name ASC";

$stmt = $pdo->prepare($query);
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Main Content -->
<main class="branches-page">

 

  <section class="hero-section restaurants-hero">
    <div class="hero">
      <!-- Full-size hero image (visible in markup) -->
      <img 
                src="./uploads/restaurant/<?= htmlspecialchars($resultRest['cover_image']) ?>" 
        alt="Delicious food hero background" 
        class="hero-bg-image"
      />

      <!-- Dark overlay -->
      <div class="hero-overlay"></div>

      <div class="container">
        <div class="container header-content">
           <div class="hero-content">
              <h1 class="page-title"><?= htmlspecialchars($restaurantName) ?> Locations</h1>
              <p>Find your nearest branch and enjoy delicious meals</p>
            </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Branches Section -->
  <section class="branches-section">
  
  <div class="container">
    <?php if (empty($branches)): ?>
      <div class="empty-state">
        <i class="fas fa-store-slash"></i>
        <h3>No Branches Available</h3>
        <p>This restaurant hasn't added any branches yet.</p>
      </div>
    <?php else: ?>
      <div class="branch-grid">
        <?php foreach ($branches as $branch): ?>
          <article class="branch-card">
            <!-- Cover Image -->
            <div class="branch-cover">
              <img src="./uploads/branches/<?= htmlspecialchars($branch['cover_image'] ?? 'default-branch.jpg') ?>" 
                   alt="<?= htmlspecialchars($branch['branch_name']) ?> branch" 
                   loading="lazy">
              <div class="cover-overlay">
                <span class="open-status <?= $branch['is_active'] ? 'open' : 'closed' ?>">
                  <i class="fas fa-circle"></i>
                  <?= $branch['is_active']  ? 'Open Now' : 'Closed' ?>
                </span>
              </div>
              <?php if ($branch['has_drive_thru']): ?>
                <div class="drive-thru-badge">
                  <i class="fas fa-car-side"></i> Drive-Thru
                </div>
              <?php endif; ?>
            </div>

            <!-- Card Content -->
            <div class="branch-content">
              <h3 class="branch-name"><?= htmlspecialchars($branch['branch_name']) ?></h3>
              
              <div class="branch-meta">
                <div class="meta-item">
                  <i class="fas fa-map-marker-alt"></i>
                  <span><?= htmlspecialchars($branch['city'] . ', ' . $branch['state']) ?></span>
                </div>
                <div class="meta-item">
                  <i class="fas fa-clock"></i>
                  <span><?= htmlspecialchars($branch['opening_hours'] ?? 'Hours not set') ?></span>
                </div>
                <?php if ($branch['seating_capacity']): ?>
                  <div class="meta-item">
                    <i class="fas fa-chair"></i>
                    <span><?= $branch['seating_capacity'] ?> Seats</span>
                  </div>
                <?php endif; ?>
              </div>

              <div class="branch-actions">
                <!-- <a href="branch-details.php?id=<?= $branch['id']?>" class="btn-view">
                  View Details <i class="fas fa-arrow-right"></i>
                </a> -->
                <a href="https://maps.google.com/?q=<?= urlencode($branch['address_line1'] . ' ' . $branch['city']) ?>" 
                   target="_blank" class="btn-directions">
                  <i class="fas fa-directions"></i> Get Directions
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
</main>

<?php
require_once 'layout/footer.php';
?>