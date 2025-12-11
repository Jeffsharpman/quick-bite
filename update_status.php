<?php
require 'includes/functions.php';
// if (!isAdmin()) exit();

require 'includes/db.php';

if ($_POST['status']) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

header("Location: my-orders.php");