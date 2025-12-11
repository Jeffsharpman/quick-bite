<?php

if (!isset($_GET['restaurant_id']) || !is_numeric($_GET['restaurant_id'])) {
    header('Location: index.php');
    exit;
}else {
  require_once 'includes/config_session.php';
  $restaurantId = $_GET['restaurant_id'];
  $_SESSION['restaurantId'] = $restaurantId;
  // print_r($_SESSION);
  header('Location: view-restaurant.php');
  exit;
}

?>