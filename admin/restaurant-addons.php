<?php
$title = 'QuickBite - Menu Management';
require_once 'layout/header.php';

$query = "SELECT * FROM addons WHERE restaurant_id = $restaurantId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!-- Main Wrapper -->
<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Menu Management</h1>
        <a href="restaurant-add-addon.php" class="add-addon-btn">
          <i class="fas fa-plus"></i> Add Addons
        </a>
      </div>

      <!-- Search & Filter -->
      <div class="controls">
        <div class="search-box">
          <input type="text" id="searchInput" placeholder="Search dishes...">
          <i class="fas fa-search"></i>
        </div>
        <div class="filter-select">
          <select id="categoryFilter">
            <option value="">All Categories</option>
            <option value="pizza">Pizza</option>
            <option value="burgers">Burgers</option>
            <option value="pasta">Pasta</option>
            <option value="local">Local Dishes</option>
            <option value="desserts">Desserts</option>
            <option value="drinks">Drinks</option>
            <option value="coffee">Coffee</option>
          </select>
          <i class="fas fa-filter"></i>
        </div>
      </div>

      <!-- Dish Grid -->
      <div class="dish-grid" id="dishGrid">
        <?php if ( $menus) { ?>
        <?php foreach ($menus as $rows) { 
          $image = "../uploads/dishes/{$rows['image']}";
          ?>
        <div class="dish-card" data-id=<?=$rows['id'] ?> data-category=<?=$rows['category_id'] ?>>
          <div class="dish-image">
            <img src="<?=$image ?>" alt="" loading="lazy">
          </div>
          <div class="dish-content">
            <div class="dish-name"><?=$rows['name'] ?></div>
            <div class="dish-desc"><?=$rows['description'] ?></div>
            <div class="dish-price"><?=$rows['price'] ?></div>
            <div class="dish-actions">
               <!-- Toggle Active Status -->
                  <?php if ($rows['active']): ?>
                    <a href="toggle-menu.php?id=<?= $rows['id'] ?>&&status=0" class="toggle-switch <?= $rows['active'] ? 'active' : '' ?>">
                        <span class="slider"></span>
                    </a>
                  <?php else: ?>
                    <a href="toggle-menu.php?id=<?= $rows['id'] ?>&&status=1" class="toggle-switch <?= $rows['active'] ? 'active' : '' ?>">
                        <span class="slider"></span>
                    </a>
                  <?php endif; ?>
              <div class="dish-btns">
                <a href="restaurant-edit-dish.php?id=<?= $rows['id'] ?>" 
                    class="btn-sm btn-delete">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                 <a href="delete-menu.php?id=<?= $rows['id'] ?>" 
                    class="btn-sm btn-delete" 
                    onclick="return confirm('Delete this menu?')">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                  
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
        <?php }else { ?>
        <!-- Empty State -->
        <div class="empty-state" id="emptyState">
          <i class="fas fa-utensils"></i>
          <h3>No addons yet</h3>
          <p>Add your first addons to get started!</p>
        </div>
        <?php } ?>
      </div>


    </section>
  </main>
</div>



<?php require_once 'layout/footer.php'; ?>