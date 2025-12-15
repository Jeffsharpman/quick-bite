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
    ? trim($websiteTitle['restaurant_name']) . ' - Home' 
    : 'QuickBite - Home';

$websiteName = trim($websiteTitle['restaurant_name'] ?? '') 
    ? trim($websiteTitle['restaurant_name'])
    : 'QuickBite';

$websiteLogoPath = $websiteLogoUrl['site_logo'] ?? $websiteLogoPath;

$oldEmail = '';
$error = [];

if ($_POST) {
  $email = $_POST['email'];
  $password = $_POST['password']; 

  // sanitize input 
  $email = text_inputs($email);
  $password = text_inputs($password);

  $query = "SELECT id, name, email, password, status, role FROM users WHERE email = :email;";
  $stmt = $pdo->prepare($query);
  $stmt->bindParam(':email', $email);
  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
if ($result) {
   $userId = $result['id'];
}
 
  // validate email 
  if (isDataEmpty($email)) {
    $error[] = 'Email cannot be empty';
  }else if(emailValidation($email)){
    $error[] = 'Invalid email';
  }else if(!validateEmail($result)){
    $error[] = 'Email not found';
  }else{
    $oldEmail = $email;
  }

  if (isBanned($result)) {
    $error[] = 'Account Banned message customer care if there is any error';
  }

  // validate password 
  if (isDataEmpty($password)) {
    $error[] = 'Password cannot be empty';
  }else if($result && !password_verify($password, $result['password'])){
    $error[] = 'Incorrect Password';
  }

  if ($error) {
    $_SESSION['error'] = $error;
  }elseif(!isbanned($result)) {
    try {

      session_destroy();
      $newSessionId = session_create_id();
      $sessionId = $newSessionId . '-' . $userId;
      session_id($sessionId);
      session_start();
      $_SESSION['last_regeneration'] = time();
      $_SESSION['name'] = $result['name'];
      $_SESSION['userId'] = $result['id'];
      $_SESSION['role'] = $result['role'];

      if ($result && $result['role'] === 'customer') {
        logActivity(
          $userId,
          "User {$result['name']} Loggedin",
          "Loggedin: {$email} from IP: " . $_SERVER['REMOTE_ADDR']
        );

        redirect('index.php');
      }elseif ($result && in_array($result['role'], ['admin', 'rider', 'branch_manager', 'restaurant_owner', 'staff'])) {
        logActivity(
          $userId,
          "{$result['role']} {$result['name']} Loggedin",
          "Loggedin: from IP: " . $_SERVER['REMOTE_ADDR']
        );

        redirect('admin/redirect-page.php');
      }
      
    } catch(Exception $e) {
        $errorMessage = $e->getMessage();
        $action = 'Login Error';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($userId, $action, $description);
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
  <link rel="stylesheet" href="assets/login.css">
</head>

<body>

  <main class="login-page">
    <div class="login-container">
      <div class="login-header">
        <h1><?= $websiteName ?> Login</h1>
        <p>Welcome back!</p>
      </div>

      <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error"><?= $_SESSION['error'][0]; ?></div>
      <?php endif; ?>

      <form id="login-form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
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

        <div class="forgot-password">
          <a href="#">Forgot password?</a>
        </div>

        <button type="submit" class="login-btn">
          <i class="fas fa-sign-in-alt"></i> Login Now
        </button>
      </form>
      

      <p class="signup-link">
        New to <?= $websiteName ?>? <a href="signup.php">Create an account</a>
      </p>
    </div>
  </main>
</body>

</html>
<?php
unset($_SESSION['error']);
$oldEmail = '';
?>