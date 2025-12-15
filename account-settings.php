<?php
$title = 'QuickBite - Account Settings';
require_once 'layout/header.php';

$errors = [];
$success_msg = '';

$query = "SELECT 
  bio, image_url,	preferred_payment_method
  FROM  customers 
  WHERE user_id = $userId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$recordExists = (bool)$user;


$oldImage = 'jane.jpg';
$oldBio = $oldPaymentMethod ='';
if ($recordExists) { 
  $oldImage = $user['image_url'];
  $newLogoPath = $user['image_url'];
  $oldBio = $user['bio'];
  $oldPaymentMethod = $user['preferred_payment_method'];
}else{
  $oldImage = $oldBio = $oldPaymentMethod ='';
}



$payment = $paymentErr = '';
$bio = $bioErr = '';
$imagePicsError = $image = $imageName = $imageSize = $imageTmpName = '';
$error = false;
$imageError = $imageFile['error'] ?? UPLOAD_ERR_NO_FILE;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $payment = $_POST['payment'];
  $bio = $_POST['bio'];

  $imageFile = $_FILES['profilePics'];
  $imageError = $imageFile['error'];
  $imageType = $imageFile['type'];
  $uploadDir = 'uploads/';

  $maxSize = 024 *024 * 10000;
  $allowedExts = ['jpg', 'jpeg', 'png'];
  $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
  

     if ($imageError !== UPLOAD_ERR_NO_FILE) {
        $imageName = $imageFile['name'];
        $imageTmpName = $imageFile['tmp_name'];
        $imageSize = $imageFile['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        if ($imageError !== UPLOAD_ERR_OK) {
            $errors[] = 'Error uploading image. Code: ' . $imageError;
        } else if ($imageSize > $maxSize) {
            $errors[] = 'Image too big. Max size is 10MB.';
        } else if (!in_array($imageExt, $allowedExts)) {
            $errors[] = 'Image type not allowed. Must be JPG, JPEG, or PNG.';
        } else {
            // No file errors, proceed to move file
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Generate unique filename
            $newFileName = uniqid('logo_') . ".$imageExt";
            $uploadPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($imageTmpName, $uploadPath)) {
                $newLogoPath = $newFileName;
                // Optional: Delete old logo if it wasn't the default
                if ($oldImage && file_exists($oldImage) && $oldImage !== 'default-logo.jpg') {
                  unlink($oldImage); 
                }
            } else {
                $errors[] = 'Failed to move the uploaded file.';
            }
        }
    } 

    if (empty($errors)) {
      try {
      
        if ($recordExists) {
          $query = "UPDATE customers SET image_url = :image_url, bio = :bio, preferred_payment_method = :preferred_payment_method WHERE user_id = :user_id;";
        }else {
          $query = "INSERT INTO customers (user_id, image_url, bio, preferred_payment_method) VALUES (:user_id, :image_url, :bio, :preferred_payment_method);";
        }

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':image_url', $newLogoPath);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':preferred_payment_method', $payment);
        $stmt->execute();
        redirect('account-settings.php');
      } catch(Exception $e) {
        $errorMessage = $e->getMessage();
        $action = 'account settings';
        $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
        errorLogActivity($newUserId, $action, $description);
      }
    }

}

?>

<main class="profile-page">
  <section class="profile-section container">
    <header class="page-header">
      <h1>Account Settings</h1>
      <p>Update your personal information</p>
    </header>

    <form class="settings-form" method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <!-- Logo Upload -->
          <div class="profile-avatar">
            <img id="logoPreview"  src="./uploads/<?=$oldImage ?>" alt="Restaurant Logo">
            <label for="logoUpload" class="avatar-upload">
              <!-- <i class="fas fa-camera"></i> -->
            </label>
            <input name="profilePics" type="file" id="logoUpload" accept="image/*" hidden>
          </div>

        <div class="form-group">
            <label for="payment">Preferred Payment Method</label>
            <select name="payment" id="payment">
                
                <option value="card" 
                    <?php if ($oldPaymentMethod === 'card') echo 'selected'; ?>>
                    Card
                </option>
                
                <option value="cash_on_delivery"
                    <?php if ($oldPaymentMethod === 'cash_on_delivery') echo 'selected'; ?>>
                    Cash on Delivery
                </option>
                
                <option value="bank_transfer"
                    <?php if ($oldPaymentMethod === 'bank_transfer') echo 'selected'; ?>>
                    Bank Transfer
                </option>

                <option value="bank_transfer"
                    <?php if ($oldPaymentMethod === 'online') echo 'selected'; ?>>
                    Online Transfer
                </option>
                
            </select>
        </div>

      <div class="form-group">
        <label for="bio">bio</label>
        <input name="bio" type="text" id="bio" value="<?=$oldBio ?>" />
      </div>

      <button type="submit" class="btn-primary">Save Changes</button>
    </form>
  </section>
</main>

<?php require_once 'layout/footer.php';?>