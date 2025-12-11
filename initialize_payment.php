<?php
// initialize_payment.php - Paystack Online Payment (FINAL WORKING VERSION)

require_once __DIR__ . '/includes/config_session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['userId'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in first']);
    exit;
}

$user_id = (int)$_SESSION['userId'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// ============== GET & VALIDATE POST DATA ==============
$payment_method = $_POST['payment_method'] ?? '';
$address_id     = (int)($_POST['address_id'] ?? 0);
$restaurant_id  = (int)($_POST['restaurant_id'] ?? 0);
$branch_id      = (int)($_POST['branch_id'] ?? 0);
$total_amount   = (float)($_POST['total_amount'] ?? 0);

if ($payment_method !== 'online') {
    echo json_encode(['success' => false, 'message' => 'Invalid payment method']);
    exit;
}

if ($address_id < 1 || $restaurant_id < 1 || $branch_id < 1 || $total_amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// ============== RECALCULATE CART (ANTI-TAMPERING) ==============
$cartData = calculateCartTotals();

if (empty($cartData['items']) || ($cartData['is_empty'] ?? false)) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
    exit;
}

if (abs($cartData['total_raw'] - $total_amount) > 0.01) {
    echo json_encode(['success' => false, 'message' => 'Amount mismatch detected']);
    exit;
}

// ============== GET USER DETAILS ==============
global $pdo;
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || empty($user['email'])) {
    echo json_encode(['success' => false, 'message' => 'User email not found']);
    exit;
}

// ============== GET PAYSTACK SECRET KEY (SAFE & CLEAN) ==============
$settings = getSiteSettings(['paystack_secret_key']);
$paystack_secret_key = trim($settings['paystack_secret_key'] ?? '');

// Fallback to your test key if nothing in DB (remove this line when going live)
if (empty($paystack_secret_key)) {
    $paystack_secret_key = 'sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7';
}

// Final safety check
if (empty($paystack_secret_key) || !str_starts_with($paystack_secret_key, 'sk_')) {
    error_log("Paystack secret key is missing or invalid");
    echo json_encode(['success' => false, 'message' => 'Payment gateway not configured']);
    exit;
}

// ============== GENERATE UNIQUE REFERENCE ==============
$reference = 'QB_' . time() . '_' . bin2hex(random_bytes(6));

// ============== CREATE ORDER (pending_payment) ==============
$order_id = createOrder(
    cartData:           $cartData,
    user_id:            $user_id,
    restaurant_id:      $restaurant_id,
    branch_id:          $branch_id,
    address_id:         $address_id,
    payment_method:     'online',
    status:             'pending_payment',
    paystack_reference: $reference
);

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Failed to create order']);
    exit;
}

// ============== SAVE PAYMENT TRANSACTION RECORD ==============
createPaymentTransaction([
    'order_id'          => $order_id,
    'user_id'           => $user_id,
    'gateway_reference' => $reference,
    'amount'            => $cartData['total_raw'],
    'currency'          => 'NGN',
    'status'            => 'pending'
]);

// ============== CALL PAYSTACK API ==============
$callback_url = "http://" . $_SERVER['HTTP_HOST'] . "/quickbites/verify_payment.php?ref=" . $reference;

$payload = [
    "amount"        => $cartData['total_raw'] * 100,   // kobo
    "email"         => $user['email'],
    "reference"     => $reference,
    "currency"      => "NGN",
    "callback_url"  => $callback_url,
    "metadata"      => [
        "order_id"      => $order_id,
        "user_id"       => $user_id,
        "cancel_action" => "https://" . $_SERVER['HTTP_HOST'] . "/checkout.php"
    ]
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => "https://api.paystack.co/transaction/initialize",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer " . $paystack_secret_key,
        "Content-Type: application/json"
    ],
    CURLOPT_TIMEOUT        => 30
]);

$response   = curl_exec($ch);
$http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    error_log("cURL Error: " . $curl_error);
    echo json_encode(['success' => false, 'message' => 'Network error. Try again']);
    exit;
}

$result = json_decode($response, true);

if ($http_code !== 200 || empty($result['status']) || $result['status'] !== true) {
    error_log("Paystack Error: " . json_encode($result));
    echo json_encode(['success' => false, 'message' => 'Payment setup failed. Try again']);
    exit;
}

// ============== SUCCESS – REDIRECT TO PAYSTACK ==============
echo json_encode([
    'success'   => true,
    'auth_url'  => $result['data']['authorization_url'],
    'reference' => $reference
]);
exit;