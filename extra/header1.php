<?php 
require_once './includes/config_session.php';
require_once './includes/db.php'; 
require_once './includes/functions.php'; 


if (!isLoggedIn()) { 
    redirect('login.php'); 
}

$userId =''; 
$id ='';

if (isset($_SESSION['userId'])) {
  $id = $_SESSION['userId'];
  $userId = $_SESSION['userId'];
}

$cartCount = calculateCartTotals()['count'];
$cartData = calculateCartTotals();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?=$title ?></title>

  <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.css" />

  <!-- global -->
  <link rel="stylesheet" href="assets/global.css" />
  <link rel="stylesheet" href="assets/header.css" />
  <link rel="stylesheet" href="assets/footer.css" />
  <link rel="stylesheet" href="assets/grid.css" />
  <link rel="stylesheet" href="assets/all-restaurant.css" />
  <!-- <link rel="stylesheet" href="assets/add.css" /> -->
  <!-- <link rel="stylesheet" href="assets/checkout.css"> -->
  <!-- <link rel="stylesheet" href="assets/address.css"> -->
  <!-- <link rel="stylesheet" href="assets/style.css" /> -->
  <link rel="stylesheet" href="assets/hero.css" />
  <!-- <link rel="stylesheet" href="assets/payment.css" /> -->
  <!-- <link rel="stylesheet" href="assets/review.css" /> -->
  <!-- <link rel="stylesheet" href="assets/track-orders.css" /> -->
</head>

<body>
  <header class="site-header">
    <div class="header-container">
      <a href="index.php" class="logo-section">
        <h1>QuickBite</h1>
        <span class="logo-icon" aria-hidden="true">🍕</span>
        <span class="tagline">Fast & Delicious</span>
      </a>
      <nav class="navbar">
        <ul>
          <li><a href="#" class="nav-link active">Home</a></li>
          <li><a href="#" class="nav-link">Menu</a></li>
          <li><a href="#" class="nav-link">Restaurants</a></li>
          <li><a href="#" class="nav-link highlight">Deals</a></li>
          <li><a href="#" class="nav-link">About</a></li>
        </ul>
      </nav>
      <div class="header-actions">
        <button class="btn btn-cart">
          <i class="fa fa-shopping-cart"></i>
          Cart
          <span class="cart-count"><?php echo $cartCount; ?></span>
        </button>
        <button class="btn btn-primary">
          <i class="fa fa-user"></i>
          Profile
        </button>
        <button class="menu-toggle" aria-label="Open menu">
          <i class="fa fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-menu">
    <div class="mobile-menu-header">
      <span>Menu</span>
      <button class="menu-close" aria-label="Close menu">
        <i class="fa fa-times"></i>
      </button>
    </div>
    <ul class="mobile-nav-links">
      <li><a href="#" class="highlight">Home</a></li>
      <li><a href="#">Menu</a></li>
      <li><a href="#">Restaurants</a></li>
      <li><a href="#" class="highlight">Deals</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Profile</a></li>
      <li><a href="#">Cart</a></li>
    </ul>
  </div>

  <script>
    const menuToggle = document.querySelector('.menu-toggle');
    const menuClose = document.querySelector('.menu-close');
    const mobileMenu = document.querySelector('.mobile-menu');

    menuToggle.addEventListener('click', () => {
      mobileMenu.classList.add('open');
    });

    menuClose.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
    });
  </script>

</body>