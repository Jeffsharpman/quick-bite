<?php 
$title = "QuickBite - Home Page";
require_once 'layout/header.php';

$stmt = $pdo->query("SELECT m.*, c.name AS catName FROM menu m LEFT JOIN categories c ON m.category_id = c.id WHERE active = 1 AND popular = 1 ORDER BY id LIMIT 6");
$popular = $stmt->fetchALl(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT m.*, c.name AS catName FROM menu m LEFT JOIN categories c ON m.category_id = c.id WHERE active = 1 AND trending = 1 ORDER BY id LIMIT 6");
$trending = $stmt->fetchALl(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT m.*, c.name AS catName FROM menu m LEFT JOIN categories c ON m.category_id = c.id WHERE active = 1 AND favorite = 1 ORDER BY id LIMIT 6");
$favorite = $stmt->fetchALl(PDO::FETCH_ASSOC);

?>

<main class="container">
    <section class="hero-section" aria-hidden="false">
        <div class="page-hero">
            <div class="container">
            <div class="hero-content">
                <h2>Hungry? We've Got You Covered!</h2>
                <p>Order from the best local restaurants with easy on-demand delivery.</p>
                <!-- <form class="search-form" role="search">
                <i class="fa fa-search" aria-hidden="true"></i>
                <input type="text" placeholder="Enter your delivery address" aria-label="Delivery address">
                <button type="submit" class="search-btn">Search</button>
                </form> -->
            </div>
            </div>
        </div>
    </section>

    <!-- Mobile Search -->
    <!-- <div class="mobile-search mobile-tab">
        <input type="text" placeholder="Search restaurants or cuisines..." aria-label="Search">
    </div> -->

    <!-- Category Tabs -->
    <!-- <div class="category-tabs" role="tablist">
        <button class="category-badge active" data-category="all">All</button>
        <button class="category-badge" data-category="pizza">Pizza</button>
        <button class="category-badge" data-category="burgers">Burgers</button>
        <button class="category-badge" data-category="desserts">Desserts</button>
        <button class="category-badge" data-category="drinks">Drinks</button>
    </div> -->

    <?php if ($trending): ?>
    <h2 class="center">Trending Items</h2>
    <section class="menu-grid" id="menu-items">
        
        <!-- Trending Items -->
        <?php foreach ($trending AS $item):
                $image = !empty($rows['image']) ? "admin/{$rows['image']}" : "../assets/food-placeholder.jpg";
            ?>
            <div class="menu-card-regular">
                <div class="img-box">
                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy"
                        onerror="this.src='../assets/food-pasta.jpg'">
                    <div class="badge trending">Trending</div>
                    <div class="delivery-time"><?= htmlspecialchars($item['delivery_time']) ?></div>
                </div>
                <div class="card-body">
                    <div class="header">
                        <h3 class="title"><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="veg-indicator <?= $item['veg'] ? 'veg' : 'nonveg' ?>">
                            <?= $item['veg'] ? 'V' : 'NV' ?>
                        </div>
                    </div>
                    <h3 class="category"><?= htmlspecialchars($item['catName']) ?></h3>
                    <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="bottom-bar">
                        <div class="price">₦    <?= number_format($item['price'], 0) ?></div>
                        <button class="add-to-cart-btn"
                                <?php
                                // Check if the user is logged in (adjust 'user_id' based on your actual session variable name)
                                if (!isset($_SESSION['userId'])) {
                                    echo 'disabled';
                                }
                                ?>
                                data-id="<?= htmlspecialchars($item['id']) ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-price="<?= htmlspecialchars($item['price']) ?>"
                                data-restaurant="<?= htmlspecialchars($item['restaurant_name'] ?? 'QuickBite') ?>"
                                data-image="<?= htmlspecialchars($image) ?>">
                                <span class="text">Add to Cart</span>
                                <span class="loading" style="display:none;">Adding...</span>
                                <span class="added" style="display:none;">Added!</span>
                            </button>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </section>
    <?php endif;?>
    <?php if ($popular): ?>
    <h2 class="center">Popular Items</h2>
    <section class="menu-grid" id="menu-items">
        
        <!-- Popular Items -->
        <?php
            foreach ($trending AS $item):
                $image = !empty($rows['image']) ? "admin/{$rows['image']}" : "../assets/food-placeholder.jpg";
            ?>
            <div class="menu-card-regular">
                <div class="img-box">
                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                    <div class="badge popular">Popular</div>
                    <div class="delivery-time"><?= htmlspecialchars($item['delivery_time']) ?></div>
                </div>
                <div class="card-body">
                    <div class="header">
                        <h3 class="title"><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="veg-indicator <?= $item['veg'] ? 'veg' : 'nonveg' ?>">
                            <?= $item['veg'] ? 'V' : 'NV' ?>
                        </div>
                    </div>
                    <h3 class="category"><?= htmlspecialchars($item['catName']) ?></h3>
                    <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="bottom-bar">
                        <div class="price">₦    <?= number_format($item['price'], 0) ?></div>
                                            <button class="add-to-cart-btn"
                                <?php
                                // Check if the user is logged in (adjust 'user_id' based on your actual session variable name)
                                if (!isset($_SESSION['userId'])) {
                                    echo 'disabled';
                                }
                                ?>
                                data-id="<?= htmlspecialchars($item['id']) ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-price="<?= htmlspecialchars($item['price']) ?>"
                                data-restaurant="<?= htmlspecialchars($item['restaurant_name'] ?? 'QuickBite') ?>"
                                data-image="<?= htmlspecialchars($image) ?>">
                                <span class="text">Add to Cart</span>
                                <span class="loading" style="display:none;">Adding...</span>
                                <span class="added" style="display:none;">Added!</span>
                            </button>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </section>
    <?php endif;?>
    <?php if ($favorite): ?>
    <h2 class="center">Favorites Items</h2>
    <section class="menu-grid" id="menu-items">
        
        <!-- Favorites -->
        <?php
            foreach ($trending AS $item):
                $image = !empty($rows['image']) ? "admin/{$rows['image']}" : "../assets/food-placeholder.jpg";
            ?>
            <div class="menu-card-regular">
                <div class="img-box">
                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
                    <div class="badge favorite">Favorite</div>
                    <div class="delivery-time"><?= htmlspecialchars($item['delivery_time']) ?></div>
                </div>
                <div class="card-body">
                    <div class="header">
                        <h3 class="title"><?= htmlspecialchars($item['name']) ?></h3>
                        <div class="veg-indicator <?= $item['veg'] ? 'veg' : 'nonveg' ?>">
                            <?= $item['veg'] ? 'V' : 'NV' ?>
                        </div>
                    </div>
                    <h3 class="category"><?= htmlspecialchars($item['catName']) ?></h3>
                    <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                    <div class="bottom-bar">
                        <div class="price">₦    <?= number_format($item['price'], 0) ?></div>
                                            <button class="add-to-cart-btn"
                                <?php
                                // Check if the user is logged in (adjust 'user_id' based on your actual session variable name)
                                if (!isset($_SESSION['userId'])) {
                                    echo 'disabled';
                                }
                                ?>
                                data-id="<?= htmlspecialchars($item['id']) ?>"
                                data-name="<?= htmlspecialchars($item['name']) ?>"
                                data-price="<?= htmlspecialchars($item['price']) ?>"
                                data-restaurant="<?= htmlspecialchars($item['restaurant_name'] ?? 'QuickBite') ?>"
                                data-image="<?= htmlspecialchars($image) ?>">
                                <span class="text">Add to Cart</span>
                                <span class="loading" style="display:none;">Adding...</span>
                                <span class="added" style="display:none;">Added!</span>
                            </button>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </section>
    <?php endif;?>

    <!-- Customer Reviews -->
    <section class="reviews">
        <h2 class="center">What Our Customers Say</h2>
        <div class="review-grid">
            <?php
            $query = "SELECT 
                r.id AS reviewId,
                r.rating,
                r.comment,
                r.created_at,
                
                -- User info
                u.id AS userId,
                u.name AS userName,
                
                -- Order info
                o.order_code,
                c.image_url AS profileImage,
                
                -- Menu item info
                m.name AS menu_name
                

            FROM reviews r
            LEFT JOIN users u          ON r.user_id = u.id
            LEFT JOIN orders o         ON r.order_id = o.id
            LEFT JOIN menu m           ON r.menu_id = m.id
            LEFT JOIN customers c           ON r.user_id = c.user_id
            WHERE r.status = 'approved'
            ORDER BY r.created_at DESC LIMIT 3;";
            $stmt = $pdo->prepare($query);
            $stmt->execute();
             while ($r = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
            <div class="review-card">
                <div class="review-card-header">
                    <img src="uploads/<?=$r['profileImage'] ?>" alt="Review photo" class="review-card-img"
                         onerror="this.src='uploads/logo.jpg'">
                    <strong><?= htmlspecialchars($r['userName']) ?></strong>
                </div>
                <p class="review-card-desc"><?= htmlspecialchars($r['comment'] ?: 'Delicious food! Highly recommend.') ?></p>
                
                <span style="color: #ff9800;">★<?= str_repeat('★', $r['rating']) ?></span>
                <br>
                <span><?= date('D, M d, Y', strtotime($r['created_at'])); ?></span>
                
            </div>
            <?php endwhile; ?>
        </div>
        <div class="all-reviews">
            <a href="reviews.php" class="btn-primary">See All Reviews</a>
        </div>
    </section>


    
</main>


<!-- <button id="locateBtn">Find Nearest Branch</button>
<div id="branchInfo">Loading...</div> -->

<script>
    /*
    function getUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
        (position) => {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            console.log(`User location: ${userLat}, ${userLng}`);
            
            // Send to server via AJAX
            fetchNearestBranch(userLat, userLng);
        },
        (error) => {
            let errorMsg = '';
            switch (error.code) {
            case error.PERMISSION_DENIED:
                errorMsg = 'Location permission denied. Please enable it in browser settings.';
                break;
            case error.POSITION_UNAVAILABLE:
                errorMsg = 'Location information is unavailable.';
                break;
            case error.TIMEOUT:
                errorMsg = 'The request to get location timed out.';
                break;
            default:
                errorMsg = 'An unknown error occurred.';
            }
            alert(errorMsg);
            // Fallback: Prompt for manual address input or use IP-based geolocation
        },
        { timeout: 10000 } // Optional: 10-second timeout
        );
    } else {
        alert('Geolocation is not supported by this browser.');
    }
    }

    // Attach to button or run on page load
    // document.getElementById('locateBtn').addEventListener('click', getUserLocation);
    */
</script>

<!-- Scripts -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="assets/js/jquery.js"></script>
<script src="assets/js/cart.js"></script>





<?php require_once 'layout/footer.php'; ?>