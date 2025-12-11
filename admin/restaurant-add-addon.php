<?php
$title = 'QuickBite - Restaurant Add Extra';
require_once 'layout/header.php'; // Assumes $pdo is available here

$errors = [];
$success = false;

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and Collect Input
    $name = trim($_POST['addon-name'] ?? '');
    $price = trim($_POST['addon-price'] ?? '');
    // branch_id is optional and can be NULL
    $branchId = !empty($_POST['branch-id']) ? (int)$_POST['branch-id'] : null;

    // 2. Validation
    
    // Validate Name
    if (empty($name)) {
        $errors['name'] = 'Extra Name is required.';
    } elseif (strlen($name) > 255) {
        $errors['name'] = 'Extra Name cannot exceed 255 characters.';
    }

    // Validate Price
    // Check if price is provided and is a valid positive number
    if (empty($price) || !is_numeric($price) || (float)$price < 0) {
        $errors['price'] = 'Price is required and must be a non-negative number.';
    }

    // Validate Branch ID (if provided)
    if ($branchId !== null && $branchId <= 0) {
        // Simple check to ensure a positive integer if provided
        $errors['branch'] = 'Invalid Branch ID.';
        $branchId = null; // Reset to null if invalid
    }
    
    // Note: The Foreign Key constraint check for `restaurant_id` and `branch_id`
    // is handled by the database in the `try...catch` block.

    // 3. Database Insertion
    if (empty($errors)) {
        try {
            $query = "INSERT INTO addons (restaurant_id, name, price, branch_id)
                      VALUES (:restaurant_id, :name, :price, :branch_id);";
            
            $stmt = $pdo->prepare($query);

            // Bind parameters
            $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            
            // Convert price to float for correct binding
            $floatPrice = (float)$price;
            $stmt->bindParam(':price', $floatPrice, PDO::PARAM_STR); // DECIMAL is usually bound as STR
            
            // Bind branch_id, allowing for NULL
            if ($branchId === null) {
                $stmt->bindValue(':branch_id', null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(':branch_id', $branchId, PDO::PARAM_INT);
            }
            
            $stmt->execute();

            $success = true; // Set success flag

            // Redirect after successful POST to prevent resubmission
            // You might redirect to a list page or the same page with a success message
            header('Location: restaurant-addons.php?success=1');
            exit;

        } catch (PDOException $e) {
            // Handle database errors (e.g., Foreign Key violation)
            // Log the error for production, show a generic message to the user
            error_log('Addon Insertion Error: ' . $e->getMessage());
            $errors['db'] = 'A database error occurred. Please ensure the Branch ID is correct.';
        }
    }
}
// --- End Form Submission ---
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <div class="add-dish-container">
            <div class="page-header">
                <h1>Add New Menu Extra/Addon</h1>
                <p>Create options like "Extra Cheese" or "Add Bacon" for your menu items.</p>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Extra **<?php echo htmlspecialchars($name); ?>** added successfully!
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

            <form id="add-addon-form" method="POST">
                
                <div class="form-group">
                    <label for="addon-name">Extra Name</label>
                    <input name="addon-name" type="text" id="addon-name" 
                           placeholder="e.g., Extra Cheese, Add Avocado" 
                           value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                           required 
                           class="<?php echo isset($errors['name']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-tag"></i>
                    <?php if (isset($errors['name'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="addon-price">Price ($)</label>
                    <input name="addon-price" type="number" step="0.01" id="addon-price" 
                           placeholder="e.g., 1.50"
                           value="<?php echo htmlspecialchars($price ?? ''); ?>"
                           required
                           class="<?php echo isset($errors['price']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-dollar-sign"></i>
                    <?php if (isset($errors['price'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['price']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="branch-id">Branch ID (Optional)</label>
                    <input name="branch-id" type="number" id="branch-id" 
                           placeholder="Enter Branch ID if specific (Leave blank for all branches)"
                           value="<?php echo htmlspecialchars($_POST['branch-id'] ?? ''); ?>"
                           class="<?php echo isset($errors['branch']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-code-branch"></i>
                    <small class="form-text text-muted">Leave blank if the extra applies to all restaurant branches.</small>
                    <?php if (isset($errors['branch'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['branch']); ?></div><?php endif; ?>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn">
                    <span class="btn-text"><i class="fas fa-plus-circle"></i> Add Extra</span>
                    <i class="fas fa-spinner fa-spin spinner"></i>
                </button>
            </form>

            </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>