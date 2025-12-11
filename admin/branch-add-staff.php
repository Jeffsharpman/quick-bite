<?php $title = 'QuickBite - Customers'; require_once 'layout/header.php'; 


$oldName = $oldEmail = $oldAddress = $oldPhoneNumber = '';
$error = [];


if ($_POST) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $phoneNumber = $_POST['phone_number'];
  $branchId = $_POST['branch'];

  // sanitize input 
  $name = text_inputs($name);
  $email = text_inputs($email);
  $password = text_inputs($password);
  $phoneNumber = text_inputs($phoneNumber);
  // $branchid = text_inputs($branchid);

  $query = "SELECT email FROM users WHERE email = :email AND role = 'staff' AND restaurant_id = $restaurantId AND branch_id = $branchId;";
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
      $role = 'staff';
      $status = 'active';

      require_once '../includes/hashedpwd.php';
      $passwordHash = hashPassword($password);
      $quer = "INSERT INTO users 
      (name, email, password, phone_number, role, restaurant_id, branch_id, status)
      VALUES 
      (:name, :email, :password, :phone_number, :role, :restaurant_id, :branch_id, :status);";

      $stmt = $pdo->prepare($quer);
      $stmt->bindParam(':name', $name, PDO::PARAM_STR);
      $stmt->bindParam(':email', $email, PDO::PARAM_STR);
      $stmt->bindParam(':phone_number', $phoneNumber, PDO::PARAM_STR); 
      $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR); 
      $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_STR);
      $stmt->bindParam(':branch_id', $branchId, PDO::PARAM_STR);
      $stmt->bindParam(':role', $role, PDO::PARAM_STR);
      $stmt->bindParam(':status', $status, PDO::PARAM_STR);

      $stmt->execute();

        $newUserId = $pdo->lastInsertId();


      // 2. Now log the registration activity using the real user ID
    logActivity(
        $newUserId,
        "Staff Creation",
        "New Staff created: from IP: " . $_SERVER['REMOTE_ADDR']
    );

      redirect('branch-staff.php');
    } catch(Exception $e) {
        $error[] = "Error: " . $e->getMessage();
        $_SESSION['error'] = $error;
    }
  }

}
?>
  <link rel="stylesheet" href="./src/signup.css">

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Staff</h1>
      </div>

    <div class="signup-container">
      <?php if(isset($_SESSION['error'])): ?>
        <div class="alert-err" ><?=$_SESSION['error'][0]?></div>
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
        

        <div>
          <label for="branch">select branch</label>
          <select name="branch" id="branch">
            <?php foreach ($branches as $key) : ?>
            <option value="<?=$key['id'] ?>"><?=$key['branch_name'] ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <button type="submit" class="submit-btn">
          <i class="fas fa-arrow-right"></i> Add new Restaurant
        </button>
      </form>

    </div>


<?php
unset($_SESSION['error']);
$oldEmail = $oldName = $oldAddress = $oldPhoneNumber = '';
?>




       
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>