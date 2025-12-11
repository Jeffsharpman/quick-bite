<?php $title = 'QuickBite - Categories'; require_once 'layout/header.php'; 


?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Categories</h1>
        <a href="restaurant-add-category.php" class="add-dish-btn" onclick="openModal('addCategoryModal')">
          <i class="fas fa-plus"></i> Add Category
        </a>
      </div>

      <div class="controls">
        <div class="search-box">
          <input type="text" placeholder="Search categories...">
          <i class="fas fa-search"></i>
        </div>
      </div>

      <div class="dish-grid">
        <?php $stmt = $pdo->query("SELECT * FROM categories WHERE restaurant_id = $restaurantId ORDER BY id");
        while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="dish-card">
          <div class="dish-image" style="background: hsl(16 100% 60% / 0.2); display:flex; align-items:center; justify-content:center;">
            <i class="fa <?=$cat['icon'] ?> fa-3x" style="color: hsl(16 100% 60%);"></i>
          </div>
          <div class="dish-content">
            <div class="dish-name"><?=$cat['name'] ?></div>
            <div class="dish-desc"><?=$cat['description'] ?></div>
            <div class="dish-actions">
              <div class="dish-btns">
                 <a href="edit-category.php?id=<?= $cat['id'] ?>" 
                    class="btn-sm btn-delete">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                 <a href="delete-category.php?id=<?= $cat['id'] ?>" 
                    class="btn-sm btn-delete" 
                    onclick="return confirm('Delete this category?')">
                    <i class="fas fa-trash"></i> Delete
                  </a>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile;?>
      </div>
    </section>
  </main>
</div>

<!-- Add Category Modal -->
<div class="modal" id="addCategoryModal">
  <div class="modal-content">
    <h2>Add New Category</h2>
    <form>
      <input type="text" placeholder="Category Name" required>
      <input type="text" placeholder="Icon (FontAwesome class)" value="fas fa-utensils">
      <div class="modal-actions">
        <button type="button" onclick="closeModal('addCategoryModal')">Cancel</button>
        <button type="submit" class="add-dish-btn">Create Category</button>
      </div>
    </form>
  </div>
</div>

<?php require_once 'layout/footer.php'; ?>