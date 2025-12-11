<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM banners 
      WHERE id = ?
  ");

  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      header('Location: content-management.php?msg=Addon deleted successfully');
      exit;


}


?>