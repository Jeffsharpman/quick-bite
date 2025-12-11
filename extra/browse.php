<?php
$title = 'QuickBite - Browse Dishes';
require_once 'layout/header.php'; 

// --- 1. Category Filtering Setup ---
$selected_category_id = $_GET['category'] ?? 'all'; 

// Fetch all categories (for the tabs)
$category_query = "SELECT id, name, icon FROM categories ORDER BY id;";
$category_stmt = $pdo->prepare($category_query);
$category_stmt->execute();
$allCategories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);

// --- 2. Main Menu Item Fetching ---

// Base query parts
$menu_sql = "
    SELECT 
        m.*, 
        c.name AS catName 
    FROM 
        menu m 
    LEFT JOIN 
        categories c ON m.category_id = c.id 
    WHERE 
        m.active = 1
";

$params = [];

// Add filter condition if a specific category is selected
if ($selected_category_id !== 'all' && is_numeric($selected_category_id)) {
    $menu_sql .= " AND m.category_id = :category_id";
    $params['category_id'] = $selected_category_id;
}

// Finalize query
$menu_sql .= " ORDER BY m.id LIMIT 50"; // Limit to a reasonable number

$menu_stmt = $pdo->prepare($menu_sql);
$menu_stmt->execute($params);
$allMenu = $menu_stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if user is logged in once for button logic
$isLoggedIn = isset($_SESSION['userId']);

?>

<main class="container">
    <section class="hero-section" aria-hidden="false">
        <div class="page-hero">
            <div class="hero-content">
                <h2>Explore All Dishes</h2>
                <p>Delicious food, delivered fast to your location.</p>
                <form class="search-form" role="search" action="search.php" method="GET">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input class="input" name="query" type="text" placeholder="Search dish name, ingredient, or restaurant..." aria-label="Search" />
                    <button type="submit" class="btn-primary search-btn">Search</button>
                </form>
            </div>
        </div>
    </section>

    
    <div class="category-tabs" role="tablist">
        <a href="browse.php" class="category-badge <?= $selected_category_id === 'all' ? 'active' : '' ?>">
            <i class="fas fa-grip-horizontal"></i> All Dishes
        </a>

        <?php foreach ($allCategories as $allCat): 
            $isActive = ($selected_category_id == $allCat['id']) ? 'active' : '';
        ?>
        <a href="browse.php?category=<?= $allCat['id'] ?>" class="category-badge <?= $isActive ?>" data-category="<?= $allCat['id'] ?>">
            <i class="fas <?= htmlspecialchars($allCat['icon']) ?>"></i> <?= htmlspecialchars($allCat['name']) ?>
        </a>
        <?php endforeach; ?>
    </div>
    
    <div style="margin-top: 2rem;">
        <h2 style="text-align: center; font-size: 2rem;">
            <?= $selected_category_id === 'all' ? 'Popular Dishes' : htmlspecialchars($allCategories[array_search($selected_category_id, array_column($allCategories, 'id'))]['name'] ?? 'Dishes') ?>
        </h2>
    </div>

    <section class="menu-grid" id="menu-items">
      
        <?php if (empty($allMenu)): ?>
            <h2 class="center" style="grid-column: 1 / -1; color: hsl(var(--fg) / 0.7); margin-top: 3rem;">
                No dishes found in this category.
            </h2>
        <?php else: ?>
            <?php foreach ($allMenu as $rows): 
                $image = !empty($rows['image']) ? "admin/{$rows['image']}" : "../assets/food-placeholder.jpg";
                // Determine badge class
                $badgeClass = '';
                $badgeText = '';
                if ($rows['popular'] == 1) { $badgeClass = 'popular'; $badgeText = 'Popular'; } 
                elseif ($rows['trending'] == 1) { $badgeClass = 'trending'; $badgeText = 'Trending'; } 
                elseif ($rows['favorite'] == 1) { $badgeClass = 'favorite'; $badgeText = 'Favorite'; }
            ?>
            <div class="menu-card-regular">
                <div class="img-box">
                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($rows['name']) ?>" loading="lazy">
                    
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
                    <h3 class="category"><?= htmlspecialchars($rows['catName']) ?></h3>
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
                            data-image="<?= htmlspecialchars($image) ?>">
                            <span class="text">Add to Cart</span>
                            <span class="loading" style="display:none;">Adding...</span>
                            <span class="added" style="display:none;">Added!</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
  </main>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/cart.js"></script>
 
<?php require_once 'layout/footer.php'; ?>