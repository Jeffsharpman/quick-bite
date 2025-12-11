<?php
require_once 'includes/config_session.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$order_code = $_GET['order_id'] ?? '';

if (!$order_code) {
    redirect('index.php');
}

global $pdo;
$stmt = $pdo->prepare("
    SELECT o.*, r.name as restaurant_name, b.branch_name 
    FROM orders o
    JOIN restaurants r ON o.restaurant_id = r.id
    LEFT JOIN branches b ON o.branch_id = b.id
    WHERE o.order_code = ? AND o.user_id = ?
");
$stmt->execute([$order_code, $_SESSION['userId'] ?? 0]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['error_message'] = 'Order not found or access denied';
    redirect('my-orders.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - QuickBite</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php require_once 'layout/header.php'; ?>

    <main class="container success-page">
        <div class="success-card">
            <i class="fas fa-check-circle success-icon"></i>
            <h1>Order Placed Successfully!</h1>
            <p>Thank you for your order. We'll prepare it soon.</p>
            
            <div class="order-info">
                <p><strong>Order ID:</strong> #<?= htmlspecialchars($order['order_code']) ?></p>
                <p><strong>Restaurant:</strong> <?= htmlspecialchars($order['restaurant_name']) ?></p>
                <?php if ($order['branch_name']): ?>
                    <p><strong>Branch:</strong> <?= htmlspecialchars($order['branch_name']) ?></p>
                <?php endif; ?>
                <p><strong>Total Paid:</strong> ₦ <?= number_format($order['grand_total'], 2) ?></p>
                <p><strong>Payment:</strong> Cash on Delivery</p>
            </div>

            <a href="track-order.php?order_id=<?= $order['order_code'] ?>" class="btn-primary">
                Track Order
            </a>
            <a href="index.php" class="btn-secondary">Continue Shopping</a>
        </div>
    </main>

    <?php require_once 'layout/footer.php'; ?>
</body>
</html>