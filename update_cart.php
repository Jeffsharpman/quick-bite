<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update' && isset($_POST['id'], $_POST['quantity'])) {
        $id = $_POST['id'];
        $qty = max(1, intval($_POST['quantity']));

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $qty;
            $response['success'] = true;
        }
    }

    if ($action === 'remove' && isset($_POST['id'])) {
        $id = $_POST['id'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $response['success'] = true;
        }
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        $response['success'] = true;
    }

    // Recalculate totals
    $total_items = array_sum(array_column($_SESSION['cart'], 'quantity'));
    $total_price = array_sum(array_map(function($item) {
        return $item['price'] * $item['quantity'];
    }, $_SESSION['cart']));

    $response['total_items'] = $total_items;
    $response['total_price'] = number_format($total_price, 2);
    $response['cart'] = $_SESSION['cart'];
}

echo json_encode($response);
exit;