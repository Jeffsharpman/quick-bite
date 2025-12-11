<?php
 require_once 'includes/config_session.php';

if (!isset($_SESSION['restaurantId']) || !is_numeric($_SESSION['restaurantId'])) {
    header('Location: index.php');
    exit;
}else {
  unset($_SESSION['restaurantId']);
  unset($_SESSION['cart']);
  header('Location: index.php');
    exit;
}

?>