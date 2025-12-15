<?php
$title = 'QuickBite - Restaurant Add Dish';
require_once 'layout/header.php';

// Fetch categories
$categories = [];
$error_msg = '';
$success_msg = '';

try {
    $stmt = $pdo->prepare("SELECT id, name FROM categories WHERE restaurant_id = ? ORDER BY name");
    $stmt->execute([$restaurantId]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_msg = "Failed to load categories.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name        = trim($_POST['dish_name'] ?? '');
    $description = trim($_POST['dish_desc'] ?? '');
    $price       = floatval($_POST['dish_price'] ?? 0);
    $categoryId  = $_POST['dish_category'] ?? '';
    $imageUrl    = '';

    // Validation
    if (empty($name) || strlen($name) > 255) {
        $error_msg = "Dish name is required and must be under 255 characters.";
    }
    elseif (empty($description)) {
        $error_msg = "Description is required.";
    }
    elseif ($price <= 0 || $price > 99999999.99) {
        $error_msg = "Please enter a valid price.";
    }
    elseif (empty($categoryId) || !is_numeric($categoryId)) {
        $error_msg = "Please select a valid category.";
    }
    else {
        // Verify category belongs to this restaurant
        $check = $pdo->prepare("SELECT id FROM categories WHERE id = ? AND restaurant_id = ?");
        $check->execute([$categoryId, $restaurantId]);
        if ($check->rowCount() === 0) {
            $error_msg = "Invalid category selected.";
        }
    }

    // If no validation error so far, proceed with image + DB insert
    if (empty($error_msg)) {

        // Handle Image Upload
        if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['dish_image'];
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if ($file['size'] > $maxSize) {
                $error_msg = "Image must be less than 5MB.";
            }
            elseif (!in_array($file['type'], $allowed)) {
                $error_msg = "Only JPG, PNG, and WebP images are allowed.";
            }
            else {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = 'dish_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                $uploadDir = '../uploads/dishes/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $uploadPath = $uploadDir . $filename;

                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $imageUrl = $filename;
                } else {
                    $error_msg = "Failed to upload image.";
                }
            }
        }

        // Final insert if no error
        if (empty($error_msg)) {
            try {
                $sql = "INSERT INTO addons 
                        (restaurant_id, branch_id, category_id, name, description, price, image, active, veg, created_at) 
                        VALUES 
                        (?, ?, ?, ?, ?, ?, ?, 1, 1, NOW())";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $restaurantId,
                    $branchId,
                    $categoryId,
                    $name,
                    $description,
                    $price,
                    $filename
                ]);

                $_SESSION['success'] = "Addon added successfully!";
                header("Location: restaurant-addons.php");
                exit;

            } catch (PDOException $e) {
                error_log("Dish insert error: " . $e->getMessage());
                $error_msg = "Failed to add dish. Please try again.";
            }
        }
    }
}

// Show session success message if redirected back
if (isset($_SESSION['success'])) {
    $success_msg = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <div class="add-dish-container">
            <div class="page-header">
                <h1>Add New Addon</h1>
                <p>Expand your menu and attract more customers</p>
            </div>

            <!-- Success Message -->
            <?php if ($success_msg): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success_msg) ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if ($error_msg): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error_msg) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($categories)): ?>
                <div class="alert alert-warning">
                    <strong>No categories found!</strong><br>
                    You need to <a href="staff-categories.php">create a category</a> before adding dishes.
                </div>
            <?php else: ?>

            <form method="POST" enctype="multipart/form-data" class="mt-4">
                <div class="form-group">
                    <label for="dish_name">Dish Name <span class="text-danger">*</span></label>
                    <input type="text" name="dish_name" id="dish_name" class="form-control" 
                           value="<?= htmlspecialchars($_POST['dish_name'] ?? '') ?>" 
                           placeholder="e.g., Pepperoni Pizza" maxlength="255" required>
                </div>

                <div class="form-group">
                    <label for="dish_desc">Description <span class="text-danger">*</span></label>
                    <textarea name="dish_desc" id="dish_desc" rows="4" class="form-control" 
                              placeholder="Describe your delicious dish..." required><?= htmlspecialchars($_POST['dish_desc'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="dish_price">Price (₦) <span class="text-danger">*</span></label>
                    <input type="number" name="dish_price" id="dish_price" step="0.01" min="1" 
                           class="form-control" value="<?= htmlspecialchars($_POST['dish_price'] ?? '') ?>" 
                           placeholder="2500" required>
                </div>

                <div class="form-group">
                    <label for="dish_category">Category <span class="text-danger">*</span></label>
                    <select name="dish_category" id="dish_category" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" 
                                <?= (isset($_POST['dish_category']) && $_POST['dish_category'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="dish_image">Dish Image (Optional)</label>
                    <input type="file" name="dish_image" id="dish_image" class="form-control" 
                           accept="image/jpeg,image/jpg,image/png,image/webp">
                    <small class="text-muted">Max 5MB. JPG, PNG, WebP allowed.</small>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Addon
                    </button>
                    <a href="restaurant-menu.php" class="btn-secondary ml-3">
                        <i class="fas fa-arrow-left"></i> Back to Menu
                    </a>
                </div>
            </form>

            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>