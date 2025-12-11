<?php

require_once '../includes/config_session.php';
require_once '../includes/db.php';


$action = $_GET['action'] ?? '';
$reviewId = $_GET['id'] ?? null;



if ($action === 'approve') {
    $status = 'approved'; // Approved status
    $msg = 'Review approved successfully!';
} elseif ($action === 'decline') {
    $status = 'declined'; // Declined status
    $msg = 'Review status updated to declined.';
} else {
    // Handle invalid action parameter
    header('Location: restaurant-reviews.php?err=Invalid action requested');
    exit;
}

// 4. 💾 UPDATE DATABASE
try {
    $stmt = $pdo->prepare("
        UPDATE reviews 
        SET status = ?
        WHERE id = ?
    ");
    $stmt->execute([$status, $reviewId]);

    // 5. ✅ REDIRECT ON SUCCESS
    header("Location: restaurant-reviews.php?msg=" . urlencode($msg));
    exit;

} catch (PDOException $e) {
    // 5. ❌ REDIRECT ON DATABASE ERROR
    // Log the error in a production environment
    error_log("Moderation Database Error: " . $e->getMessage()); 
    header('Location: restaurant-reviews.php?err=' . urlencode('Database error during status update.'));
    exit;
}
?>