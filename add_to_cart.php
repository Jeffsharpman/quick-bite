<?php
// ←←← THIS LINE MUST BE THE VERY FIRST LINE (NO SPACE OR HTML BEFORE IT!)
session_start();                  
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['success' => false];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Allow GET request to load cart data
if ($action === 'load' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $totals = calculateCartTotals();
    $totals['success'] = true;
    echo json_encode($totals);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

// ——————— ADD TO CART ———————
if ($action === 'add' && !empty($_POST['id'])) {
    $id        = $_POST['id'];
    $name      = $_POST['name'] ?? 'Unknown Item';
    $price     = floatval($_POST['price']);
    $restaurantId= $_POST['restaurantId'] ?? NULL;
    $branchId= $_POST['branchId'] ?? NULL;
    $image     = $_POST['image'] ?? 'default-food.jpg';

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'id'         => $id,
            'name'       => $name,
            'price'      => $price,
            'quantity'   => 1,
            'restaurantId'=> $restaurantId,
            'branchId'=> $branchId,
            'image'      => $image
        ];
    }
    $response['success'] = true;
}

// ——————— UPDATE QUANTITY ———————
if ($action === 'update_quantity' && isset($_POST['id'], $_POST['quantity'])) {
    $id  = $_POST['id'];
    $qty = max(1, intval($_POST['quantity']));
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] = $qty;
        $response['success'] = true;
    }
}

// ——————— REMOVE ITEM ———————
if ($action === 'remove' && !empty($_POST['id'])) {
    unset($_SESSION['cart'][$_POST['id']]);
    $response['success'] = true;
}

// ——————— CLEAR CART ———————
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    $response['success'] = true;
}

// Return updated cart data
echo json_encode(array_merge($response, calculateCartTotals()));
exit;