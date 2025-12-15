<?php 
require_once 'includes/functions.php';
require_once 'includes/config_session.php';

if (isLoggedIn() && !empty($_SESSION['role'])) {
    $role = $_SESSION['role'];

    if ($role === 'customer') {
        redirect('index.php');
        exit;
    }

    $staffRoles = ['admin', 'rider', 'branch_manager', 'restaurant_owner', 'staff'];
    if (in_array($role, $staffRoles)) {
        redirect('admin/redirect-page.php');
        exit;
    }
}

require_once 'includes/db.php';

$websiteTitle = getSiteSettings(['restaurant_name']);
$websiteLogoUrl = getSiteSettings(['site_logo']);
$websiteLogoPath = './uploads/site/site-logo.png';

$websiteTitle = trim($websiteTitle['restaurant_name'] ?? '') 
    ? trim($websiteTitle['restaurant_name']) . ' - Signup' 
    : 'QuickBite - Signup';

$websiteName = trim($websiteTitle['restaurant_name'] ?? '') 
    ? trim($websiteTitle['restaurant_name'])
    : 'QuickBite';

$websiteLogoPath = $websiteLogoUrl['site_logo'] ?? $websiteLogoPath;

$oldName = $oldEmail = $oldAddress = $oldPhoneNumber = '';
$error = [];

if ($_POST) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $phoneNumber = $_POST['phone_number'];

  // sanitize input 
  $name = text_inputs($name);
  $email = text_inputs($email);
  $password = text_inputs($password);
  $phoneNumber = text_inputs($phoneNumber);

  $query = "SELECT email FROM users WHERE email = :email AND role = 'customer';";
  $stmt = $pdo->prepare($query);
  $stmt->bindParam(':email', $email);
  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_ASSOC);

  // validate name 
  if (isDataEmpty($name)) {
    $error[] = 'Fullname cannot be empty'; 
  }elseif (usernamelength($name)) {
    $error[] = 'Fullname too short';
  }else{
    $oldName = $name;
  }

  // validate email 
  if (isDataEmpty($email)) {
    $error[] = 'Email cannot be empty';
  }else if(emailValidation($email)){
    $error[] = 'Invalid email';
  }else if(validateEmail($result)){
    $error[] = 'Email registered';
  }else{
    $oldEmail = $email;
  }

  // validate password 
  if (isDataEmpty($password)) {
    $error[] = 'Password cannot be empty';
  }else if(passwordlength($password)){
    $error[] = 'Password too short';
  }else if(passwordCharacter($password)){
    $error[] = 'Password must contain at least a capital, small letter and a special character';
  }

  // validate phone number 
   if (isDataEmpty($phoneNumber)) {
    $error[] = 'Phone Number cannot be empty';
  }else{
    $oldPhoneNumber = $phoneNumber;
  }

  if ($error) {
    $_SESSION['error'] = $error;
  }else {
    try {
      $status = 'active';
      require_once './includes/hashedpwd.php';
      $passwordHash = hashPassword($password);
      $query = "INSERT INTO users 
      (name, email, password, phone_number, role, status)
      VALUES 
      (:name, :email, :password, :phone_number, 'customer', :status);";

      $stmt = $pdo->prepare($query);
      $stmt->bindParam(':name', $name, PDO::PARAM_STR);
      $stmt->bindParam(':email', $email, PDO::PARAM_STR);
      $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR); 
      $stmt->bindParam(':phone_number', $phoneNumber, PDO::PARAM_STR);
      $stmt->bindParam(':status', $status, PDO::PARAM_STR);

      $stmt->execute();

      $newUserId = $pdo->lastInsertId();

      // 2. Now log the registration activity using the real user ID
      logActivity(
          $newUserId,
          "User Registered",
          "New account created: from IP: " . $_SERVER['REMOTE_ADDR']
      );

      redirect('login.php');
    } catch(Exception $e) {
        $errorMessage = $e->getMessage();
        $action = 'Signup Error';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
    }
  }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $websiteTitle ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="assets/global.css"> <!-- Your main global styles -->
  <link rel="stylesheet" href="assets/signup.css">
</head>

<body>

  <main class="signup-page">
    <div class="signup-container">
      <div class="signup-header">
        <h1><?= $websiteName ?> Signup</h1>
        <p>Join <?= $websiteName ?> for QuickBites</p>
      </div>
      <?php if(isset($_SESSION['error'])): ?>
      <div class="alert alert-error"><?=$_SESSION['error'][0] ?></div>
      <?php endif ?>
      <form id="signup-form" action="" method="POST">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input name="name" type="text" id="name" placeholder="e.g., Mama's Kitchen" value="<?=$oldName ?>">
          <i class="fas fa-utensils"></i>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input name="email" type="text" id="email" placeholder="restaurant@example.com" value="<?=$oldEmail ?>">
          <i class="fas fa-envelope"></i>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input name="password" type="password" id="password" placeholder="••••••••">
          <i class="fas fa-lock"></i>
        </div>

        <div class="form-group">
          <label for="phone_number">Phone Number</label>
          <input name="phone_number" type="tel" id="phone_number" placeholder="+234 801 234 5678"
            value="<?=$oldPhoneNumber ?>">
          <i class="fas fa-phone"></i>
        </div>

        <button type="submit" class="submit-btn">
          <i class="fas fa-arrow-right"></i> Create Account
        </button>
      </form>

      <p class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </p>
    </div>
  </main>
</body>

</html>

<?php
unset($_SESSION['error']);
$oldEmail = $oldName = $oldAddress = $oldPhoneNumber = '';
?>