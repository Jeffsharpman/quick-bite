<?php
$title = 'QuickBite - Edit Category';
require_once 'layout/header.php';

$categoryId = $_GET['id'] ?? 0;
if (!$categoryId || !is_numeric($categoryId)) {
    die('Invalid category ID.');
}

// Fetch the category
try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ? AND restaurant_id = ?");
    $stmt->execute([$categoryId, $restaurantId]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        die('Category not found or you do not have access to edit.');
    }
} catch (Exception $e) {
    die('Error loading category.');
}

$errors = [];
$success = false;
$name = $category['name'];
$desc = $category['description'] ?? '';
$icon = $category['icon'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['category-name'] ?? '');
    $desc = trim($_POST['category-desc'] ?? '');
    $icon = trim($_POST['category-icon'] ?? '');

    // Validation
    if (empty($name)) {
        $errors['name'] = 'Category name is required.';
    }

    if (empty($icon)) {
        $errors['icon'] = 'Icon class is required (e.g. fas fa-pizza-slice).';
    }

    if (empty($errors)) {
        try {
            $query = "UPDATE categories 
                      SET name = :name, 
                          description = :description, 
                          icon = :icon,
                          updated_at = NOW()
                      WHERE id = :id AND restaurant_id = :restaurant_id";

            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':name'           => $name,
                ':description'    => $desc,
                ':icon'           => $icon,
                ':id'             => $categoryId,
                ':restaurant_id'  => $restaurantId
            ]);

            // Update variables for live preview
            $category['name'] = $name;
            $category['description'] = $desc;
            $category['icon'] = $icon;

            $success = true;

        } catch (PDOException $e) {
            $errors['db'] = 'Failed to update category. Please try again.';
            error_log("Edit category error: " . $e->getMessage());
        }
    }
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page">
        <div class="container">

            <a href="restaurant-categories.php" class="back-link">
                Back to Categories
            </a>

            <div class="page-header">
                <h1>Edit Category</h1>
                <p>Update category details for better menu organization</p>
            </div>

            <!-- Success Alert -->
            <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" id="successAlert">
                <strong>Success!</strong> Category "<strong><?= htmlspecialchars($name) ?></strong>" updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Error Alert -->
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                Please fix the following errors:
                <ul class="mt-2 mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">

                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <!-- Live Icon Preview -->
                            <div class="text-center mb-4 p-4 bg-light rounded">
                                <i class="<?= htmlspecialchars($category['icon'] ?: 'fas fa-utensils') ?> fa-5x text-primary"></i>
                                <p class="mt-3 text-muted">Live icon preview</p>
                            </div>

                            <form id="edit-category-form" method="POST">

                                <div class="form-group mb-4">
                                    <label for="category-name" class="form-label">
                                        Category Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                        <input 
                                            type="text" 
                                            name="category-name" 
                                            id="category-name" 
                                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                            value="<?= htmlspecialchars($name) ?>"
                                            placeholder="e.g., Main Course, Desserts"
                                            required
                                        >
                                    </div>
                                    <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="category-desc" class="form-label">Description (Optional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                        <textarea 
                                            name="category-desc" 
                                            id="category-desc" 
                                            rows="3" 
                                            class="form-control <?= isset($errors['desc']) ? 'is-invalid' : '' ?>"
                                            placeholder="Brief description of this category..."
                                        ><?= htmlspecialchars($desc) ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="category-icon" class="form-label">
                                        Font Awesome Icon Class <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-icons"></i></span>
                                        <input 
                                            type="text" 
                                            name="category-icon" 
                                            id="category-icon" 
                                            class="form-control <?= isset($errors['icon']) ? 'is-invalid' : '' ?>"
                                            value="<?= htmlspecialchars($icon) ?>"
                                            placeholder="e.g. fas fa-pizza-slice"
                                            required
                                        >
                                    </div>
                                    <div class="form-text">
                                        Get icons from: <a href="https://fontawesome.com/search" target="_blank">fontawesome.com</a>
                                        <br><small>Examples: <code>fas fa-burger</code>, <code>fas fa-ice-cream</code>, <code>fas fa-coffee</code></small>
                                    </div>
                                    <?php if (isset($errors['icon'])): ?>
                                        <div class="invalid-feedback d-block"><?= htmlspecialchars($errors['icon']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex gap-3 mt-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5" id="saveBtn">
                                        <span class="btn-text">Save Changes</span>
                                        <i class="fas fa-spinner fa-spin spinner d-none"></i>
                                    </button>

                                    <a href="restaurant-categories.php" class="btn btn-secondary btn-lg">
                                        Cancel
                                    </a>

                                    <a href="delete-category.php?id=<?= $categoryId ?>"
                                       class="btn btn-danger btn-lg ms-auto"
                                       onclick="return confirm('Delete this category?\nAll dishes in this category will become uncategorized.')">
                                        Delete Category
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>

<script>
// Live icon preview
document.getElementById('category-icon').addEventListener('input', function() {
    const iconClass = this.value.trim() || 'fas fa-utensils';
    const preview = document.querySelector('.text-center i');
    preview.className = iconClass + ' fa-5x text-primary';
});

// Button loading state
document.getElementById('edit-category-form').addEventListener('submit', function() {
    const btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.querySelector('.btn-text').textContent = 'Saving...';
    btn.querySelector('.spinner').classList.remove('d-none');
});
</script>

<style>
.input-group-text { width: 50px; justify-content: center; }
.invalid-feedback { display: block; margin-top: 0.25rem; }
.spinner { margin-left: 10px; }
</style>