<?php
require_once '../includes/config_session.php';
print_r($_SESSION);
if (isset($_SESSION['userId']) && $_SESSION['role'] === 'admin') {
  header('Location:  admin-dashboard.php');
  exit;
}elseif(isset($_SESSION['userId']) && $_SESSION['role'] === 'rider'){
  header('Location:  rider-dashboard.php');
  exit;
}elseif(isset($_SESSION['userId']) && $_SESSION['role'] === 'branch_manager'){
  header('Location:  branch-dashboard.php');
  exit;
}elseif(isset($_SESSION['userId']) && $_SESSION['role'] === 'restaurant_owner'){
  header('Location:  restaurant-dashboard.php');
  exit;
}elseif(isset($_SESSION['userId']) && $_SESSION['role'] === 'staff'){
  header('Location:  staff-dashboard.php');
  exit;
}