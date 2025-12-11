<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

$is_default_status = 1;

if ($userId) {

  $deleteRowsStmt = $pdo->prepare("
      DELETE FROM payment_methods 
      WHERE id = ?
  ");

  // This would delete ALL rows (addresses) that were previously marked as default (is_default = 1)
  $deleteRowsStmt->execute([$getId]);

 

    $success = true;
      // Redirect to profile or addresses page
      header('Location: profile.php?msg=Address editted successfully');
      exit;


}


?>