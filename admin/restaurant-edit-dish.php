<?php
$title = 'QuickBite - Edit Dish';
require_once 'layout/header.php';

$dishId = $_GET['id'] ?? 0;
if (!$dishId || !is_numeric($dishId)) {
    die('Invalid dish ID.');
}

// Fetch the dish
try {
    $stmt = $pdo->prepare("
        SELECT m.*, c.name AS category_name 
        FROM menu m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.id = ? AND m.restaurant_id = ?
    ");
    $stmt->execute([$dishId, $restaurantId]);
    $dish = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dish) {
        die('Dish not found or access denied.');
    }
} catch (Exception $e) {
    die('Error loading dish.');
}

// Fetch categories for dropdown
$categories = [];
try {
    $stmt = $pdo->prepare("SELECT id, name FROM categories WHERE restaurant_id = ? ORDER BY name");
    $stmt->execute([$restaurantId]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_msg = "Failed to load categories.";
}

$error_msg = '';
$success_msg = '';

// Handle form submission (Update Dish)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name          = trim($_POST['dish_name'] ?? '');
    $description   = trim($_POST['dish_desc'] ?? '');
    $price         = floatval($_POST['dish_price'] ?? 0);
    $categoryId    = $_POST['dish_category'] ?? null;
    $ingredients   = trim($_POST['ingredients'] ?? '');
    $allergens     = trim($_POST['allergens'] ?? '');
    $delivery_time = trim($_POST['delivery_time'] ?? '25-35 min');
    $veg           = isset($_POST['veg']) ? 1 : 0;
    $trending      = isset($_POST['trending']) ? 1 : 0;
    $popular       = isset($_POST['popular']) ? 1 : 0;
    $active        = isset($_POST['active']) ? 1 : 0;

    // Validation
    if (empty($name)) {
        $error_msg = "Dish name is required.";
    } elseif ($price <= 0) {
        $error_msg = "Please enter a valid price.";
    } elseif ($categoryId && !is_numeric($categoryId)) {
        $error_msg = "Invalid category.";
    } else {
        // Verify category belongs to restaurant (if selected)
        if ($categoryId) {
            $check = $pdo->prepare("SELECT id FROM categories WHERE id = ? AND restaurant_id = ?");
            $check->execute([$categoryId, $restaurantId]);
            if ($check->rowCount() === 0) {
                $error_msg = "Selected category is invalid.";
            }
        }
    }

    $imageUrl = $dish['image']; // Keep old image by default

    // Handle Image Upload (Replace existing)
    if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['dish_image'];
        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if ($file['size'] > $maxSize) {
            $error_msg = "Image must be less than 5MB.";
        } elseif (!in_array($file['type'], $allowed)) {
            $error_msg = "Only JPG, PNG, WebP allowed.";
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'dish_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $uploadDir = '../uploads/dishes/';
            $uploadPath = $uploadDir . $filename;

            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Delete old image if not default
                if ($dish['image'] && $dish['image'] !== 'default-menu.jpg' && file_exists('../uploads/dishes/' . $dish['image'])) {
                    unlink('../uploads/dishes/' . $dish['image']);
                }
                $imageUrl = $filename;
            } else {
                $error_msg = "Failed to upload new image.";
            }
        }
    }

    // Final Update database
    if (empty($error_msg)) {
        try {
            $sql = "UPDATE menu SET
                    category_id = ?,
                    name = ?,
                    description = ?,
                    price = ?,
                    image = ?,
                    ingredients = ?,
                    allergens = ?,
                    delivery_time = ?,
                    veg = ?,
                    trending = ?,
                    popular = ?,
                    active = ?,
                    updated_at = NOW()
                    WHERE id = ? AND restaurant_id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $categoryId ?: null,
                $name,
                $description,
                $price,
                $imageUrl,
                $ingredients,
                $allergens,
                $delivery_time,
                $veg,
                $trending,
                $popular,
                $active,
                $dishId,
                $restaurantId
            ]);

            $_SESSION['success'] = "Dish updated successfully!";
            header("Location: restaurant-menu.php");
            exit;

        } catch (PDOException $e) {
            error_log("Update dish error: " . $e->getMessage());
            $error_msg = "Failed to update dish. Please try again.";
        }
    }
}

// Show success from session
if (isset($_SESSION['success'])) {
    $success_msg = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page">
        <div class="container">
            <a href="restaurant-menu.php" class="back-link">
                Back to Menu
            </a>

            <div class="page-header">
                <h1>Edit Dish</h1>
                <p>Update "<?= htmlspecialchars($dish['name']) ?>"</p>
            </div>

            <?php if ($success_msg): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success_msg) ?>
                </div>
            <?php endif; ?>

            <?php if ($error_msg): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error_msg) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="row g-4">
                <div class="col-lg-8">

                    <!-- Basic Info -->
                    <div class="card mb-4">
                        <div class="card-header">Basic Information</div>
                        <div class="card-body">

                            <div class="form-group mb-3">
                                <label>Dish Name <span class="text-danger">*</span></label>
                                <input type="text" name="dish_name" class="form-control" 
                                       value="<?= htmlspecialchars($dish['name']) ?>" required maxlength="255">
                            </div>

                            <div class="form-group mb-3">
                                <label>Description</label>
                                <textarea name="dish_desc" rows="4" class="form-control"><?= htmlspecialchars($dish['description'] ?? '') ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Price (₦) <span class="text-danger">*</span></label>
                                        <input type="number" name="dish_price" step="0.01" min="1" class="form-control"
                                               value="<?= number_format($dish['price'], 2, '.', '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label>Delivery Time</label>
                                        <input type="text" name="delivery_time" class="form-control"
                                               value="<?= htmlspecialchars($dish['delivery_time']) ?>" placeholder="25-35 min">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>Category</label>
                                <select name="dish_category" class="form-control">
                                    <option value="">No Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" 
                                            <?= ($dish['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                            <?=htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>
                    </div>

                    <!-- Ingredients & Allergens -->
                    <div class="card mb-4">
                        <div class="card-header">Ingredients & Allergens</div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label>Ingredients (comma-separated)</label>
                                <textarea name="ingredients" rows="2" class="form-control"><?= htmlspecialchars($dish['ingredients'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label>Allergens (comma-separated)</label>
                                <textarea name="allergens" rows="2" class="form-control"><?= htmlspecialchars($dish['allergens'] ?? '') ?></textarea>
                                <small class="text-muted">e.g. gluten, peanuts, dairy</small>
                            </div>
                        </div>
                    </div>

                    <!-- Tags & Status -->
                    <div class="card mb-4">
                        <div class="card-header">Tags & Visibility</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="veg" id="veg" <?= $dish['veg'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="veg">Vegetarian</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="trending" id="trending" <?= $dish['trending'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="trending">Trending</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="popular" id="popular" <?= $dish['popular'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="popular">Popular</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="active" id="active" <?= $dish['active'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="active">Active (Visible)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Image Sidebar -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">Dish Image</div>
                        <div class="card-body text-center">

                            <div class="image-preview mb-3" id="imagePreview">
                                <img src="<?= $dish['image'] && $dish['image'] !== 'default-menu.jpg' 
                                    ? '../uploads/dishes/' . htmlspecialchars($dish['image']) 
                                    : '../assets/img/default-menu.jpg' ?>" 
                                     alt="Current dish image" style="max-height: 250px; border-radius: 8px;">
                            </div>

                            <div class="form-group">
                                <label>Change Image (Optional)</label>
                                <input type="file" name="dish_image" class="form-control" 
                                       accept="image/jpeg,image/jpg,image/png,image/webp">
                                <small class="text-muted">Max 5MB. Leave empty to keep current image.</small>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Save Changes
                    </button>
                    <a href="restaurant-menu.php" class="btn btn-secondary btn-lg ms-3">
                        Cancel
                    </a>
                    <a href="delete-dish.php?id=<?= $dishId ?>" 
                       class="btn btn-danger btn-lg float-end"
                       onclick="return confirm('Delete this dish permanently? This cannot be undone.')">
                        Delete Dish
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>