<?php
// Use a placeholder title here; the actual title is set below.
$title = 'QuickBite - Settings';
// NOTE: Make sure your header.php handles session start and PDO connection setup.
require_once 'layout/header.php';

$ownerId = $_SESSION['userId'];

$errors = [];
$success_msg = '';

// --- Configuration ---
$uploadDir = 'uploads/';
$maxSize = 10 * 1024 * 1024; // 10MB
$allowedExts = ['jpg', 'jpeg', 'png'];
// Define a safe default logo if the restaurant hasn't set one
$defaultLogo = 'default-logo.jpg'; 


// --- Fetch Current Restaurant Data (ALWAYS FILTER BY OWNER ID) ---
$query = "SELECT * FROM restaurants WHERE owner_id = :ownerId LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':ownerId', $ownerId, PDO::PARAM_INT);
$stmt->execute();
$restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

// Determine if we need to INSERT or UPDATE
$recordExists = (bool)$restaurant;

// Variables for pre-populating the form
$oldName = $restaurant['name'] ?? '';
$oldDescription = $restaurant['description'] ?? '';
$oldAddress = $restaurant['address'] ?? '';
$oldPhoneNumber = $restaurant['phone_number'] ?? '';
// Use the fetched logo, or the defined default logo
$oldLogo = $restaurant['logo'] ?? $defaultLogo;
$oldOpeningHour = $restaurant['opening_hours'] ?? '09:00';
$oldClosingHour = $restaurant['closing_hours'] ?? '21:00';
// Strip '₦' if present, and default to 0
$oldDeliveryFee = floatval(str_replace('₦', '', $restaurant['delivery_fee'] ?? 0));
$oldMinimumOrder = floatval(str_replace('₦', '', $restaurant['minimum_order'] ?? 0));
// Keep track of the restaurant's primary ID if it exists (for UPDATE WHERE clause)
$restaurantDbId = $restaurant['id'] ?? null; 

$newLogoPath = $oldLogo; // Start by assuming the old logo is kept


// --- Form Submission Handler ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Sanitize and Validate Text Inputs
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phoneNumber = trim($_POST['phone_number'] ?? '');
    // Ensure hours are valid time strings or NULL
    $openingHour = !empty($_POST['opening_hours']) ? $_POST['opening_hours'] : null;
    $closingHour = !empty($_POST['closing_hours']) ? $_POST['closing_hours'] : null;
    // Clean and validate monetary values
    $deliveryFee = floatval(str_replace('₦', '', $_POST['delivery_fee'] ?? 0));
    $minimumOrder = floatval(str_replace('₦', '', $_POST['minimum_order'] ?? 0));

    // Basic Validation Checks
    if (empty($name)) {
        $errors[] = 'Restaurant Name is required.';
    }
    if (empty($address)) {
        $errors[] = 'Address is required.';
    }
    // Add more validation checks here (e.g., phone number format, price ranges)


    // 2. File Upload Handling
    $imageFile = $_FILES['profilePics'] ?? null;
    $imageError = $imageFile['error'] ?? UPLOAD_ERR_NO_FILE;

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
                
                // OPTIONAL: Delete the *old* logo file from the server if it exists and is not the default
                if ($oldLogo && file_exists($uploadDir . $oldLogo) && $oldLogo !== $defaultLogo) {
                     // IMPORTANT: Ensure $oldLogo doesn't contain directory traversal sequences (e.g., ../)
                     // If you store logo as just the filename, this is safer.
                     // unlink($uploadDir . $oldLogo); 
                }
            } else {
                $errors[] = 'Failed to move the uploaded file.';
            }
        }
    } 
    // If UPLOAD_ERR_NO_FILE, $newLogoPath remains $oldLogo (correct behavior)


    // 3. Database Operation
    if (empty($errors)) {
        try {
            if ($recordExists) {
                // --- UPDATE Query (CRITICAL: Filter by restaurantDbId AND owner_id) ---
                // Filtering by both prevents a user from editing a restaurant they don't own 
                // IF they somehow know another restaurant's ID.
                $query = "
                    UPDATE restaurants 
                    SET 
                        name = :name, description = :description, address = :address, 
                        phone_number = :phone_number, logo = :logo, delivery_fee = :delivery_fee, 
                        opening_hours = :opening_hours, closing_hours = :closing_hours, 
                        minimum_order = :minimum_order, updated_at = NOW()
                    WHERE id = :restaurantDbId AND owner_id = :ownerId"; 

            } else {
                // --- INSERT Query ---
                // The owner_id is supplied as a bound parameter.
                $query = "
                    INSERT INTO restaurants 
                    (name, description, address, phone_number, logo, delivery_fee, opening_hours, closing_hours, minimum_order, owner_id) 
                    VALUES 
                    (:name, :description, :address, :phone_number, :logo, :delivery_fee, :opening_hours, :closing_hours, :minimum_order, :ownerId)";
            }
            
            $stmt = $pdo->prepare($query);
            
            // Bind ALL parameters common to both INSERT and UPDATE
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':phone_number', $phoneNumber);
            $stmt->bindParam(':logo', $newLogoPath); // Use the new or old logo path
            $stmt->bindParam(':delivery_fee', $deliveryFee);
            $stmt->bindParam(':opening_hours', $openingHour);
            $stmt->bindParam(':closing_hours', $closingHour);
            $stmt->bindParam(':minimum_order', $minimumOrder);
            $stmt->bindParam(':ownerId', $ownerId, PDO::PARAM_INT); // This is the user's ID

            if ($recordExists) {
                 // Bind the restaurant's primary ID only for UPDATE
                 $stmt->bindParam(':restaurantDbId', $restaurantDbId, PDO::PARAM_INT);
            }

            $stmt->execute();
            $success_msg = 'Settings saved successfully!';
            
            // --- Post-Save Logic: Refresh data or Redirect ---
            
            // To prevent double-submission and ensure form data is fresh, REDIRECT.
            // Pass the success message via a session variable or query string.
            $_SESSION['success_msg'] = $success_msg;
            header('Location: restaurant-settings.php'); 
            exit; 


        } catch (PDOException $e) {
            $errors[] = 'Database error: Could not save settings. ' . $e->getMessage();
            // In a real application, you might log the full error
        }
    }
    
    // If there were errors, or if we didn't redirect, update the form variables
    // so the user sees their submitted (and corrected) values.
    $oldName = $name;
    $oldDescription = $description;
    $oldAddress = $address;
    $oldPhoneNumber = $phoneNumber;
    $oldOpeningHour = $openingHour;
    $oldClosingHour = $closingHour;
    $oldDeliveryFee = $deliveryFee;
    $oldMinimumOrder = $minimumOrder;
    $oldLogo = $newLogoPath; // Crucial: use the path of the new (or kept) logo for display
    
} // End of POST block

// If coming from a successful redirect, retrieve the message from the session
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']); // Clear it immediately
}

?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <section class="container">
            <div class="page-header">
                <h1>Restaurant Settings</h1>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-msg">
                    <?php foreach ($errors as $err): ?>
                        <p>⚠️ <?= htmlspecialchars($err) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php elseif ($success_msg): ?>
                <div class="success-msg">
                    <p>✅ <?= htmlspecialchars($success_msg) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="settings-grid">
                    <div class="profile-avatar">
                        <img id="logoPreview" src="<?= htmlspecialchars($uploadDir . $oldLogo) ?>" alt="Restaurant Logo">
                        <label for="logoUpload" class="avatar-upload">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input name="profilePics" type="file" id="logoUpload" accept="image/*" hidden>
                    </div>
                </div>
                
                <div class="settings-grid">
                    <div class="settings-card">
                        <h3><i class="fas fa-store"></i> Restaurant Info</h3>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input name="name" id="name" type="text" placeholder="Restaurant Name" value="<?= htmlspecialchars($oldName) ?>">
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" placeholder="Description"><?= htmlspecialchars($oldDescription) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea name="address" id="address" placeholder="Address"><?= htmlspecialchars($oldAddress) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="phone_number">Phone Number</label>
                            <input name="phone_number" id="phone_number" type="text" placeholder="Phone" value="<?= htmlspecialchars($oldPhoneNumber) ?>">
                        </div>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-clock"></i> Business Hours</h3>
                        <div class="form-group">
                             <div class="toggle-group">
                                <span>Monday - Sunday</span>
                                <div class="availability-toggle active"></div>
                            </div>
                        </div>
                        <div class="form-group time-group">
                            <label for="opening_hours">Opening Time</label>
                            <input name="opening_hours" id="opening_hours" type="time" value="<?= htmlspecialchars($oldOpeningHour) ?>">
                            <label for="closing_hours">Closing Time</label>
                            <input name="closing_hours" id="closing_hours" type="time" value="<?= htmlspecialchars($oldClosingHour) ?>">
                        </div>
                    </div>

                    <div class="settings-card">
                        <h3><i class="fas fa-truck"></i> Delivery Settings</h3>
                        <div class="form-group">
                            <label for="minimum_order">Minimum Order (₦)</label>
                            <input name="minimum_order" id="minimum_order" type="number" step="any" placeholder="e.g., 1000.00" value="<?= htmlspecialchars($oldMinimumOrder) ?>">
                        </div>
                        <div class="form-group">
                            <label for="delivery_fee">Delivery Fee (₦)</label>
                            <input name="delivery_fee" id="delivery_fee" type="number" step="any" placeholder="e.g., 500.00" value="<?= htmlspecialchars($oldDeliveryFee) ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="add-dish-btn" style="width: fit-content; margin-top: 2rem;">
                    <i class="fas fa-save"></i> Add new Restaurant
                </button>
            </form>
        </section>
    </main>
</div>

<script>
    document.getElementById('logoUpload').onchange = function (event) {
        const [file] = event.target.files;
        if (file) {
            // Note: The displayed image uses URL.createObjectURL, but the final
            // saved path is used for the <img src> on page load/refresh.
            document.getElementById('logoPreview').src = URL.createObjectURL(file);
        }
    }
</script>

<?php require_once 'layout/footer.php'; ?>