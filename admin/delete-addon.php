<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM addons 
      WHERE id = ?
  ");

  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      header('Location: restaurant-addons.php?msg=Addon deleted successfully');
      exit;


}


?>