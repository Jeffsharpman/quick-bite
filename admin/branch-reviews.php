<?php $title = 'QuickBite - Reviews'; require_once 'layout/header.php'; 


$query = "SELECT ROUND(AVG(rating), 1) AS a FROM reviews WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'approved';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$averageRating = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(rating) AS o FROM reviews WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'approved';";
$stmt = $pdo->prepare($query);
$stmt->execute();
$ratingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT 
    r.id AS reviewId,
    r.rating,
    r.comment,
    r.created_at,
    r.status,
    
    -- User info
    u.id AS userId,
    u.name AS userName,
    
    -- Order info
    o.order_code,
    
    -- Menu item info
    m.name AS menu_name,
    m.image AS menu_image
    

FROM reviews r
LEFT JOIN users u          ON r.user_id = u.id
LEFT JOIN orders o         ON r.order_id = o.id
LEFT JOIN menu m           ON r.menu_id = m.id
WHERE r.restaurant_id = $restaurantId AND r.branch_id = $branchId
ORDER BY r.created_at DESC;";
$stmt = $pdo->prepare($query);
$stmt->execute();
?> 

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Customer Reviews</h1>
        <div style="color: hsl(45 90% 55%); font-size:1.5rem;">
          <span class="review-color">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="<?= $i <= $averageRating['a'] ? 'fas' : 'far' ?> fa-star"></i>
            <?php endfor; ?>
          </span>
          <strong style="margin-left:0.5rem; color:hsl(var(--foreground))"><?=$averageRating['a'] ?> (<?=$ratingCount['o'] ?> reviews)</strong>
        </div>
      </div>

      <div class="review-list">
   

<div class="review-list">
    <?php while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)) : 
        $reviewId = $rows['reviewId'];
        $isApproved = $rows['status']; // Assuming you added this column
    ?>
    <div class="review-card">
        <div class="review-header">
            <strong><?= htmlspecialchars($rows['userName']) ?></strong>
            <div class="rating-status-group">
              <span class="review-color">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="<?= $i <= $reviewId ? 'fas' : 'far' ?> fa-star"></i>
                <?php endfor; ?>
              </span>
            </div>
        </div>

       
          
        <p><?= htmlspecialchars($rows['comment']) ?></p>

        <small><?= date('D, M d, Y', strtotime($rows['created_at'])); ?> • Order #<?= htmlspecialchars($rows['order_code']) ?></small>
        
            <div class="admin-actions">
              <?php if ($isApproved === 'pending'): ?>
                    <a href="moderation.php?action=approve&id=<?= $reviewId ?>" class="btn-action approve">
                        <i class="fas fa-check"></i> Approve
                    </a>
                    <a href="moderation.php?action=decline&id=<?= $reviewId ?>" class="btn-action decline">
                        <i class="fas fa-times"></i> Decline
                    </a>
              <?php elseif($isApproved === 'approved'): ?>
                <a class="btn-action approve disabled-link">
                        <i class="fas fa-check"></i> Approved
                    </a>
              <?php elseif($isApproved === 'declined'): ?>
                <a class="btn-action decline disabled-link">
                        <i class="fas fa-times"></i> Declined
                    </a>
              <?php endif; ?>
            </div>
    </div>
    <?php endwhile ?>
</div>
      </div>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>