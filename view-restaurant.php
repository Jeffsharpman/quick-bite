<?php
$title = 'QuickBite - View Restaurant';
require_once 'layout/header.php';

$query = "SELECT 
    id,  
    name, 
    description,
    phone_number,
    address,
    logo,
    cover_image,
    opening_hours,
    closing_hours,
    minimum_order,
    delivery_fee
FROM restaurants
WHERE id = :id";

$stmt = $pdo->prepare($query);
$stmt->execute(['id' => $restaurantId]);
$restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$restaurant) {
    redirect('index.php');
}

function fetchItems($pdo, $table, $restaurantId) {
    $query = "SELECT id, category_id, name, description, price, image
              FROM $table
              WHERE restaurant_id = :id
              ORDER BY category_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $restaurantId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$menuItems = fetchItems($pdo, 'menu', $restaurantId);
$addonItems = fetchItems($pdo, 'addons', $restaurantId);


$reviewsQuery = "SELECT 
    user_id,
    rating,
    comment,
    created_at
FROM reviews
WHERE restaurant_id = :id
AND status = 'approved'
ORDER BY created_at DESC
LIMIT 10";

$reviewsStmt = $pdo->prepare($reviewsQuery);
$reviewsStmt->execute(['id' => $restaurantId]);
$reviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);

$avgRating = 4.6; 
$reviewCount = count($reviews);

$isOpen = true; 

$deliveryTime = '30–45 min';
$deliveryFee = $restaurant['delivery_fee'];
$minOrder = $restaurant['minimum_order'];


$mapUrl = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.184843845345!2d-74.005941685113!3d40.712775979329!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDAnMTUuMiJX!5e0!3m2!1sen!2sus!4v1634567890123"; 

?>

<!-- Restaurant Header -->
  <section class="hero-section restaurants-hero">
    <div class="hero">
      <!-- Full-size hero image (visible in markup) -->
      <img 
        src="uploads/restaurant/<?= htmlspecialchars($restaurant['cover_image']) ?>" 
        alt="Delicious food hero background" 
        class="hero-bg-image"
      />

      <!-- Dark overlay -->
      <div class="hero-overlay"></div>

      <div class="container">
        <div class="container header-content">
          <h1 class="restaurant-title"><?= htmlspecialchars($restaurant['name']) ?></h1>
          <p class="restaurant-meta">
            <span><?= htmlspecialchars($restaurant['description']) ?></span>
          </p>
          <div class="restaurant-rating">
            <i class="fas fa-star"></i> <?= number_format($avgRating, 1) ?> (<?= $reviewCount ?>+ ratings)
          </div>
        </div>
      </div>
    </div>
  </section>

<div class="container">
  <main>
    <!-- Restaurant Info Cards -->
    <section class="restaurant-info">
      <div class="info-grid">
        <div class="info-card">
          <h3><i class="fas fa-clock"></i> Opening Hours</h3>
          <p><strong>Monday – Thursday:</strong> <?= htmlspecialchars($restaurant['opening_hours']) ?></p>
          <!-- TODO: Make hours dynamic if stored separately -->
          <p><strong>Friday – Saturday:</strong> <?= htmlspecialchars($restaurant['opening_hours']) ?></p>
          <p><strong>Sunday:</strong> <?= htmlspecialchars($restaurant['opening_hours']) ?></p>
          <p class="status-open">● <?= $isOpen ? 'Open now' : 'Closed' ?></p>
        </div>

        <div class="info-card">
          <h3><i class="fas fa-truck"></i> Delivery Info</h3>
          <p><strong>Delivery Time:</strong> <?= $deliveryTime ?></p>
          <p><strong>Delivery Fee:</strong> <span class="delivery-free"><?= $deliveryFee ?></span></p>
          <p><strong>Minimum Order:</strong> $<?= number_format($restaurant['minimum_order'], 2) ?></p>
        </div>

        <div class="info-card">
          <h3><i class="fas fa-map-marker-alt"></i> Location</h3>
          <p><?= htmlspecialchars($restaurant['address']) ?></p>
          <iframe src="<?= $mapUrl ?>" class="map-frame" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </section>

    <!-- Menu -->
    <section class="menu-section">
      <h2 class="category-title">Full Menu</h2>

      <?php if (!empty($menuItems)): ?>
          <div class="menu-category">
            <div class="menu-items">
              <?php foreach ($menuItems as $item): ?>
                <?php 
                  $catId = $item['category_id'];
                  $sql = "SELECT name FROM categories WHERE restaurant_id = :restaurant_id AND id = :id;"; 
                  $cat = $pdo->prepare($sql);
                  $cat->execute([':restaurant_id' => $restaurantId, ':id' => $catId]);
                  $catResult = $cat->fetch(PDO::FETCH_ASSOC);
                  $catName = $catResult['name'];
                  $image = 'uploads/dishes/' . htmlspecialchars($item['image']);
                  $badgeClass = ''; // Assuming no badge, or set based on data e.g., 'new' or 'popular'
                  $badgeText = '';
                  // if (isset($item['is_new'])) $badgeClass = 'new'; $badgeText = 'New';
                  $isLoggedIn = isLoggedIn(); // Use the function from includes
                ?>
                <div class="menu-card-regular">
                  <div class="img-box">
                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                    
                    <?php if (!empty($badgeClass)): ?>
                      <div class="badge <?= $badgeClass ?>"><?= $badgeText ?></div>
                    <?php endif; ?>
                    
                    <div class="delivery-time">
                      <?php 
                        // Assuming delivery_time from restaurant or item, fallback to sample
                        echo isset($item['delivery_time']) ? htmlspecialchars($item['delivery_time']) : '30-45 min'; 
                      ?>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="header">
                      <h3 class="title"><?= htmlspecialchars($item['name']) ?></h3>
                      <div class="veg-indicator <?= isset($item['veg']) && $item['veg'] == 1 ? 'veg' : 'nonveg' ?>">
                        <?= isset($item['veg']) && $item['veg'] == 1 ? 'V' : 'NV' ?>
                      </div>
                    </div>
                    <h3 class="category"><?= htmlspecialchars($catName) ?></h3>
                    <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="bottom-bar">
                      <div class="price">$ <?= number_format($item['price'], 2) ?></div>
                                          
                      <button class="add-to-cart-btn"
                          <?= !$isLoggedIn ? 'disabled' : '' ?>
                          title="<?= !$isLoggedIn ? 'Login to add to cart' : 'Add this item to your cart' ?>"
                          data-id="<?= htmlspecialchars($item['id']) ?>"
                          data-name="<?= htmlspecialchars($item['name']) ?>"
                          data-price="<?= htmlspecialchars($item['price']) ?>"
                          data-restaurant-id="<?= htmlspecialchars($restaurant['id'] ?? NULL) ?>"
                          data-branch-id="<?= htmlspecialchars($branch_id ?? NULL) ?>"
                          data-image="<?= $image ?>">
                        <span class="text">Add to Cart</span>
                        <span class="loading" style="display:none;">Adding...</span>
                        <span class="added" style="display:none;">Added!</span>
                      </button>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
      <?php else: ?>
        <p>No menu items available.</p>
      <?php endif; ?>
    </section>

      <section class="menu-section">
      <h2 class="category-title">Addons</h2>
        <?php if (!empty($addonItems)): ?>
          <div class="menu-category">
            <div class="menu-items">
              <?php foreach ($addonItems as $item): ?>
                <?php 
                  $catId = $item['category_id'];
                  $sql = "SELECT name FROM categories WHERE restaurant_id = :restaurant_id AND id = :id;"; 
                  $cat = $pdo->prepare($sql);
                  $cat->execute([':restaurant_id' => $restaurantId, ':id' => $catId]);
                  $catResult = $cat->fetch(PDO::FETCH_ASSOC);
                  $catName = $catResult['name'];
                  $image = 'uploads/dishes/' . htmlspecialchars($item['image']);
                  $badgeClass = ''; // Assuming no badge, or set based on data e.g., 'new' or 'popular'
                  $badgeText = '';
                  // if (isset($item['is_new'])) $badgeClass = 'new'; $badgeText = 'New';
                  $isLoggedIn = isLoggedIn(); // Use the function from includes
                ?>
                <div class="menu-card-regular">
                  <div class="img-box">
                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                    
                    <?php if (!empty($badgeClass)): ?>
                      <div class="badge <?= $badgeClass ?>"><?= $badgeText ?></div>
                    <?php endif; ?>
                    
                    <div class="delivery-time">
                      <?php 
                        // Assuming delivery_time from restaurant or item, fallback to sample
                        echo isset($item['delivery_time']) ? htmlspecialchars($item['delivery_time']) : '30-45 min'; 
                      ?>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="header">
                      <h3 class="title"><?= htmlspecialchars($item['name']) ?></h3>
                      <div class="veg-indicator <?= isset($item['veg']) && $item['veg'] == 1 ? 'veg' : 'nonveg' ?>">
                        <?= isset($item['veg']) && $item['veg'] == 1 ? 'V' : 'NV' ?>
                      </div>
                    </div>
                    <h3 class="category"><?= htmlspecialchars($catName) ?></h3>
                    <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="bottom-bar">
                      <div class="price">$ <?= number_format($item['price'], 2) ?></div>
                                          
                      <button class="add-to-cart-btn"
                          <?= !$isLoggedIn ? 'disabled' : '' ?>
                          title="<?= !$isLoggedIn ? 'Login to add to cart' : 'Add this item to your cart' ?>"
                          data-id="<?= htmlspecialchars($item['id']) ?>"
                          data-name="<?= htmlspecialchars($item['name']) ?>"
                          data-price="<?= htmlspecialchars($item['price']) ?>"
                          data-restaurant-id="<?= htmlspecialchars($restaurant['id'] ?? NULL) ?>"
                          data-branch-id="<?= htmlspecialchars($branch_id ?? NULL) ?>"
                          data-image="<?= $image ?>">
                        <span class="text">Add to Cart</span>
                        <span class="loading" style="display:none;">Adding...</span>
                        <span class="added" style="display:none;">Added!</span>
                      </button>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
      <?php else: ?>
        <p>No menu items available.</p>
      <?php endif; ?>
      </section>

    <!-- Reviews Section -->
    <section class="reviews-section">
      <h2>Customer Reviews (<?= $reviewCount ?>)</h2>

      <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
          <?php 
            $reviewUserId = $review['user_id'];
            $sql = "SELECT name FROM users WHERE id = $reviewUserId;";
            $userInfo = $pdo->prepare($sql);
            $userInfo->execute();
            $user = $userInfo->fetch(PDO::FETCH_ASSOC); ?>
          <div class="review">
            <div class="review-header">
              <span class="reviewer"><?= htmlspecialchars($user['name']) ?></span>
              <span class="review-rating">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="<?= $i <= $review['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                <?php endfor; ?>
              </span>
            </div>
            <p><?= htmlspecialchars($review['comment']) ?></p>
            <small><?= date('M d, Y', strtotime($review['created_at'])) ?></small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No reviews yet.</p>
      <?php endif; ?>
    </section>
  </main>
</div>


<script src="assets/js/jquery.js"></script>
<script src="assets/js/cart.js"></script>

<?php
require_once 'layout/footer.php';
?>