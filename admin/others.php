<!-- ALTER TABLE orders 
ADD COLUMN ingredient_deducted TINYINT(1) DEFAULT 0 
COMMENT '0 = not deducted, 1 = deducted'; -->


<?php
/**
 * Deduct ingredients from stock when an order is accepted/prepared
 * Call this when order status changes to "preparing" or "accepted"
 */
function deductIngredientsForOrder($pdo, $order_id, $branch_id)
{
    // Prevent double deduction
    $check = $pdo->prepare("SELECT ingredient_deducted FROM orders WHERE id = ? AND branch_id = ?");
    $check->execute([$order_id, $branch_id]);
    $order = $check->fetch();

    if (!$order || $order['ingredient_deducted'] == 1) {
        return ['success' => false, 'message' => 'Already deducted or invalid order'];
    }

    try {
        $pdo->beginTransaction();

        // Get all items in this order
        $stmt = $pdo->prepare("
            SELECT oi.menu_id, oi.quantity AS order_qty
            FROM order_items oi
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $insufficient = [];

        foreach ($orderItems as $item) {
            $menu_id = $item['menu_id'];
            $needed_qty = $item['order_qty'];

            // Get ingredients required for this menu item
            $ingStmt = $pdo->prepare("
                SELECT mi.ingredient_id, mi.quantity AS required_qty, i.name, i.stock_level, i.unit
                FROM menu_ingredients mi
                JOIN ingredients i ON i.id = mi.ingredient_id
                WHERE mi.menu_id = ? AND i.branch_id = ?
            ");
            $ingStmt->execute([$menu_id, $branch_id]);
            $ingredients = $ingStmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($ingredients as $ing) {
                $required = $ing['required_qty'] * $needed_qty;
                $available = $ing['stock_level'];

                if ($available < $required) {
                    $insufficient[] = "{$ing['name']} (Need: {$required} {$ing['unit']}, Have: {$available})";
                } else {
                    // Deduct from stock
                    $update = $pdo->prepare("
                        UPDATE ingredients 
                        SET stock_level = stock_level - ? 
                        WHERE id = ? AND branch_id = ?
                    ");
                    $update->execute([$required, $ing['ingredient_id'], $branch_id]);
                }
            }
        }

        if (!empty($insufficient)) {
            $pdo->rollBack();
            return [
                'success' => false,
                'message' => 'Insufficient ingredients',
                'details' => $insufficient
            ];
        }

        // Mark as deducted
        $mark = $pdo->prepare("UPDATE orders SET ingredient_deducted = 1 WHERE id = ?");
        $mark->execute([$order_id]);

        $pdo->commit();
        return ['success' => true, 'message' => 'Ingredients deducted successfully'];

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Ingredient deduction failed for order $order_id: " . $e->getMessage());
        return ['success' => false, 'message' => 'System error'];
    }
}




require_once '../includes/db.php';
require_once '../includes/functions.php'; // has deductIngredientsForOrder()

if ($_POST['action'] === 'accept' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    $branch_id = (int)$_SESSION['branchId']; // from login

    // First: Update order status
    $stmt = $pdo->prepare("UPDATE orders SET status = 'preparing' WHERE id = ? AND branch_id = ?");
    $stmt->execute([$order_id, $branch_id]);

    // Then: Deduct ingredients
    $result = deductIngredientsForOrder($pdo, $order_id, $branch_id);

    if ($result['success']) {
        logActivity($_SESSION['userId'], "Order Accepted & Stock Deducted", "Order #$order_id");
        echo json_encode(['success' => true, 'message' => 'Order accepted! Ingredients deducted.']);
    } else {
        // Revert status if deduction failed
        $pdo->prepare("UPDATE orders SET status = 'pending' WHERE id = ?")->execute([$order_id]);
        echo json_encode([
            'success' => false,
            'message' => 'Not enough ingredients!',
            'details' => $result['details'] ?? []
        ]);
    }
    exit;
}




// In your inventory list
if ($ingredient['stock_level'] <= $ingredient['low_threshold']) {
    echo "<span class='badge badge-danger'>Low Stock!</span>";
}


function getOwedAdminFees(PDO $pdo, int $restaurantId, string $startDate, string $endDate): float {
    $sql = "
        SELECT SUM(admin_fee) AS total_owed
        FROM orders
        WHERE restaurant_id = :restaurant_id
          AND payment_method = 'cash_on_delivery'
          AND status = 'delivered'
          AND created_at BETWEEN :start_date AND :end_date
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':restaurant_id' => $restaurantId,
        ':start_date' => $startDate . ' 00:00:00',
        ':end_date' => $endDate . ' 23:59:59',
    ]);
    return (float) $stmt->fetchColumn() ?? 0.00;
}



CREATE TABLE settlements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    status ENUM('pending', 'paid', 'disputed') DEFAULT 'pending',
    proof VARCHAR(255) NULL,  -- e.g., bank receipt upload
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);


function deductAdminFeeForCOD(PDO $pdo, int $orderId) {
    // Fetch order
    $orderStmt = $pdo->prepare("SELECT admin_fee, restaurant_id FROM orders WHERE id = :id AND payment_method = 'cash_on_delivery' AND status = 'delivered'");
    $orderStmt->execute([':id' => $orderId]);
    $order = $orderStmt->fetch();

    if ($order) {
        $updateWallet = $pdo->prepare("
            INSERT INTO restaurant_wallets (restaurant_id, balance) 
            VALUES (:restaurant_id, -:admin_fee) 
            ON DUPLICATE KEY UPDATE balance = balance - :admin_fee
        ");
        $updateWallet->execute([
            ':restaurant_id' => $order['restaurant_id'],
            ':admin_fee' => $order['admin_fee'],
        ]);
    }
}