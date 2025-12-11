<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM restaurants 
      WHERE id = ?
  ");

  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      header('Location: admin-restaurant.php?msg=restaurant Deleted successfully');
      exit;


}


?>