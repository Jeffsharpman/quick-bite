<?php
$title = 'QuickBite - Branch Details';
require_once 'layout/header.php';

$branchId = $_GET['id'] ?? 0;
if (!$branchId || !is_numeric($branchId)) {
    die('Invalid branch ID.');
}

// Fetch branch details
try {
    $stmt = $pdo->prepare("
        SELECT b.*, r.name as restaurant_name 
        FROM branches b
        JOIN restaurants r ON b.restaurant_id = r.id
        WHERE b.id = ? AND b.restaurant_id = ?
    ");
    $stmt->execute([$branchId, $restaurantId]);
    $branch = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$branch) {
        die('Branch not found or you do not have access.');
    }
} catch (Exception $e) {
    die('Error loading branch details.');
}

// Parse opening hours (assuming stored as JSON: {"mon":"09:00-22:00", ...})
$openingHours = [];
if (!empty($branch['opening_hours'])) {
    $openingHours = json_decode($branch['opening_hours'], true) ?: [];
}

$days = ['mon' => 'Monday', 'tue' => 'Tuesday','wed' => 'Wednesday','thu' => 'Thursday',
         'fri' => 'Friday','sat' => 'Saturday','sun' => 'Sunday'];
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page">
    <div class="container">

      <a href="restaurant-branches.php" class="back-link mb-4 d-inline-block">
        Back to Branches
      </a>

      <!-- Branch Header with Cover -->
      <div class="branch-header position-relative rounded-4 overflow-hidden mb-5 shadow-lg">
        <img src="<?= $branch['cover_image'] && $branch['cover_image'] !== 'default-branch.jpg' 
            ? '../uploads/branches/' . htmlspecialchars($branch['cover_image']) 
            : '../assets/img/default-branch-cover.jpg' ?>" 
             alt="<?= htmlspecialchars($branch['branch_name']) ?>" 
             class="w-100" style="height: 300px; object-fit: cover;">

        <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white" 
             style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
          <h1 class="display-5 fw-bold mb-1"><?= htmlspecialchars($branch['branch_name']) ?></h1>
          <p class="mb-0 opacity-90">
            <i class="fas fa-map-marker-alt me-2"></i>
            <?= htmlspecialchars($branch['address_line1']) ?>
            <?= $branch['address_line2'] ? ', ' . htmlspecialchars($branch['address_line2']) : '' ?>,
            <?= htmlspecialchars($branch['city']) ?>, <?= htmlspecialchars($branch['state']) ?>
          </p>
        </div>

        <!-- Status Badge -->
        <div class="position-absolute top-0 end-0 m-4">
          <span class="badge bg-<?= $branch['is_active'] ? 'success' : 'secondary' ?> fs-6 px-4 py-2">
            <?= $branch['is_active'] ? 'Active' : 'Inactive' ?>
          </span>
        </div>
      </div>

      <div class="row g-5">

        <!-- Left Column: Info Cards -->
        <div class="col-lg-8">

          <!-- Contact & Manager -->
          <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="fas fa-store me-2"></i> Branch Information</h5>
            </div>
            <div class="card-body">
              <div class="row g-4">
                <div class="col-md-6">
                  <strong><i class="fas fa-phone-alt text-primary me-2"></i> Phone</strong>
                  <p class="mb-0"><?= htmlspecialchars($branch['phone_number']) ?></p>
                </div>
                <div class="col-md-6">
                  <strong><i class="fas fa-envelope text-primary me-2"></i> Email</strong>
                  <p class="mb-0"><?= $branch['email'] ? htmlspecialchars($branch['email']) : '<em>Not set</em>' ?></p>
                </div>
                <div class="col-md-6">
                  <strong><i class="fas fa-user-tie text-primary me-2"></i> Manager</strong>
                  <p class="mb-0"><?= $branch['manager_name'] ? htmlspecialchars($branch['manager_name']) : '<em>No manager assigned</em>' ?></p>
                </div>
                <div class="col-md-6">
                  <strong><i class="fas fa-chair text-primary me-2"></i> Seating Capacity</strong>
                  <p class="mb-0"><?= $branch['seating_capacity'] ?: '—' ?> seats</p>
                </div>
                <div class="col-md-6">
                  <strong><i class="fas fa-car text-primary me-2"></i> Drive-Thru</strong>
                  <p class="mb-0">
                    <span class="badge bg-<?= $branch['has_drive_thru'] ? 'success' : 'light text-dark' ?> px-3 py-2">
                      <?= $branch['has_drive_thru'] ? 'Available' : 'Not Available' ?>
                    </span>
                  </p>
                </div>
                <div class="col-md-6">
                  <strong><i class="fas fa-calendar-alt text-primary me-2"></i> Established</strong>
                  <p class="mb-0">
                    <?= $branch['established_date'] 
                        ? date('F j, Y', strtotime($branch['established_date'])) 
                        : 'Not set' ?>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Opening Hours -->
          <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
              <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Opening Hours</h5>
            </div>
            <div class="card-body">
              <?php if (!empty($openingHours)): ?>
                <div class="row">
                  <?php foreach ($days as $key => $day): ?>
                    <div class="col-6 col-md-4 mb-3">
                      <strong><?= $day ?></strong><br>
                      <span class="text-muted">
                        <?= isset($openingHours[$key]) && $openingHours[$key] 
                            ? str_replace('-', ' – ', $openingHours[$key]) 
                            : 'Closed' ?>
                      </span>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <p class="text-muted mb-0">No opening hours set yet.</p>
              <?php endif; ?>
            </div>
          </div>

        </div>

        <!-- Right Column: Actions & Map -->
        <div class="col-lg-4">

          <!-- Quick Actions -->
          <div class="card mb-4 shadow-sm">
            <div class="card-body text-center">
              <h5>Manage Branch</h5>
              <div class="d-grid gap-3 mt-3">
                <a href="edit-branch.php?id=<?= $branchId ?>" class="btn btn-primary">
                  <i class="fas fa-edit me-2"></i> Edit Branch
                </a>
                <a href="branch-menu.php?id=<?= $branchId ?>" class="btn btn-outline-primary">
                  <i class="fas fa-utensils me-2"></i> View Menu
                </a>
                <a href="branch-orders.php?id=<?= $branchId ?>" class="btn btn-outline-success">
                  <i class="fas fa-shopping-bag me-2"></i> View Orders
                </a>
                <button class="btn btn-outline-danger" 
                        onclick="if(confirm('Deactivate this branch? It will stop receiving orders.')) 
                                 location.href='toggle-branch.php?id=<?= $branchId ?>&action=deactivate'">
                  <i class="fas fa-power-off me-2"></i> 
                  <?= $branch['is_active'] ? 'Deactivate' : 'Re-activate' ?>
                </button>
              </div>
            </div>
          </div>

          <!-- Mini Map (Optional - Static) -->
          <div class="card shadow-sm">
            <div class="card-header">
              <h6 class="mb-0"><i class="fas fa-map me-2"></i>Location</h6>
            </div>
            <div class="card-body p-0">
              <iframe 
                width="100%" 
                height="250" 
                style="border:0; border-radius: 0 0 12px 12px;" 
                loading="lazy" 
                allowfullscreen 
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=<?= urlencode($branch['address_line1'] . ', ' . $branch['city'] . ', ' . $branch['state']) ?>">
              </iframe>
            </div>
          </div>

        </div>
      </div>

      <!-- Footer Info -->
      <div class="text-center text-muted mt-5">
        <small>
          Last updated: <?= date('M j, Y \a\t g:i A', strtotime($branch['last_updated'])) ?><br>
          Branch ID: #<?= $branch['id'] ?> • Restaurant: <?= htmlspecialchars($branch['restaurant_name']) ?>
        </small>
      </div>

    </div>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>

<style>
.branch-header {
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}
.branch-header img {
  transition: transform 0.4s;
}
.branch-header:hover img {
  transform: scale(1.05);
}
.card {
  border: none;
  border-radius: 12px;
  overflow: hidden;
}
</style>