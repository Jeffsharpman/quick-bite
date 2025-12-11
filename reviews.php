<?php
$title = 'QuickBite - Customers reviews'; include 'layout/header.php'; ?>

<main class="container">
  <div class="page-hero"><h1>Customer Reviews</h1></div>

  <sction style="display:grid; gap:2rem; margin:2rem 0;">
    <?php
        $query = "SELECT 
                    r.id AS reviewId,
                    r.rating,
                    r.comment,
                    r.created_at,
                    
                    -- User info
                    u.id AS userId,
                    u.name AS userName,
                    
                    -- Order info
                    o.order_code,
                    c.image_url AS profileImage,
                    
                    -- Menu item info
                    m.name AS menu_name
                    

                FROM reviews r
                LEFT JOIN users u          ON r.user_id = u.id
                LEFT JOIN orders o         ON r.order_id = o.id
                LEFT JOIN menu m           ON r.menu_id = m.id
                LEFT JOIN customers c           ON r.user_id = c.user_id
                WHERE r.status = 'approved'
                ORDER BY r.created_at DESC;";
                $stmt = $pdo->prepare($query);
                $stmt->execute();
                while ($r = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>


    <div class="review-card" style="background:hsl(var(--card)); padding:2rem; border-radius:16px; border-left:5px solid #ff9800;">
      <div class="review-card-header">
        <img src="uploads/<?= $r['profileImage'] ?>" onerror="this.src='uploads/logo.jpg';" class="review-card-img" >
        <h3><?= htmlspecialchars($r['userName']) ?></h3>
      </div>
      <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
      <span style="color:#ff9800; font-size:1.5rem;"><?= str_repeat('★', $r['rating']) ?></span>
      <br>
      <small style="color:#888;">Posted on <?= date('D, M d, Y', strtotime($r['created_at'])); ?></small>
    </div>
    <?php endwhile; ?>
    </section>
  




<?php
require_once 'layout/footer.php';
?>
