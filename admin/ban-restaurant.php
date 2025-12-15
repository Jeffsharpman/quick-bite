<?php
require_once 'layout/header.php';

$getId = $_GET['id'];
$status = $_GET['status'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      UPDATE restaurants 
      SET 
          status = ?
      WHERE id = ?;
  ");

  $deleteRowsStmt->execute([$status, $getId]);

 

    $success = true;
      header('Location: admin-restaurants.php?msg=restaurant update successfully');
      exit;


}


?>