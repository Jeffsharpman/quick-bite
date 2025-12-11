<?php
$title = 'QuickBite - Order history';
require_once 'layout/header.php';

if (isset($_SESSION['userId'])):

$id = $_SESSION['userId'];
$stmt = $pdo->query("SELECT * FROM orders WHERE user_id = $id ORDER BY id DESC" );
?>

<div class="tracking-container order-history-container">
    <header class="tracking-header">
        <h1>Your Past Orders</h1>
        <p>A list of all orders placed under your account.</p>
    </header>

    <section class="order-history">
        <?php while ($order = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <a href="track_order.php?id=<?=$order['id'] ?>" class="history-item ">
            <div class="item-details">
                <span class="order-code">#<?=$order['order_code'] ?></span>
                <!-- <span class="restaurant-name">The Fancy Diner Branch A</span> -->
                <span class="order-date"><i class="far fa-clock"></i> Ordered: <?=$order['created_at'] ?></span>
            </div>
            <div class="item-summary">
                <span class="order-status status-<?=$order['status'] ?>"><?=$order['status'] ?></span>
                <span class="item-total">N<?=$order['grand_total'] ?></span>
                <i class="fas fa-chevron-right"></i>
            </div>
        </a>
        <?php endwhile ?>
        
        </section>
</div>

<?php else:?>
  
<!-- Main Content -->
<main class="profile-page">
  <section class="profile-section container">
    <!-- Page Header -->
    <header class="page-header">
      <h1>Orders</h1>
      <p>Manage your orders</p>
    </header>

    <nav class="settings-list" aria-label="Account settings">
      <a href="login.php" class="setting-item">
        <i class="fa fa-sign-in-alt" aria-hidden="true"></i>
        <div class="setting-content">
          <h3>Login</h3>
          <p>Login to gain full access</p>
        </div>
        <i class="fa fa-chevron-right" aria-hidden="true"></i>
      </a>
    </nav>
  </section>
</main>
  
<?php endif;
require_once 'layout/footer.php'; ?>  