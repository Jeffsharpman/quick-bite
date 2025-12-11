<?php
// --- SETUP AND AUTHORIZATION ---
$title = 'QuickBite - Inventory Management';
require_once 'layout/header.php'; // Assumes $pdo is available and session is started

$errors = [];
$success = false;

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and Collect Input
    $name = trim($_POST['name'] ?? '');
    $unit = trim($_POST['unit'] ?? '');
    $stockLevel = trim($_POST['stock_level'] ?? '');
    $lowThreshold = trim($_POST['low_threshold'] ?? '');
    $supplier = trim($_POST['supplier'] ?? '');

    // 2. Validation
    
    // Validate Name
    if (empty($name)) {
        $errors = 'Extra Name is required.';
    } elseif (strlen($name) > 255) {
        $errors = 'Extra Name cannot exceed 255 characters.';
    }

    if (empty($stockLevel)) {
        $errors = 'stock level is required.';
    }

    if (empty($lowThreshold)) {
        $errors = 'low threshold is required.';
    }

    if (empty($unit)) {
        $errors = 'unit is required.';
    }

    // 3. Database Insertion
    if (empty($errors)) {
        try {
            $query = "INSERT INTO ingredients (restaurant_id, name, unit, branch_id, supplier, stock_level, low_threshold)
                      VALUES (:restaurant_id, :name, :unit, :branch_id, :supplier, :stock_level, :low_threshold);";
            
            $stmt = $pdo->prepare($query);

            $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':supplier', $supplier, PDO::PARAM_STR);
            $stmt->bindParam(':stock_level', $stockLevel, PDO::PARAM_STR);
            $stmt->bindParam(':low_threshold', $lowThreshold, PDO::PARAM_STR);
            
            $floatUnit = (float)$unit;
            $stmt->bindParam(':unit', $floatUnit, PDO::PARAM_STR); // DECIMAL is usually bound as STR
            
            $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $stmt->bindParam(':branch_id', $branchId, PDO::PARAM_INT);
            
            
            $stmt->execute();

            $success = true; // Set success flag

            header('Location: staff-inventory.php?success=1');
            exit;

        } catch (PDOException $e) {
            error_log('Addon Insertion Error: ' . $e->getMessage());
            $errors = 'A database error occurred.' . $e->getMessage();
        }
    }
}

?>

  <div class="container">
    <a href="staff-inventory.php" class="back-btn" title="Back to Inventory">
      ←
    </a>

    <div class="form-wrapper">
      <h1>Add New Ingredient</h1>
      <p class="subtitle">Fill in the details to add a new ingredient to your inventory.</p>

      <form action="" method="POST" class="inventory-form">

      <?php if ($errors): ?>
          <div class="alert-err"><?= htmlspecialchars($errors) ?></div>
        <?php endif; ?>
        
        <div class="form-grid">
          <div class="form-group">
            <label for="name">Ingredient Name <span class="required">*</span></label>
            <input type="text" id="name" name="name"  placeholder="e.g., Chicken Breast">
          </div>

          <div class="form-group">
            <label for="unit">Unit <span class="required">*</span></label>
            <select id="unit" name="unit" >
              <option value="">Select unit</option>
              <option value="kg">Kilogram (kg)</option>
              <option value="g">Gram (g)</option>
              <option value="lb">Pound (lb)</option>
              <option value="oz">Ounce (oz)</option>
              <option value="liter">Liter (L)</option>
              <option value="ml">Milliliter (ml)</option>
              <option value="piece">Piece</option>
              <option value="pack">Pack</option>
              <option value="bunch">Bunch</option>
            </select>
          </div>

          <div class="form-group">
            <label for="stock_level">Current Stock Level</label>
            <input type="number" step="0.01" id="stock_level" name="stock_level" placeholder="0.00" value="0.00">
          </div>

          <div class="form-group">
            <label for="low_threshold">Low Stock Alert Threshold</label>
            <input type="number" step="0.01" id="low_threshold" name="low_threshold" placeholder="e.g., 5.00" value="0.00">
          </div>

          <div class="form-group">
            <label for="supplier">Supplier (Optional)</label>
            <input type="text" id="supplier" name="supplier" placeholder="e.g., Metro Supplies Inc.">
          </div>

        <!-- Hidden field if restaurant_id is fixed per session/user -->
        <input type="hidden" name="restaurant_id" value="1">

        <div class="form-actions">
          <button type="submit" class="btn-primary">
            Add Ingredient
          </button>
          <a href="staff-inventory.php" class="btn-cancel">Cancel</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>