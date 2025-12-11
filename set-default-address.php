<?php
require_once 'layout/header.php';

$getId = $_GET['id'];

$is_default_status = 1;

if ($userId) {

   $unsetStmt = $pdo->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?");
  $unsetStmt->execute([$userId]);

  $stmt = $pdo->prepare("
    UPDATE addresses 
        SET 
            is_default = :is_default,
            updated_at = NOW()  -- Automatically update the timestamp
        WHERE 
            id = :address_id
    ");

    // 2. Execute the statement with named parameters (recommended for clarity)
    $stmt->execute([
        'is_default' => $is_default_status, 
        'address_id' => $getId // Parameter for the WHERE clause
    ]);

    $success = true;
      // Redirect to profile or addresses page
      header('Location: profile.php?msg=Address editted successfully');
      exit;


}


?>