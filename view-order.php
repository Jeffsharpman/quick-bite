<?php
$title = 'QuickBite - View orders';
require_once 'layout/header.php';


// Get order by order_code from URL (e.g., view-order.php?order=QB251122456)
$orderCode = $_GET['order'] ?? '';

if (!$orderCode || !preg_match('/^QB\d{9,}$/', $orderCode)) {
    die('<h2 style="text-align:center;margin-top:5rem;color:#e74c3c;">Invalid Order ID</h2>');
}

try {
    // Fetch main order
    $stmt = $pdo->prepare("
        SELECT o.*, u.username, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.order_code = ? AND o.user_id = ? 
        LIMIT 1
    ");
    $stmt->execute([$orderCode, $_SESSION['userId']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        die('<h2 style="text-align:center;margin-top:5rem;color:#e74c3c;">Order not found or access denied.</h2>');
    }

    // Fetch order items
    $itemsStmt = $pdo->prepare("
        SELECT menu_name, quantity, price, (quantity * price) as subtotal 
        FROM order_items 
        WHERE order_id = ? 
        ORDER BY id ASC
    ");
    $itemsStmt->execute([$order['id']]);
    $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
        $errorMessage = $e->getMessage();
        $action = ' Error loading order';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
      
    die("Error loading order: " . $e->getMessage());
}

?>

<main class="container order-details-page" style="padding: 2rem 0; max-width: 900px;">
    <div class="order-header" style="text-align:center;margin-bottom:2rem;">
        <h1>Order Confirmed! Thank you</h1>
        <p>Order placed on <?= date('d M Y \a\t h:i A', strtotime($order['created_at'])) ?></p>
    </div>

    <div class="order-card" style="background:#fff;padding:2rem;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <!-- Order ID & Status -->
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;color:#2c3e50;">Order ID: <strong>#<?= htmlspecialchars($order['order_code']) ?></strong></h2>
                <span class="status-badge <?= $order['status'] ?>" style="
                    display:inline-block;
                    padding:0.4rem 1rem;
                    border-radius:50px;
                    font-size:0.9rem;
                    font-weight:bold;
                    text-transform:capitalize;
                    margin-top:0.5rem;
                ">
                    <?= ucfirst(str_replace('_', ' ', $order['status'])) ?>
                </span>
            </div>
            <div style="text-align:right;">
                <p style="margin:0;"><strong>Payment:</strong> 
                    <span style="text-transform:uppercase;">
                        <?= $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Paid Online' ?>
                    </span>
                </p>
            </div>
        </div>

        <hr style="border:none;border-top:1px dashed #ddd;margin:1.5rem 0;">

        <!-- Delivery Address -->
        <section style="margin-bottom:2rem;">
            <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
            <div style="background:#f9f9f9;padding:1rem;border-radius:8px;">
                <p style="margin:0 0 0.5rem 0;"><strong>Home</strong></p>
                <p style="margin:0;color:#555;">
                    123 Food Street, Tasty Nagar<br>
                    Near Pizza Corner, Mumbai 400001
                </p>
            </div>
        </section>

        <!-- Ordered Items -->
        <section style="margin-bottom:2rem;">
            <h3><i class="fas fa-utensils"></i> Your Items</h3>
            <div class="order-items-list">
                <?php foreach ($items as $item): ?>
                    <div style="display:flex;justify-content:space-between;padding:0.8rem 0;border-bottom:1px solid #eee;">
                        <div>
                            <strong><?= htmlspecialchars($item['menu_name']) ?></strong>
                            <small style="color:#777;"> × <?= $item['quantity'] ?></small>
                        </div>
                        <span>₹<?= number_format($item['subtotal'], 0) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Price Breakdown -->
        <section style="margin-top:2rem;">
            <h3><i class="fas fa-receipt"></i> Bill Details</h3>
            <div style="background:#f8f9fa;padding:1rem;border-radius:8px;">
                <div style="display:flex;justify-content:space-between;margin:0.5rem 0;">
                    <span>Item Total</span>
                    <span>₹<?= number_format($order['total_amount'], 2) ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;margin:0.5rem 0;">
                    <span>Delivery Fee</span>
                    <span>₹3.99</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin:0.5rem 0;">
                    <span>Service Fee</span>
                    <span>₹1.50</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin:0.5rem 0;">
                    <span>Tax</span>
                    <span>₹<?= number_format($order['tax'], 2) ?></span>
                </div>
                <hr style="border:none;border-top:2px dashed #ccc;margin:1rem 0;">
                <div style="display:flex;justify-content:space-between;font-size:1.2rem;font-weight:bold;color:#e67e22;">
                    <span>Total Paid</span>
                    <span>₹<?= number_format($order['total'], 2) ?></span>
                </div>
            </div>
        </section>

        <!-- Action Buttons -->
        <div style="margin-top:2rem;text-align:center;">
            <a href="my-orders.php" class="btn-primary" style="padding:0.8rem 2rem;">
                View All Orders
            </a>
            <a href="index.php" class="btn-secondary" style="margin-left:1rem;padding:0.8rem 2rem;background:#6c757d;">
                Continue Shopping
            </a>
        </div>
    </div>
</main>

<!-- Status Badge Colors -->
<style>
    .status-badge.pending { background:#fff3cd; color:#856404; }
    .status-badge.confirmed { background:#d4edda; color:#155724; }
    .status-badge.preparing { background:#d1ecf1; color:#0c5460; }
    .status-badge.out_for_delivery { background:#d0f0fd; color:#055160; }
    .status-badge.delivered { background:#d4edda; color:#155724; }
    .status-badge.cancelled { background:#f8d7da; color:#721c24; }
</style>

<?php require_once 'layout/footer.php'; ?>