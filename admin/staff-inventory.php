<?php $title = 'QuickBite - Inventory'; require_once 'layout/header.php';

$errors = [];
$success = '';
$ingredients = [];

try {
    // Select all necessary columns, including calculation for low stock status
    $query = "SELECT 
                id, 
                name, 
                unit, 
                stock_level, 
                created_at,
                low_threshold, 
                supplier, 
                (stock_level <= low_threshold) AS is_low_stock 
              FROM 
                ingredients 
              WHERE 
                restaurant_id = :restaurant_id AND branch_id = :branch_id
              ORDER BY 
                is_low_stock DESC, name ASC"; // Prioritize low stock items

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
    $stmt->bindParam(':branch_id', $branchId, PDO::PARAM_INT);
    $stmt->execute();
    
    $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $errors['db'] = 'Error loading inventory data: ' . $e->getMessage();
    // In production, log error and show generic message.
}

$lowStockCount = 0;
foreach ($ingredients as $item) {
    if ($item['is_low_stock']) {
        $lowStockCount++;
    }
}

// --- 4. HANDLE UPDATE STOCK FORM (Partial Example) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_stock') {
    $ingredientId = $_POST['ingredient_id'] ?? 0;
    $newStock = $_POST['new_stock'] ?? 0.00;

    if ($ingredientId > 0 && is_numeric($newStock) && $newStock >= 0) {
        try {
            $updateQuery = "UPDATE ingredients SET stock_level = :stock_level WHERE id = :id AND restaurant_id = :restaurant_id";
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindParam(':stock_level', $newStock);
            $updateStmt->bindParam(':id', $ingredientId, PDO::PARAM_INT);
            $updateStmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $updateStmt->execute();

            $success = "Stock level updated successfully!";
            // Re-fetch data or redirect to see changes
            header("Location: inventory.php?success=" . urlencode($success));
            exit;

        } catch (PDOException $e) {
            $errors['update'] = 'Failed to update stock: ' . $e->getMessage();
        }
    } else {
        $errors['update'] = 'Invalid stock value or ingredient ID.';
    }
}
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Inventory Management</h1>
        <a href="staff-add-inventory.php" class="add-dish-btn"><i class="fas fa-plus"></i> Add Item</a>
      </div>

      <div class="controls">
        <div class="search-box">
          <input type="text" placeholder="Search inventory...">
          <i class="fas fa-search"></i>
        </div>
        <div class="filter-select">
          <select>
            <option>All Items</option>
            <option>Low Stock</option>
            <option>Out of Stock</option>
          </select>
          <i class="fas fa-filter"></i>
        </div>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Item</th>
            <th>Stock Level</th>
            <th>Threshold</th>
            <th>Supplier</th>
            <th>Last Update</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($ingredients as $key):?>
          <tr>
            <td><?=$key['name'] ?></td>
            <td><?=$key['stock_level'] ?> <?=$key['unit'] ?></td>
            <td><?=$key['low_threshold'] ?> <?=$key['unit'] ?></td>
            <td><?=$key['supplier'] ?></td>
            <td><?= date('D, M d, Y', strtotime($key['created_at'])); ?></td>
            <td class="table-actions">
              <button><i class="fas fa-edit"></i></button>
              <button><i class="fas fa-sync"></i> Restock</button>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>