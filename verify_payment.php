<?php
// verify_payment.php - Paystack Payment Verification (FINAL WORKING VERSION)

require_once __DIR__ . '/includes/config_session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Get the reference from Paystack callback
$reference = $_GET['ref'] ?? $_GET['reference'] ?? '';

if (empty($reference)) {
    $_SESSION['error_message'] = 'No payment reference provided';
    header("Location: checkout.php");
    exit;
}

// ============== GET PAYSTACK SECRET KEY ==============
$settings = getSiteSettings(['paystack_secret_key']);
$paystack_secret_key = trim($settings['paystack_secret_key'] ?? '');

// Fallback to test key if needed (remove in production)
if (empty($paystack_secret_key)) {
    $paystack_secret_key = 'sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7';
}

if (empty($paystack_secret_key) || !str_starts_with($paystack_secret_key, 'sk_')) {
    error_log("Paystack secret key invalid for verification");
    $_SESSION['error_message'] = 'Payment gateway configuration error';
    header("Location: checkout.php");
    exit;
}

// ============== VERIFY TRANSACTION WITH PAYSTACK ==============
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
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

if ($curl_error || $http_code !== 200) {
    error_log("Paystack Verify cURL Error: " . ($curl_error ?: $response));
    $_SESSION['error_message'] = 'Failed to verify payment. Try again';
    header("Location: checkout.php");
    exit;
}

$result = json_decode($response, true);

if (empty($result['status']) || $result['status'] !== true || $result['data']['status'] !== 'success') {
    error_log("Paystack Verify Failed: " . json_encode($result));
    $_SESSION['error_message'] = 'Payment failed or was cancelled';
    header("Location: checkout.php");
    exit;
}

// ============== PAYMENT SUCCESS - FINALIZE ORDER ==============
$amount_paid     = (float)($result['data']['amount'] / 100); // Convert from kobo
$paystack_ref    = $result['data']['reference'];
$transaction_data = $result['data'];

$order_code = finaliseOrderOnline($paystack_ref, $amount_paid, $transaction_data);

if (!$order_code) {
    error_log("Failed to finalize order for ref: " . $paystack_ref);
    $_SESSION['error_message'] = 'Payment verified but order update failed';
    header("Location: checkout.php");
    exit;
}

// Clear cart if needed (optional, since createOrder already clears on COD)
unset($_SESSION['cart']);

// ============== SUCCESS - REDIRECT TO ORDER SUCCESS PAGE ==============
header("Location: order-success.php?order_id=" . urlencode($order_code));
exit;