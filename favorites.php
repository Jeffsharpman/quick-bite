<?php
$title = 'QuickBite - Favorites';
require_once 'layout/header.php';?>

  <main class="profile-page">
    <section class="profile-section container">
      <header class="page-header">
        <h1>Favorites</h1>
        <p>Restaurants you love</p>
      </header> 

      <div class="menu-grid" id="menu-items">
        
        <!-- Favorites -->
        <?php
            $stmt = $pdo->query("SELECT m.*, c.name AS catName FROM menu m LEFT JOIN categories c ON m.category_id = c.id WHERE active = 1 AND favorite = 1 ORDER BY id LIMIT 6");
            while ($item = $stmt->fetch(PDO::FETCH_ASSOC)):
                $image = !empty($item['image']) ? "./uploads/{$item['image']}" : "./uploads/cuisine.jpg";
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
        <?php endwhile; ?>

    </div>
    </section>
  </main>
 
  
<?php
require_once 'layout/footer.php';?>