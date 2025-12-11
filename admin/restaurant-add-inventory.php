<?php
// --- SETUP AND AUTHORIZATION ---
$title = 'QuickBite - Inventory Management';
require_once 'layout/header.php'; // Assumes $pdo is available and session is started

$restaurantId = $_SESSION['userId']; 
$branchId = $_SESSION['branchId'] ?? 1; // Default to branch 1 if not set

$errors = [];
$success = '';
$ingredients = [];

// --- 2. SQL QUERY TO FETCH INVENTORY ---
try {
    // Select all necessary columns, including calculation for low stock status
    $query = "SELECT 
                id, 
                name, 
                unit, 
                stock_level, 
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

// --- 3. COUNT LOW STOCK ITEMS ---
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