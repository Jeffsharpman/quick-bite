<?php
// initialize_payment.php - FIXED & SECURE VERSION
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isLoggedIn() || empty(getCart())) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized or empty cart']);
    exit;
}

$user_id = (int)$_SESSION['userId'];
$total_amount = floatval(str_replace(',', '', $_POST['total_amount'] ?? '0'));
$payment_method = 'online';

// Recalculate cart to prevent tampering
$cartData = calculateCartTotals();
if (abs($cartData['total_raw'] - $total_amount) > 0.01) {
    echo json_encode(['success' => false, 'message' => 'Price mismatch. Please refresh cart.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Get default address
    $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
    $stmt->execute([$user_id]);
    $address = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$address) {
        throw new Exception('Please set a default delivery address in your profile.');
    }

    // 2. Get restaurant from session
    $restaurant_id = $_SESSION['restaurantId'] ?? null;
    if (!$restaurant_id) {
        throw new Exception('Restaurant not selected');
    }

    // 3. Find best branch
    $branch = getBestBranchForCustomer(
        $address['street'],
        $address['city'],
        $address['state'],
        $address['country']
    );
    if (!$branch) {
        throw new Exception('Sorry, no branch delivers to your area');
    }

    $branch_id = (int)$branch['id'];
    $address_id = (int)$address['id'];

    // 4. Generate unique reference
    $paystack_ref = 'qb_' . time() . '_' . bin2hex(random_bytes(8));

    // 5. Create pending order
    $order_id = createOrder(
        cartData:           $cartData,
        user_id:            $user_id,
        restaurant_id:      $restaurant_id,
        branch_id:          $branch_id,
        address_id:         $address_id,
        payment_method:     $payment_method,
        status:             'pending_payment',
        paystack_reference: $paystack_ref
    );

    if (!$order_id) {
        throw new Exception('Failed to create order');
    }

    // 6. Record transaction
    $transactionId = createPaymentTransaction([
        'order_id'          => $order_id,
        'user_id'           => $user_id,
        'gateway_reference' => $paystack_ref,
        'amount'            => $cartData['total_raw'],
        'gateway'           => 'paystack',
        'payment_method'    => 'card',
        'status'            => 'pending',
        'payload'           => json_encode(['initiated_at' => date('c')]),
        'metadata'          => json_encode([
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ])
    ]);

    if (!$transactionId) {
        throw new Exception('Failed to record transaction');
    }

    $pdo->commit();

    // 7. Initialize Paystack
    $url = "https://api.paystack.co/transaction/initialize";
    $fields = [
        'email'     => getUserEmail($user_id),
        'amount'    => round($cartData['total_raw'] * 100), // kobo
        'reference' => $paystack_ref,
        'callback_url' => 'http://localhost/quickbites/verify_payment.php', // CHANGE THIS!
        'metadata'  => [
            'order_id' => $order_id,
            'user_id'  => $user_id
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_err = curl_error($ch);
    curl_close($ch);

    if ($curl_err) {
        throw new Exception('Network error: ' . $curl_err);
    }

    $result = json_decode($response, true);

    if ($http_code !== 200 || empty($result['status'])) {
        error_log("Paystack init failed:" . $response);
        throw new Exception('Payment gateway error. Try again.');
    }

    echo json_encode([
        'success'   => true,
        'auth_url'  => $result['data']['authorization_url'],
        'reference' => $paystack_ref
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Initialize Payment Error: " . $e->getMessage());
    errorLogActivity($user_id, "Paystack Init Failed", $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Payment failed. ' . $e->getMessage() // Remove in production
    ]);
}