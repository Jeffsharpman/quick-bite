<?php

$title = 'QuickBite - Edit   Addresses';
require_once 'layout/header.php';

$getId = $_GET['id'];
$errors = [];
$success = false;

$query = "SELECT * FROM addresses WHERE id = $getId";
$stmt = $pdo->prepare($query);
$stmt->execute();
$result = $stmt->fetch();

$oldStreet = $result['street'];
$oldCity = $result['city'];
$oldState = $result['state'];
$oldZipcode = $result['zip_code'];
$oldCountry = $result['country'];
$oldTitle = $result['title'];
$oldDefault = $result['is_default'];


// Form fields
$street = $city = $state = $zip_code = $country = $title = '';
$is_default = 0;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $street = trim($_POST['street'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip_code = trim($_POST['zip_code'] ?? '');
    $country = trim($_POST['country'] ?? 'Nigeria'); // Default to Nigeria based on sample data
    $title = trim($_POST['title'] ?? '');
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    // Basic validation
    if (empty($street)) $errors['street'] = 'Street address is required';
    if (empty($city)) $errors['city'] = 'City is required';
    if (empty($state)) $errors['state'] = 'State is required';
    if (empty($zip_code)) $errors['zip_code'] = 'Zip code is required';
    if (empty($country)) $errors['country'] = 'Country is required';
    if (empty($title)) $errors['title'] = 'Title is required (e.g., Home, Work)';

    if (empty($errors)) {
        try {
            // If setting as default, unset others
            if ($is_default) {
                $unsetStmt = $pdo->prepare("UPDATE addresses SET is_default = 0 WHERE user_id = ?");
                $unsetStmt->execute([$userId]);
            }

            $stmt = $pdo->prepare("
              UPDATE addresses 
              SET 
                  user_id = :user_id,
                  street = :street,
                  city = :city,
                  state = :state,
                  zip_code = :zip_code,
                  country = :country,
                  is_default = :is_default,
                  title = :title,
                  updated_at = NOW()  -- Automatically update the timestamp
              WHERE 
                  id = :address_id
          ");

          // 2. Execute the statement with named parameters (recommended for clarity)
          $stmt->execute([
              'user_id' => $userId, 
              'street' => $street, 
              'city' => $city, 
              'state' => $state, 
              'zip_code' => $zip_code, 
              'country' => $country, 
              'is_default' => $is_default, 
              'title' => $title,
              'address_id' => $getId // Parameter for the WHERE clause
          ]);

            $success = true;
            // Redirect to profile or addresses page
            header('Location: profile.php?msg=Address added successfully');
            exit;

        } catch(Exception $e) {
            $errorMessage = $e->getMessage();
            $action = 'edit address';
            $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
            errorLogActivity($newUserId, $action, $description);
        }
    }
}

?>

    <main class="add-address-container">
        <h2><i class="fas fa-plus-circle"></i> Edit Address</h2>

        <?php if ($success): ?>
            <div class="success-msg">Address edited successfully!</div>
        <?php endif; ?>

        <?php if (isset($errors['db'])): ?>
            <div class="error"><?= htmlspecialchars($errors['db']) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($oldTitle) ?>" placeholder="e.g., Home, Work">
                <?php if (isset($errors['title'])): ?><div class="error"><?= $errors['title'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="street">Street Address *</label>
                <input type="text" id="street" name="street" value="<?= htmlspecialchars($oldStreet) ?>" placeholder="e.g., 3789 User St">
                <?php if (isset($errors['street'])): ?><div class="error"><?= $errors['street'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="city">City *</label>
                <input type="text" id="city" name="city" value="<?= htmlspecialchars($oldCity) ?>" placeholder="e.g., Lagos">
                <?php if (isset($errors['city'])): ?><div class="error"><?= $errors['city'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="state">State *</label>
                <input type="text" id="state" name="state" value="<?= htmlspecialchars($oldState) ?>" placeholder="e.g., Lagos">
                <?php if (isset($errors['state'])): ?><div class="error"><?= $errors['state'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="zip_code">Zip Code *</label>
                <input type="text" id="zip_code" name="zip_code" value="<?= htmlspecialchars($oldZipcode) ?>" placeholder="e.g., 100001">
                <?php if (isset($errors['zip_code'])): ?><div class="error"><?= $errors['zip_code'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="country">Country *</label>
                <input type="text" id="country" name="country" value="<?= htmlspecialchars($oldCountry) ?>" placeholder="e.g., Nigeria">
                <?php if (isset($errors['country'])): ?><div class="error"><?= $errors['country'] ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_default" <?= $oldDefault ? 'checked' : '' ?>>
                    Set as Default Address
                </label>
            </div>

            <button type="submit" class="btn-submit">Save Address</button>
        </form>

        <a href="profile.php" class="btn-back" style="display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #ff6b35;">
            <i class="fa fa-arrow-left"></i> Back to Profile
        </a>
    </main>

 <?php
require_once 'layout/footer.php';?>
