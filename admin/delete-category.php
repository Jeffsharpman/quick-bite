<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM categories 
      WHERE id = ?
  ");

  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      header('Location: restaurant-categories.php?msg=Category Deleted successfully');
      exit;


}


?>