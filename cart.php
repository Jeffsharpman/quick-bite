<?php 
$title = "QuickBite - Cart Page";
require_once 'layout/header.php'; 
if (isset($_SESSION['userId'])):

$query = "SELECT *
FROM site_settings WHERE setting_key = 'restaurant_commission_rate';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$site = $stmt->fetch(PDO::FETCH_ASSOC);
$plartformCharges = $site['setting_value'];

$query = "SELECT *
FROM site_settings WHERE setting_key = 'vat_percentage';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$site = $stmt->fetch(PDO::FETCH_ASSOC);
$vatFee = $site['setting_value'];
?>

<main class="cart-page">
  <div class="container cart-section">
    <header class="cart Lil-header">
      <h1>Your Cart (<?= $cartData['count'] ?> items)</h1>
    </header>

    <div class="cart-content">
      <section class="cart-items" id="cartItemsSection">
        <?php if ($cartData['is_empty']): ?>
          <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Browse restaurants and add delicious items!</p>
            <a href="view-restaurant.php" class="btn-primary">Start Ordering</a>
          </div>
        <?php else: ?>
          <div class="cart-items" id="cartItems"></div> 
        <?php endif; ?>
      </section>

      <!-- Order Summary -->
      <aside class="order-summary">
        <h2>Order Summary</h2>
        <div class="summary-rows">
          <div class="summary-row"><span>Subtotal</span><span>₦ <?= $cartData['subtotal'] ?></span></div>
          <div class="summary-row">
            <span>Delivery Fee</span>
            <span>₦ <?php echo $cartData['count'] > 0 ? $cartData['delivery'] : '0.00'; ?></span>
        </div>
          <div class="summary-row"><span>Service Fee (15%)</span><span>₦ <?= $cartData['platform_fee'] ?></span></div>
          <div class="summary-row"><span>Tax (7.5%)</span><span>₦ <?= $cartData['vat'] ?></span></div>
        </div>
        <div class="summary-total">
          <strong>Total</strong>
          <strong>₦ <?php echo $cartData['count'] > 0 ? $cartData['total'] : '0.00' ?></strong>
        </div>

        <a href="checkout.php" class="checkout-btn <?= $cartData['count'] > 0 ? '' : 'disabled'?>">
          Proceed to Checkout <i class="fa fa-arrow-right"></i>
        </a>
      </aside>
    </div>
  </div>
</main>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/cart.js"></script>
<script>
  $(document).ready(function() {
    loadCartItems();
  });
</script>
<?php else:?>
  <section class="cart-items" id="cartItemsSection">
      <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h2>Your cart is empty</h2>
        <p>Browse restaurants and add delicious items!</p>
        <a href="login.php" class="btn-primary">Login to view cart</a>
      </div>
  </section>
<?php endif;
 require_once 'layout/footer.php'; ?>