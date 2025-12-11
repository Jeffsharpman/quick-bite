<?php
$title = 'QuickBite - Restaurant Profile';
require_once 'layout/header.php';


$restaurantId = $_SESSION['userId'];

$query = "SELECT u.name, u.address, u.phone_number FROM users u WHERE id = :id AND role = 'admin';";
$stmt = $pdo->prepare($query);
$stmt->bindParam(":id", $restaurantId);
$stmt->execute();
$userInfo = $stmt->fetch(PDO::FETCH_ASSOC);

$oldAddress = $oldName = $oldpPhoneNumber = '';
$errors = [];
if ($userInfo) {
  $oldpPhoneNumber = $userInfo['phone_number']; 
  $oldName = $userInfo['name']; 
  $oldAddress = $userInfo['address']; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
        // Sanitize and validate inputs
        $name = trim($_POST['name'] ?? '');
        $phoneNumber = trim($_POST['phone'] ?? '');
        $address = $_POST['address'] ?? '';

        // Name validation
        if (empty($name)) {
            $errors[] = "Name is required.";
        } elseif (strlen($name) < 2 || strlen($name) > 50) {
            $errors[] = "Name must be between 2 and 50 characters.";
        } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $errors[] = "Name can only contain letters and spaces.";
        }else {
            $oldName = htmlspecialchars($name);
        }

        // phonenumber validation 
        if (empty($phoneNumber)) {
          $errors[] = "phoneNumber is required.";
        }else {
            $oldpPhoneNumber = htmlspecialchars($oldpPhoneNumber);
        }

        // address validation 
        if (empty($address)) {
          $errors[] = "Address is required.";
        }else {
            $oldAddress = htmlspecialchars($address);
        }

        // If no errors, process signup
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
        }else {
          
          $query = "UPDATE users SET name = :name, address = :address, phone_number = :phone_number WHERE id = :id"; 

          $stmt = $pdo->prepare($query);
          $stmt->bindParam(":name", $name);
          $stmt->bindParam(":address", $address);
          $stmt->bindParam(":phone_number", $phoneNumber);
          $stmt->bindParam(":id", $restaurantId);
          $stmt->execute();

          // Redirect to avoid resubmission
          // header("Location: restaurant-login.php");
          // exit;
        }
    
}

?>

  <!-- Main Wrapper -->
  <div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
      <section class="container">
        <div class="page-header">
          <h1>Restaurant Profile</h1>
        </div>
        

        <div class="profile-container">
          <!-- Logo Upload -->
          <div class="profile-avatar">
            <img id="logoPreview" src="../../assets/photo-1625916231024-11d21e549174.jpg" alt="Restaurant Logo">
            <label for="logoUpload" class="avatar-upload">
              <i class="fas fa-camera"></i>
            </label>
            <input type="file" id="logoUpload" accept="image/*" hidden>
          </div>
 
          <form id="profileForm" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" >
            <div class="form-group">
              <label for="restaurantName">Restaurant Name</label>
              <input name="name" type="text" id="restaurantName" value="<?=$oldName;  ?>" >
              <i class="fas fa-store"></i>
            </div>

            <div class="form-group">
              <label for="restaurantAddress">Address</label>
              <textarea name="address" id="restaurantAddress" rows="2" ><?=$oldAddress ?> </textarea>
              <i class="fas fa-map-marker-alt"></i>
            </div>

            <div class="form-group">
              <label for="restaurantPhone">Phone Number</label>
              <input name="phone" type="tel" id="restaurantPhone" value="<?=$oldpPhoneNumber ?>"  >
              <i class="fas fa-phone"></i>
            </div>

            <button type="submit" class="btn-primary" id="saveBtn">
              <span class="btn-text">Update Profile</span>
              <i class="fas fa-spinner fa-spin spinner"></i>
            </button>
          </form>
          <?php if (isset($_SESSION['errors'])):?>
            <div class="alt alert-err"><?= $_SESSION['errors'][0]; ?></div>
        <?php endif; ?>

          <div class="alert alert-success" id="successAlert">
            <i class="fas fa-check-circle"></i> Profile updated successfully!
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- Mobile Nav (Profile Active) -->
  <!-- <nav class="mobile-nav mobile-tab">
    <div class="nav-links">
      <a href="restaurant-dashboard.php" class="nav-link">
        <i class="fa fa-tachometer-alt"></i><span>Dashboard</span>
      </a>
      <a href="restaurant-menu.php" class="nav-link">
        <i class="fa fa-utensils"></i><span>Menu</span>
      </a>
      <a href="restaurant-orders.php" class="nav-link">
        <i class="fa fa-shopping-bag"></i><span>Orders</span>
      </a>
      <a href="restaurant-profile.php" class="nav-link active">
        <i class="fa fa-user-cog"></i><span>Profile</span>
      </a>
    </div>
  </nav> -->

<?php require_once 'layout/footer.php'; ?>