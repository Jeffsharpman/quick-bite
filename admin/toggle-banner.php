<?php
require_once 'layout/header.php';

$getId = $_GET['id'];
$getStatus = $_GET['status'];

if ($userId) {

  $updateRowsStmt = $pdo->prepare("
      UPDATE banners SET active = ? 
      WHERE id = ?
  ");

  $updateRowsStmt->execute([$getStatus, $getId]);

 

    $success = true;
      header('Location: content-management.php?msg=Addon deleted successfully');
      exit;


}


?>