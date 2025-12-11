<?php
$title = 'QuickBite - Checkout page';
require_once 'layout/header.php'; // This file should include session_start()

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) { 
    // Display an error message or redirect
    $_SESSION['error_message'] = 'Your cart is empty. Add some items first!';
    redirect('view-restaurant.php'); 
}



?>
<main class="container checkout-page">
    <form id="checkoutForm" action="place_order.php" method="POST" class="checkout-wrapper">
        <input type="hidden" name="address_id" value="<?= $address_id ?>"> 
        <input type="hidden" name="restaurant_id" value="<?= $restaurantId ?>"> 
        <input type="hidden" name="branch_id" value="<?= $branch_id ?>">
        <input type="hidden" name="delivery_address" value="<?= htmlspecialchars($delivery_address) ?>"> 
        <input type="hidden" name="total_amount" value="<?= $cartData['total_raw'] ?>">

        <div class="checkout-left">
            <h1>Checkout</h1>

            <?php if ($addInfo): ?>
                <section class="checkout-section">
                    <h2><i class="fas fa-map-marker-alt"></i> Delivery Address</h2>
                    <div class="address-box">
                        <p><strong><?=$addInfo['title'] ?></strong></p>
                        <p class="alert-success"><?=$delivery_address ?></p>
                        <!-- <button type="button" class="btn-small">Change</button> -->
                    </div>
                </section>
            <?php else: ?>
                <section class="checkout-section">
                    <h2><i class="fas fa-map-marker-alt"></i> Delivery Address</h2>
                    <div class="address-box">
                        <p class="alert-error">Setup Address in settings to place order</p>
                    </div>
                </section>
            <?php endif?>

            <section class="checkout-section">
                <h2><i class="fas fa-utensils"></i> Your Order</h2>
                <div class="checkout-items">
                    <?php foreach ($cartData['items'] as $item): ?>
                    <div class="checkout-item">
                        <div class="item-left">
                            <img src="<?= htmlspecialchars($item['image'] ?? 'assets/img/default-food.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            <div>
                                <h4><?= htmlspecialchars($item['name']) ?></h4>
                                <small>@ ₦ <?= number_format($item['price'], 2) ?></small>
                            </div>
                        </div>
                        <div class="item-right">
                            <span class="qty">× <?= $item['quantity'] ?></span>
                            <span class="price">₦ <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="checkout-section">
                <h2><i class="fas fa-credit-card"></i> Payment Method</h2>
                <div class="payment-options">
                    <label>
                        <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery
                    </label>
                    <label>
                        <input type="radio" name="payment_method" value="online"> Pay Online (UPI/Card)
                    </label>
                </div>
            </section>
        </div>

        <aside class="checkout-summary">
            <h2>Order Summary</h2>
            <div class="summary-row"><span>Subtotal</span><span>₦ <?= $cartData['subtotal'] ?></span></div>
            <div class="summary-row"><span>Delivery Fee</span><span>₦ <?= $cartData['delivery'] ?></span></div>
            <div class="summary-row"><span>Service Fee</span><span>₦ <?= $cartData['platform_fee'] ?></span></div>
            <div class="summary-row"><span>Tax (5%)</span><span>₦ <?= $cartData['vat'] ?></span></div>
            <div class="summary-total">
                <strong>Total</strong>
                <strong class="total-price-display">₦ <?= $cartData['total'] ?></strong>
            </div>

            <button <?= (!$addInfo) ? 'disabled' : '' ?> type="submit" class="checkout-final-btn" id="placeOrderBtn">
                <span>Place Order</span>
                <i class="fa fa-arrow-right"></i>
            </button>
            <p class="secure-note"><i class="fas fa-lock"></i> Secure & Safe Payment</p>
        </aside>
    </form>
</main>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default submission

    const form = this;
    const btn = document.getElementById('placeOrderBtn');
    const originalContent = btn.innerHTML;
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';

    const resetBtn = (message) => {
        if (message) alert(message);
        btn.disabled = false;
        btn.innerHTML = originalContent;
    };

    // Prepare form data
    const formData = new FormData(form);
    const urlEncodedData = new URLSearchParams(formData).toString();

    if (paymentMethod === 'cod') {
        // Handle COD: Post to place_order.php
        fetch('place_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: urlEncodedData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'order-success.php?order_id=' + data.order_code;
            } else {
                resetBtn('Order failed: ' + (data.message || 'Try again'));
            }
        })
        .catch(error => {
            console.error('COD Fetch Error:', error);
            resetBtn('Network error. Please try again.');
        });
    } else if (paymentMethod === 'online') {
        // Handle Online: Post to initialize_payment.php
        fetch('initialize_payment.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: urlEncodedData
        })
        .then(res => {
            if (!res.ok) {
                throw new Error(`Server error: ${res.status}`);
            }
            return res.json();
        })
        .then(data => {
            console.log('Server Response:', data);
            if (data.success && data.auth_url) {
                window.location.href = data.auth_url;
            } else {
                resetBtn('Payment initialization failed: ' + (data.message || 'Try again'));
            }
        })
        .catch(error => {
            console.error('Online Payment Fetch Error:', error);
            resetBtn('Network error during payment setup. Try again.');
        });
    }
});
</script>

<?php require_once 'layout/footer.php'; ?>