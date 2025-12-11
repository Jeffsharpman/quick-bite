<?php
require_once 'layout/header.php';

$getId = $_GET['id'];
$status = $_GET['status'];

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      UPDATE users 
      SET 
          status = ?
      WHERE id = ?;
  ");

  $deleteRowsStmt->execute([$status, $getId]);

 

    $success = true;
      header('Location: admin-customers.php?msg=user update successfully');
      exit;


}


?>