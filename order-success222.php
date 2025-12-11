<?php
$title = "Order Placed Successfully - QuickBite";
require_once 'layout/header.php';

$order_id = $_GET['order_id'] ?? 'Unknown';
?>
<main class="container success-page text-center">
    <div class="success-icon">
        <i class="fas fa-check-circle fa-5x text-success"></i>
    </div>
    <h1>Order Placed Successfully!</h1>
    <p>Thank you for your order. We'll prepare it fresh and deliver soon.</p>
    <div class="order-code">
        <strong>Order Code:</strong> <?= htmlspecialchars($order_id) ?>
    </div>
    <div class="mt-4">
        <a href="my-orders.php" class="btn-primary">View My Orders</a>
        <a href="index.php" class="btn-outline">Continue Shopping</a>
    </div>
</main>
<?php require_once 'layout/footer.php'; ?>