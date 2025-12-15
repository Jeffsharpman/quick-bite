<?php
// includes/encrypt.php  ←  This file is NOT committed to Git

// if (!getenv('ENCRYPTION_KEY') && !isset($_ENV['ENCRYPTION_KEY'])) {
//     die('ENCRYPTION_KEY is not set in environment variables!');
// }

// define('ENCRYPTION_KEY', getenv('ENCRYPTION_KEY'));
// define('CIPHER', 'AES-256-CBC');

// function encrypt_string($plain_text) {
//     $iv = random_bytes(openssl_cipher_iv_length(CIPHER));
//     $encrypted = openssl_encrypt($plain_text, CIPHER, ENCRYPTION_KEY, 0, $iv);
//     return base64_encode($encrypted . '::' . base64_encode($iv));
// }

// function decrypt_string($encrypted_string) {
//     if (empty($encrypted_string)) return '';
//     $decoded = base64_decode($encrypted_string);
//     $parts = explode('::', $decoded, 2);
//     if (count($parts) !== 2) return '';
//     list($encrypted_data, $iv) = $parts;
//     $iv = base64_decode($iv);
//     return openssl_decrypt($encrypted_data, CIPHER, ENCRYPTION_KEY, 0, $iv) ?: '';
// }

// require '../includes/functions.php';
// if (!isAdmin()) exit();

require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $role = $_POST['role'];
        $orderId = $_POST['order_id'];
        $riderId = $_POST['rider_id'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, rider_id = ? WHERE id = ?");
        $stmt->execute([$status, $riderId, $orderId]);
        echo 'success';
        echo $orderId;
    } catch (Exception $e) {
        echo 'error';
    }
    
}

if ($role === 'staff') {
    header("Location: staff-orders.php");
}
if ($role === 'rider') {
    header("Location: rider-orders.php");
}