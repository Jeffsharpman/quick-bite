<?php
$title = 'QuickBite - Search Results';
require_once 'layout/header.php';

// --- 1. Get and Sanitize User Input & Filters ---
$search_query = $_GET['query'] ?? '';
$sort_by = $_GET['sort'] ?? 'newest'; // Default sort
$filter_veg = $_GET['veg'] ?? 'all'; // Default filter

$safe_query = trim($search_query);
$search_results = [];
$result_count = 0;
$isLoggedIn = isset($_SESSION['userId']);

// Exit if no query provided (initial entry to the page without a search)
if (empty($safe_query)) {
    $search_term = '';
} else {
    // Prepare the search term for the LIKE clause
    $search_term = "%$safe_query%"; 

    // --- 2. Build the Dynamic SQL Query ---
    $sql_where = " (name LIKE :search_term OR description LIKE :search_term OR ingredients LIKE :search_term) ";
    $sql_params = ['search_term' => $search_term];
    
    // Add Veg/Non-Veg Filter
    if ($filter_veg === 'veg') {
        $sql_where .= " AND veg = 1 ";
    } elseif ($filter_veg === 'nonveg') {
        $sql_where .= " AND veg = 0 ";
    }
    
    // Determine Sorting
    $sql_order = 'created_at DESC'; // Default: newest
    switch ($sort_by) {
        case 'price_asc':
            $sql_order = 'price ASC';
            break;
        case 'price_desc':
            $sql_order = 'price DESC';
            break;
        case 'popular':
            $sql_order = 'popular DESC, created_at DESC';
            break;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT *
            FROM menu
            WHERE $sql_where
            ORDER BY $sql_order
        ");
        
        // 3. Execute the Query
        $stmt->execute($sql_params);
        $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result_count = count($search_results);

    } catch (PDOException $e) {
        error_log("Search Query Error: " . $e->getMessage());
        $db_error = true;
    }
}
?>

<main class="container">
    
    <section class="search-controls" style="padding: 2rem 0;">
        <h1>Search Dishes</h1>
        
        <form class="search-form" role="search" action="search.php" method="GET">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input class="input" name="query" type="text" placeholder="Search dish name, ingredient, or restaurant..." aria-label="Search" />
                    <button type="submit" class="btn-primary search-btn">Search</button>
                </form>
        
        <form method="GET" action="search.php" style="display: flex; gap: 1rem; align-items: center;">
            <input type="hidden" name="query" value="<?= htmlspecialchars($safe_query) ?>">
            
            <div style="flex-grow: 1;">
                <label for="sort" style="display: block; margin-bottom: 0.5rem; color: hsl(var(--fg)/0.7);">Sort By</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="newest" <?= $sort_by === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="price_asc" <?= $sort_by === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort_by === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    <option value="popular" <?= $sort_by === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                </select>
            </div>
            
            <div style="flex-grow: 1;">
                <label for="veg" style="display: block; margin-bottom: 0.5rem; color: hsl(var(--fg)/0.7);">Filter Type</label>
                <select name="veg" id="veg" onchange="this.form.submit()">
                    <option value="all" <?= $filter_veg === 'all' ? 'selected' : '' ?>>All Dishes</option>
                    <option value="veg" <?= $filter_veg === 'veg' ? 'selected' : '' ?>>Vegetarian Only</option>
                    <option value="nonveg" <?= $filter_veg === 'nonveg' ? 'selected' : '' ?>>Non-Vegetarian Only</option>
                </select>
            </div>
        </form>
    </section>

    <hr style="border-color: hsl(var(--border) / 0.5);">
    
    <div class="search-summary" style="margin: 1.5rem 0 1rem;">
        <?php if (!empty($safe_query) && !isset($db_error)): ?>
            <h2 style="font-size: 1.5rem; background: none; color: hsl(var(--fg)); font-weight: 600;">
                Showing <?= $result_count ?> result<?= $result_count !== 1 ? 's' : '' ?> for 
                <span style="color: hsl(var(--primary)); font-weight: 800;">"<?= htmlspecialchars($safe_query) ?>"</span>
            </h2>
        <?php elseif(isset($db_error)): ?>
             <h2 class="center" style="color: #ff4757; font-size: 1.8rem;">A database error occurred.</h2>
        <?php else: ?>
            <h2 class="center" style="color: hsl(var(--accent)); font-size: 1.8rem;">Start your delicious search above!</h2>
        <?php endif; ?>
    </div>
    
    <section class="menu-grid" id="menu-items">
        <?php if ($search_results): ?>
          <?php foreach ($search_results AS $rows): 
              $image = !empty($rows['image']) ? "./uploads/" . htmlspecialchars($rows['image']) : "./uploads/cuisine.jpg";
              $imageFallback = "../assets/food-pasta.jpg"; 
              
              // Determine badge logic
              $badgeClass = '';
              $badgeText = '';
              if ($rows['popular'] == 1) {
                  $badgeClass = 'popular';
                  $badgeText = 'Popular';
              } elseif ($rows['trending'] == 1) {
                  $badgeClass = 'trending';
                  $badgeText = 'Trending';
              } elseif ($rows['favorite'] == 1) {
                  $badgeClass = 'favorite';
                  $badgeText = 'Favorite';
              }
              ?>
          <div class="menu-card-regular">
              <div class="img-box">
                  <img src="<?= $image ?>" alt="<?= htmlspecialchars($rows['name']) ?>" loading="lazy"
                      onerror="this.src='<?= $imageFallback ?>'">
                  
                  <?php if (!empty($badgeClass)): ?>
                      <div class="badge <?= $badgeClass ?>"><?= $badgeText ?></div>
                  <?php endif; ?>
                  
                  <div class="delivery-time"><?= htmlspecialchars($rows['delivery_time']) ?></div>
              </div>
              <div class="card-body">
                  <div class="header">
                      <h3 class="title"><?= htmlspecialchars($rows['name']) ?></h3>
                      <div class="veg-indicator <?= $rows['veg'] == 1 ? 'veg' : 'nonveg' ?>">
                          <?= $rows['veg'] == 1 ? 'V' : 'NV' ?>
                      </div>
                  </div>
                  <p class="description"><?= htmlspecialchars($rows['description']) ?></p>
                  <div class="bottom-bar">
                      <div class="price">₦ <?= number_format($rows['price'], 0) ?></div>
                                          
                      <button class="add-to-cart-btn"
                          <?= !$isLoggedIn ? 'disabled' : '' ?>
                          title="<?= !$isLoggedIn ? 'Login to add to cart' : 'Add this item to your cart' ?>"
                          data-id="<?= htmlspecialchars($rows['id']) ?>"
                          data-name="<?= htmlspecialchars($rows['name']) ?>"
                          data-price="<?= htmlspecialchars($rows['price']) ?>"
                          data-restaurant="<?= htmlspecialchars($rows['restaurant_name'] ?? 'QuickBite') ?>"
                          data-image="<?= htmlspecialchars($image) ?>"
                          style="<?= !$isLoggedIn ? 'opacity: 0.5; cursor: not-allowed;' : '' ?>">
                          <span class="text">Add to Cart</span>
                          <span class="loading" style="display:none;">Adding...</span>
                          <span class="added" style="display:none;">Added!</span>
                      </button>

                  </div>
              </div>
          </div>
        <?php endforeach;?>
        <?php else:?>
          <?php if (!empty($safe_query) && !isset($db_error)): ?>
            <h2 class="center no-results-message" style="color: hsl(var(--fg)/0.7);">
                Sorry, no dishes were found matching your search and filter criteria.
            </h2>
          <?php endif; ?>
        <?php endif; ?>
    </section>
  </main>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/cart.js"></script>
 
<?php require_once 'layout/footer.php'; ?>