<?php
$title = 'QuickBite - Order Success';
require_once 'layout/header.php'; // Assumes this includes session_start() and common head elements


$order_code = $_GET['order_id'] ?? 'Unknown'; // Fallback if not provided

?>

<main class="container">
  <section class="success-section">
    <i class="fas fa-check-circle success-icon"></i>
    <h1>Order Placed Successfully!</h1>
    <p>Your order has been confirmed and is being prepared. Thank you for choosing QuickBite!</p>
    <p>Order Number: <span class="order-code"><?php echo htmlspecialchars($order_code); ?></span></p>
    <a href="index.php" class="btn-primary">Back to Home</a>
  </section>
</main>


<?php require_once 'layout/footer.php'; ?>