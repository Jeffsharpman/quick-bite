<?php
// place_order.php - Cash on Delivery (COD) Handler
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Must be logged in and have items in cart
if (!isLoggedIn() || empty(getCart())) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Please log in and add items to cart']);
    exit;
}

$user_id      = (int)$_SESSION['userId'];
$total_amount = floatval(str_replace(',', '', $_POST['total_amount'] ?? '0'));
$payment_method = $_POST['payment_method'] === 'online' ? 'online' : 'cash_on_delivery';
try {
    $pdo->beginTransaction();

    // ──────────────────────────────────────────────
    // 1. Re-calculate cart totals (prevent tampering)
    // ──────────────────────────────────────────────
    $cartData = calculateCartTotals();

    if (abs($cartData['total_raw'] - $total_amount) > 0.01) {
        throw new Exception('Cart amount mismatch. Please refresh the page.');
    }

    // ──────────────────────────────────────────────
    // 2. Get default delivery address
    // ──────────────────────────────────────────────
    $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
    $stmt->execute([$user_id]);
    $address = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$address) {
        throw new Exception('Please set a default delivery address in your profile.');
    }
    $address_id = (int)$address['id'];

    // ──────────────────────────────────────────────
    // 3. Get restaurant & best branch
    // ──────────────────────────────────────
    $restaurant_id = $_SESSION['restaurantId'] ?? null;
    if (!$restaurant_id) {
        throw new Exception('Restaurant not found in session');
    }

    $branch = getBestBranchForCustomer(
        $address['street'],
        $address['city'],
        $address['state'],
        $address['country']
    );

    if (!$branch) {
        throw new Exception('Sorry, we do not deliver to your location yet.');
    }
    $branch_id = (int)$branch['id'];

    // ──────────────────────────────────────────────
    // 4. Create the ACTUAL order (status = pending → will become confirmed after rider pickup)
    // ──────────────────────────────────────────────
    $order_id = createOrder(
        cartData:           $cartData,
        user_id:            $user_id,
        restaurant_id:      $restaurant_id,
        branch_id:          $branch_id,
        address_id:         $address_id,
        payment_method:     $payment_method,           // 'cod'
        status:             'pending',                 // or 'confirmed' if you want instant confirm
        paystack_reference: null                     // no reference for COD
    );

    if (!$order_id) {
        throw new Exception('Failed to create order. Please try again.');
    }

    // ──────────────────────────────────────────────
    // 5. Record COD "payment" as success immediately
    // ──────────────────────────────────────────────
    $transactionId = createPaymentTransaction([
        'order_id'          => $order_id,
        'user_id'           => $user_id,
        'gateway_reference' => 'COD_' . $order_id,
        'amount'            => $cartData['total_raw'],
        'gateway'           => 'cod',
        'payment_method'    => 'cash',
        'status'            => 'success',           // COD is paid on delivery
        'payload'           => json_encode(['placed_at' => date('c')]),
        'metadata'          => json_encode([
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ])
    ]);

    // ──────────────────────────────────────────────
    // 6. Clear the cart
    // ──────────────────────────────────────────────
    unset($_SESSION['cart']);
    // Or if you store cart in DB: clearCart($user_id);

    $pdo->commit();

    // ──────────────────────────────────────────────
    // 7. Generate nice order code (e.g., QB-20251208-9X7K2)
    // ──────────────────────────────────────────────
    $order_code = 'QB-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 5));

    // Update order with readable code (optional but nice for users)
    $stmt = $pdo->prepare("UPDATE orders SET order_code = ? WHERE id = ?");
    $stmt->execute([$order_code, $order_id]);

    // ──────────────────────────────────────────────
    // Success response for AJAX
    // ──────────────────────────────────────────────
    echo json_encode([
        'success'    => true,
        'message'    => 'Order placed successfully!',
        'order_code' => $order_code,
        'order_id'   => $order_id
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log error (never expose raw message in production)
    error_log('COD Place Order Error (User ' . $user_id . '): ' . $e->getMessage());
    errorLogActivity($user_id, 'COD Order Failed', $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, we could not place your order right now. Please try again.'
        // Remove $e->getMessage() in production
    ]);
}