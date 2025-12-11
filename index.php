<?php
require_once 'includes/db.php';
require_once 'includes/config_session.php';

$websiteName = 'QuickBites';
$websiteLogoPath = './uploads/site/site-logo-693327c1d2844.png';
$query = "SELECT *
FROM site_settings WHERE setting_key = 'site_name';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$siteName = $stmt->fetch(PDO::FETCH_ASSOC);
if ($siteName) {
  $websiteName = $siteName['setting_value'];
}
  
$query = "SELECT *
FROM site_settings WHERE setting_key = 'site_logo';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$siteName = $stmt->fetch(PDO::FETCH_ASSOC);
if ($siteName) {
  $websiteLogo = $siteName['setting_value'];
  $websiteLogoPath = 'uploads/site/' . $websiteLogo;
}

$title = 'Quickbites - All Restaurants';
if ($siteName) {
  $title = $websiteName .' - All Restaurants';
}


if (isset($_SESSION['restaurantId'])) {
    header('location: view-restaurant.php');
    exit;
}

// Fetch all restaurants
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
FROM restaurants;";

$stmt = $pdo->prepare($query);
$stmt->execute();

$restaurants = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?=$title ?></title>

  <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.css" />

  <!-- global -->
  <link rel="stylesheet" href="assets/global.css" />
  <link rel="stylesheet" href="assets/header.css" />
  <link rel="stylesheet" href="assets/index.css" />
</head>

<body>
    <header class="site-logo">
    <div class="logo-container">
      <a href="index.php" class="logo-section">
        <img class="logo-icon" src="<?=$websiteLogoPath ?>" alt="<?=$websiteName ?> Logo">
        <div>
          <h1><?=$websiteName ?></h1>
        </div>
      </a>
    </div>
  </header>


<!-- Main Content -->
<main class="home-page">

  <!-- Hero Section -->
  <section class="hero-section restaurants-hero">
    <div class="hero">
      <!-- Full-size hero image (visible in markup) -->
      <img 
        src="./uploads/site/logo-1765064525.png" 
        alt="Delicious food hero background" 
        class="hero-bg-image"
      />

      <!-- Dark overlay -->
      <div class="hero-overlay"></div>

      <div class="container">
        <div class="hero-content">
          <h2 class="page-title">Browse All Restaurants</h2>
          <p class="hero-subtitle">Discover delicious food from top restaurants, delivered fast</p>

          <form class="search-form" role="search" aria-label="Search restaurants or address">
            <i class="fa fa-search" aria-hidden="true"></i>
            <input 
              type="text" 
              class="search-input" 
              placeholder="Enter your address or restaurant name" 
              aria-label="Search for restaurants or delivery address"
            />
            <button type="submit" class="search-btn">
              <span>Search</span>
              <!-- <i class="fa fa-arrow-right"></i> -->
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories & Restaurants -->
  <section class="category-section">
    <div class="container">

      <!-- Category Tabs -->
      <div class="category-tabs" id="categories" role="tablist">
        <button class="category-badge active" data-category="all" role="tab" aria-selected="true">
          <i class="fa fa-utensils"></i> All
        </button>
        <button class="category-badge" data-category="pizza" role="tab">
          <i class="fa fa-pizza-slice"></i> Pizza
        </button>
        <button class="category-badge" data-category="burgers" role="tab">
          <i class="fa fa-hamburger"></i> Burgers
        </button>
        <button class="category-badge" data-category="desserts" role="tab">
          <i class="fa fa-ice-cream"></i> Desserts
        </button>
        <button class="category-badge" data-category="coffee" role="tab">
          <i class="fa fa-coffee"></i> Coffee
        </button>
      </div>

      <div class="page-hint">
        <p>Click on any restaurant to view menu & place order</p>
      </div>

      <!-- Restaurant Grid -->
      <div class="restaurant-grid" id="dish">

        <?php if (!empty($restaurants)): ?>
          <?php foreach ($restaurants as $restaurant): ?>
            <article class="restaurant-card">
              <a href="saved-restaurant.php?restaurant_id=<?= $restaurant['id'] ?>" class="restaurant-link">
                <div class="card-image-wrapper">
                  <img src="./uploads/restaurant/<?= htmlspecialchars($restaurant['cover_image']) ?>" alt="<?= htmlspecialchars($restaurant['name']) ?>" loading="lazy" />
                  <div class="overlay">
                    <div class="rating">
                      <i class="fas fa-star"></i>
                      <span>4.5</span> <!-- Assuming a sample rating; replace with actual if available -->
                      <span class="review-count">(200+)</span>
                    </div>
                  </div>
                </div>

                <div class="card-content">
                  <h3 class="card-title"><?= htmlspecialchars($restaurant['name']) ?></h3>
                  <p class="card-description"><?= htmlspecialchars($restaurant['description']) ?></p>
                  <div class="tags">
                    <!-- Sample tags; adjust based on actual data -->
                    <span class="tag">Fast Food</span>
                    <span class="tag">Delivery</span>
                    <span class="tag">Affordable</span>
                  </div>
                </div>

                <div class="open-badge">
                  <span class="status-badge open">
                    <i class="fas fa-circle"></i> Opens: <?= htmlspecialchars($restaurant['opening_hours']) ?>
                  </span>
                </div>
                <div class="closed-badge">
                  <span class="status-badge closed">
                    <i class="fas fa-circle"></i> Closes: <?= htmlspecialchars($restaurant['closing_hours']) ?>
                  </span>
                </div>

                <div class="card-footer">
                  <div class="delivery-info">
                    <span class="delivery-time">
                      <i class="fa-regular fa-clock"></i> Min Order: <?= htmlspecialchars($restaurant['minimum_order']) ?>
                    </span>
                    <span class="delivery-fee">
                      <i class="fa fa-bicycle"></i> Fee: <?= htmlspecialchars($restaurant['delivery_fee']) ?>
                    </span>
                  </div>
                </div>
              </a>
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Empty State -->
          <div class="empty-state" id="emptyState">
            <i class="fas fa-shopping-bag"></i>
            <h3>No Restaurants Available</h3>
            <p>Restaurants will appear here when available.</p>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </section>
</main>

</body>
</html>