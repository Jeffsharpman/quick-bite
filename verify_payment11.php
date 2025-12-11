<?php
session_start();
require_once 'includes/db.php'; // PDO setup
require_once 'includes/functions.php'; // Functions like fetchPendingOrderByReference, finaliseOrderOnline, etc.

// Enforce GET method (Paystack callback is GET)
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo 'Invalid request method';
    exit;
}

// Get the reference from query string
$paystack_ref = $_GET['reference'] ?? '';
if (empty($paystack_ref)) {
    // Redirect to failure or home with error
    $_SESSION['error_message'] = 'Invalid payment reference: Missing reference';
    header('Location: checkout.php'); // Or a failure page
    exit;
}

// Initialize $order variable outside try block for use in the catch block
$order = null; 

try {
    // Fetch the pending order by reference
    $order = fetchPendingOrderByReference($paystack_ref);
    if (!$order) {
        throw new Exception('Order not found with this reference.');
    }
    
    // Check if the order is already confirmed to prevent double processing
    if ($order['status'] === 'payment_completed') {
        // Already confirmed, redirect to success
        $_SESSION['success_message'] = 'Order already confirmed.';
        header('Location: order-success.php?order_id=' . $order['order_code']);
        exit;
    }

    // Must be 'pending_payment' to proceed with verification
    if ($order['status'] !== 'pending_payment') {
         throw new Exception('Order is not in pending_payment status.');
    }

    // Verify transaction with Paystack API
    $paystack_url = 'https://api.paystack.co/transaction/verify/' . urlencode($paystack_ref);
    $headers = [
        // **IMPORTANT:** Replace this with your actual Paystack Secret Key
        'Authorization: Bearer sk_test_a95f66797fec16c34db41d574aecdcbed24d14c7', 
        'Content-Type: application/json'
    ];

    $ch = curl_init($paystack_url);
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($curl_error) {
        throw new Exception('Curl error: ' . $curl_error);
    }

    if ($http_code !== 200) {
        throw new Exception('Paystack verify error (HTTP ' . $http_code . ')');
    }

    $response_data = json_decode($response, true);
    
    // Check API response structure and status
    if (!isset($response_data['status']) || $response_data['status'] !== true || $response_data['data']['status'] !== 'success') {
        $msg = $response_data['message'] ?? 'Payment verification failed: Unknown error';
        throw new Exception($msg);
    }

    $amount_paid = round(floatval($response_data['data']['amount']) / 100.0, 2); 
    $expected_amount = round(floatval($order['total_amount']), 2);
    if (abs($amount_paid - $expected_amount) > 0.01) { 
        throw new Exception('Amount mismatch. Paid: ' . $amount_paid . ', Expected: ' . $expected_amount);
    }

    // Finalize order and clear cart
    $transaction_data = $response_data['data']; // Store full data if needed
    
    // $order_code is returned on success
    $order_code = finaliseOrderOnline($paystack_ref, $amount_paid, $transaction_data); 
    
    if (!$order_code) {
        $errorMessage = $e->getMessage();
        $action = 'failed to finalize order in database';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
      
        throw new Exception('Failed to finalize order in the database.');
    }

    // Success: Redirect to success page
    $_SESSION['success_message'] = 'Payment successful! Your order is confirmed.';
    header('Location: order-success.php?order_id=' . $order_code);
    exit;

} catch (Exception $e) {
        $errorMessage = $e->getMessage();
        $action = 'verify payment Error';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
      
    // Log error
    error_log('Verify Payment Error: ' . $e->getMessage());

    // **FIXED LOGIC**: Only attempt to update status if $order was successfully fetched
    // and its status is still 'pending_payment'.
    if (isset($pdo) && $order && $order['status'] === 'pending_payment') {
        try {
            $pdo->prepare("UPDATE orders SET status = 'failed' WHERE paystack_ref = ? AND status = 'pending_payment'")
                ->execute([$paystack_ref]);
        } catch (PDOException $pdo_e) {
        $errorMessage = $e->getMessage();
        $action = 'failed to update order status to failed';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
      
            error_log('Failed to update order status to failed: ' . $pdo_e->getMessage());
        }
    }

    $_SESSION['error_message'] = 'Payment failed: ' . $e->getMessage();
    header('Location: checkout.php'); // Or a dedicated payment failure page
    exit;
}