<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM branches 
      WHERE id = ?
  ");

  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      header('Location: restaurant-branches.php?msg=branch Deleted successfully');
      exit;


}


?>