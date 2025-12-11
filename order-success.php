<?php
$title = 'QuickBite - Order page';
require_once 'layout/header.php';
$orderId = $_GET['order_id'] ?? 'Unknown';
?>

<main class="container success-page" style="text-align:center; padding: 60px 20px;">
    <div style="max-width: 600px; margin:0 auto;">
        <i class="fas fa-check-circle" style="font-size: 80px; color: #4CAF50;"></i>
        <h1 style="margin: 20px 0; color: #333;">Order Placed Successfully!</h1>
        <p style="font-size: 1.2rem; color: #666;">Thank you for your order</p>
        
        <div style="background:#f8f9fa; padding:20px; border-radius:12px; margin:30px 0;">
            <h2>Order ID: <strong style="color:#ff4757;"><?= htmlspecialchars($orderId) ?></strong></h2>
            <p>Estimated delivery: <strong>30-40 minutes</strong></p>
            <p>Payment: <strong>Cash on Delivery</strong></p>
        </div>

        <div style="margin:30px 0;">
            <a href="my-orders.php" class="btn-primary" style="padding:12px 30px; font-size:1.1rem;">
                View My Orders
            </a>
            <a href="view-restaurant.php" class="btn-secondary" style="margin-left:15px; padding:12px 30px;">
                Continue Shopping
            </a>
        </div>
    </div>
</main>

<?php require_once 'layout/footer.php'; ?>