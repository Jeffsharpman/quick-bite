<?php
$title = 'QuickBite - Restaurant Add Dish';
require_once 'layout/header.php'; // Assumes $pdo is available here

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category-name'] ?? '');
    $desc = trim($_POST['category-desc'] ?? '');
    $icon = trim($_POST['category-icon'] ?? '');


    if (empty($name)) {
        $errors['name'] = 'Category Name is required.';
    } 

    if (empty($icon)) {
        $errors['icon'] = 'Icon class is required.';
    } 

    if (empty($errors)) {
        try {
            $query = "INSERT INTO categories (restaurant_id, name, description, icon)
                      VALUES (:restaurant_id, :name, :description, :icon);";
            
            $stmt = $pdo->prepare($query);
            

            $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':description', $desc, PDO::PARAM_STR);
            $stmt->bindParam(':icon', $icon, PDO::PARAM_STR);
            
            $stmt->execute();

            $success = true; // Set success flag

            header('Location: restaurant-categories.php?success=1');
            exit;

        } catch (PDOException $e) {

          $errors['db'] = 'Database error: Could not add category. ' . $e->getMessage();
        }
    }
}
// --- End Form Submission ---
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <div class="add-dish-container">
            <div class="page-header">
                <h1>Add New Category</h1>
                <p>Organize your menu for better customer navigation</p>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Category **<?php echo htmlspecialchars($name); ?>** added successfully!
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger error-message">
                <i class="fas fa-exclamation-triangle"></i> Please correct the following errors:
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form id="add-category-form" method="POST">
                <div class="form-group">
                    <label for="category-name">Category Name</label>
                    <input name="category-name" type="text" id="category-name" 
                           placeholder="e.g., Appetizers" 
                           value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                           required 
                           class="<?php echo isset($errors['name']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <?php if (isset($errors['name'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="category-desc">Description (Optional)</label>
                    <textarea name="category-desc" id="category-desc" rows="3" 
                              placeholder="Starters and light bites..."
                              class="<?php echo isset($errors['desc']) ? 'input-error' : ''; ?>"
                    ><?php echo htmlspecialchars($desc ?? ''); ?></textarea>
                    <i class="fas fa-align-left"></i>
                    <?php if (isset($errors['desc'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['desc']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="category-icon">Icon Class (e.g., fas fa-hamburger)</label>
                    <input name="category-icon" type="text" id="category-icon" 
                           placeholder="fas fa-pizza-slice"
                           value="<?php echo htmlspecialchars($icon ?? ''); ?>"
                           class="<?php echo isset($errors['icon']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-icons"></i>
                    <?php if (isset($errors['icon'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['icon']); ?></div><?php endif; ?>
                         <div class="form-text">
                                        Get icons from: <a href="https://fontawesome.com/search" target="_blank">fontawesome.com</a>
                                        <br><small>Examples: <code>fas fa-burger</code>, <code>fas fa-ice-cream</code>, <code>fas fa-coffee</code></small>
                                    </div>
                </div>
                

                <button type="submit" class="btn-primary" id="submitBtn">
                    <span class="btn-text">Add Category</span>
                    <i class="fas fa-spinner fa-spin spinner"></i>
                </button>
            </form>

            </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>