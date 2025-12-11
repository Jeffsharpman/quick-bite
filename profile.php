<?php 
$title = 'QuickBite - Profile page';
require_once 'layout/header.php'; 

if (isset($_SESSION['userId'])):

$query = "SELECT 
    u.name AS name,
    u.email AS email,
    c.image_url AS image
FROM users u
INNER JOIN customers c ON u.id = c.user_id
WHERE u.id = $userId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

?>


    <!-- Main Content -->
    <main class="profile-page">
      <section class="profile-section container">
        <!-- Page Header -->
        <header class="page-header">
          <h1>Profile</h1>
          <p>Manage your account settings</p>
        </header>

        <!-- User Info -->
         <?php if ($user){ ?>
        <div class="user-card">
          <div class="user-avatar">
            <img
              src="./uploads/<?=$user['image'] ?>"
              alt="John Doe's profile picture"
              onerror="this.src='../assets/food-pasta.jpg'"
            />
          </div>
          <div class="user-info">
            <h2 class="user-name"><?=$user['name'] ?></h2>
            <p class="user-email"><?=$user['email'] ?></p>
          </div>
        </div>
        <?php } else { ?>
          <div class="user-card">
          <div class="user-avatar">
            <img
              src=".././assets/food-pizza.jpg"
              alt="John Doe's profile picture"
              loading="lazy"
            />
          </div>
          <div class="user-info">
            <h2 class="user-name">John Doe</h2>
            <p class="user-email">john.doe@example.com</p>
          </div>
        </div>
        <?php } ?>

        <!-- Settings List -->
        <nav class="settings-list" aria-label="Account settings">
          <a href="account-settings.php" class="setting-item">
            <i class="fa fa-user-cog" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Account Settings</h3>
              <p>Update your profile</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="saved-address.php" class="setting-item">
            <i class="fa fa-map-marker-alt" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Saved Addresses</h3>
              <p>Manage delivery locations</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="payment-methods.php" class="setting-item">
            <i class="fa fa-credit-card" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Payment Methods</h3>
              <p>Manage cards & payments</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="favorites.php" class="setting-item">
            <i class="fa fa-heart" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Favorites</h3>
              <p>Your favorite restaurants</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="preferences.php" class="setting-item">
            <i class="fa fa-cog" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Preferences</h3>
              <p>App settings & notifications</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="my-orders.php" class="setting-item">
            <i class="fa fa-receipt" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Order history</h3>
              <p>View all order history</p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="contact.php" class="setting-item">
            <i class="fa fa-question" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>About</h3>
              <p>Contact, FAQ, </p>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>

          <a href="logout.php" class="setting-item">
            <i class="fa fa-sign-out-alt" aria-hidden="true"></i>
            <div class="setting-content">
              <h3>Logout</h3>
            </div>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
          </a>
        </nav>
      </section>
    </main>

<?php else:?>
  
<!-- Main Content -->
<main class="profile-page">
  <section class="profile-section container">
    <!-- Page Header -->
    <header class="page-header">
      <h1>Profile</h1>
      <p>Manage your account settings</p>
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