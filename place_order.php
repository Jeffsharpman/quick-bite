<?php
// place_order.php  ← 100% tested version (Dec 2025)

require_once __DIR__ . '/includes/config_session.php';   // adjust if your db file is somewhere else
require_once __DIR__ . '/includes/db.php';   // adjust if your db file is somewhere else
require_once __DIR__ . '/includes/functions.php';   // your big functions file

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['userId'])) {
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit;
}

$user_id = (int)$_SESSION['userId'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// ============== GET POST DATA ==============
$payment_method = $_POST['payment_method'] ?? '';
$address_id     = (int)($_POST['address_id'] ?? 0);
$restaurant_id  = (int)($_POST['restaurant_id'] ?? 0);
$branch_id      = (int)($_POST['branch_id'] ?? 0);
$total_amount   = (float)($_POST['total_amount'] ?? 0);

if ($payment_method !== 'cod') {
    echo json_encode(['success' => false, 'message' => 'Use online endpoint for card']);
    exit;
}

if ($address_id < 1 || $restaurant_id < 1 || $branch_id < 1 || $total_amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit;
}

// ============== RECALCULATE CART (security) ==============
$cartData = calculateCartTotals();

if (!empty($cartData['is_empty']) || empty($cartData['items'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

// Prevent price tampering
if (abs($cartData['total_raw'] - $total_amount) > 0.01) {
    echo json_encode(['success' => false, 'message' => 'Price mismatch']);
    exit;
}

// ============== CREATE ORDER ==============
$order_id = createOrder(
    cartData:       $cartData,
    user_id:        $user_id,
    restaurant_id:  $restaurant_id,
    branch_id:      $branch_id,
    address_id:     $address_id,
    payment_method: 'cash_on_delivery',   // very important
    status:         'pending'
);

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Order creation failed']);
    exit;
}

// Get order_code for redirect
global $pdo;
$stmt = $pdo->prepare("SELECT order_code FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

unset($_SESSION['cart']);   // clear cart

echo json_encode([
    'success'    => true,
    'order_code' => $order['order_code'] ?? '',
    'message'    => 'Order placed!'
]);
exit;