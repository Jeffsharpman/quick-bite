<?php
$title = 'QuickBite - Restaurant Add Branch';
// Assume 'header.php' connects to the database and initializes $pdo
require_once 'layout/header.php'; 


$errors = [];
$formData = [
    'name' => '',
    'address' => '',
    'phone_number' => '',
    'business_hours' => '',
    'delivery_fee' => '0.00',
    'minimum_order' => '0.00',
    'latitude' => '',
    'longitude' => '',
];
$success = false;

// --- Handle Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and Collect Input
    $formData['name'] = trim($_POST['branch-name'] ?? '');
    $formData['address'] = trim($_POST['branch-address'] ?? '');
    $formData['phone_number'] = trim($_POST['branch-phone'] ?? '');
    $formData['business_hours'] = trim($_POST['branch-hours'] ?? '');
    // Clean numeric inputs, default to 0.00 if empty or invalid
    $formData['delivery_fee'] = filter_var($_POST['branch-delivery-fee'] ?? 0, FILTER_VALIDATE_FLOAT, ['options' => ['default' => 0.00]]);
    $formData['minimum_order'] = filter_var($_POST['branch-min-order'] ?? 0, FILTER_VALIDATE_FLOAT, ['options' => ['default' => 0.00]]);
    $formData['latitude'] = filter_var($_POST['branch-latitude'] ?? NULL, FILTER_VALIDATE_FLOAT);
    $formData['longitude'] = filter_var($_POST['branch-longitude'] ?? NULL, FILTER_VALIDATE_FLOAT);

    // 2. Validation
    if (empty($formData['name'])) {
        $errors['name'] = 'Branch Name is required.';
    } elseif (strlen($formData['name']) > 255) {
        $errors['name'] = 'Branch Name cannot exceed 255 characters.';
    }

    if (empty($formData['address'])) {
        $errors['address'] = 'Physical Address is required.';
    } elseif (strlen($formData['address']) > 255) {
        $errors['address'] = 'Address cannot exceed 255 characters.';
    }
    
    // Simple phone number validation
    if (!empty($formData['phone_number']) && !preg_match('/^[0-9\s\-\+\(\)]{5,50}$/', $formData['phone_number'])) {
        $errors['phone_number'] = 'Invalid phone number format.';
    }
    
    // Latitude/Longitude validation (optional fields must be valid if provided)
    if ($formData['latitude'] !== false && ($formData['latitude'] < -90 || $formData['latitude'] > 90)) {
        $errors['latitude'] = 'Latitude must be between -90 and 90.';
    }
    if ($formData['longitude'] !== false && ($formData['longitude'] < -180 || $formData['longitude'] > 180)) {
        $errors['longitude'] = 'Longitude must be between -180 and 180.';
    }
    // Handle false return from filter_var for NULL/empty inputs by explicitly setting to NULL if failed
    if ($formData['latitude'] === false) $formData['latitude'] = NULL;
    if ($formData['longitude'] === false) $formData['longitude'] = NULL;


    // 3. Database Insertion
    if (empty($errors)) {
        try {
            $query = "INSERT INTO branches (
                        restaurant_id, name, address, phone_number, business_hours, 
                        delivery_fee, minimum_order, latitude, longitude
                      )
                      VALUES (
                        :restaurant_id, :name, :address, :phone_number, :business_hours, 
                        :delivery_fee, :minimum_order, :latitude, :longitude
                      );";
            
            $stmt = $pdo->prepare($query);

            $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $stmt->bindParam(':name', $formData['name'], PDO::PARAM_STR);
            $stmt->bindParam(':address', $formData['address'], PDO::PARAM_STR);
            $stmt->bindParam(':phone_number', $formData['phone_number'], PDO::PARAM_STR);
            $stmt->bindParam(':business_hours', $formData['business_hours'], PDO::PARAM_STR);
            
            // Decimal fields
            $stmt->bindParam(':delivery_fee', $formData['delivery_fee'], PDO::PARAM_STR);
            $stmt->bindParam(':minimum_order', $formData['minimum_order'], PDO::PARAM_STR);
            
            // Nullable DECIMAL fields
            $stmt->bindParam(':latitude', $formData['latitude']); // PDO handles NULL for non-string types automatically
            $stmt->bindParam(':longitude', $formData['longitude']);
            
            $stmt->execute();

            $success = true; 

            // Redirect after successful POST
            header('Location: restaurant-branches.php?success=branch_added');
            exit;

        } catch (PDOException $e) {
            $errors['db'] = 'Database error: Could not add branch. Please check the restaurant ID is valid.' . $e->getMessage();
        }
    }
}
// --- End Form Submission ---
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <div class="add-dish-container">
            <div class="page-header">
                <h1>Add New Restaurant Branch</h1>
                <p>Register a new physical location for your restaurant business.</p>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Branch **<?php echo htmlspecialchars($formData['name']); ?>** added successfully!
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger error-message">
                <i class="fas fa-exclamation-triangle"></i> Please correct the following errors:
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            <form id="add-branch-form" method="POST">
                
                <h2>Branch Details</h2>
                
                <div class="form-group">
                    <label for="branch-name">Branch Name *</label>
                    <input name="branch-name" type="text" id="branch-name" 
                           placeholder="e.g., Downtown Branch" 
                           value="<?php echo htmlspecialchars($formData['name']); ?>" 
                           required 
                           class="<?php echo isset($errors['name']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-store-alt"></i>
                    <?php if (isset($errors['name'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="branch-address">Physical Address *</label>
                    <input name="branch-address" type="text" id="branch-address" 
                           placeholder="e.g., 123 Main St, City, State, Zip" 
                           value="<?php echo htmlspecialchars($formData['address']); ?>" 
                           required 
                           class="<?php echo isset($errors['address']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php if (isset($errors['address'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['address']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="branch-phone">Phone Number</label>
                    <input name="branch-phone" type="tel" id="branch-phone" 
                           placeholder="e.g., +1 (555) 123-4567" 
                           value="<?php echo htmlspecialchars($formData['phone_number']); ?>" 
                           class="<?php echo isset($errors['phone_number']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-phone"></i>
                    <?php if (isset($errors['phone_number'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['phone_number']); ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="branch-hours">Business Hours</label>
                    <textarea name="branch-hours" id="branch-hours" rows="3" 
                              placeholder="e.g., Mon-Fri: 10:00 - 22:00, Sat-Sun: 11:00 - 23:00"
                    ><?php echo htmlspecialchars($formData['business_hours']); ?></textarea>
                    <i class="fas fa-clock"></i>
                </div>
                
                <hr>

                <h2>Delivery & Order Details</h2>
                
                <div class="form-group half-width">
                    <label for="branch-delivery-fee">Delivery Fee (<?php echo 'USD'; ?>)</label>
                    <input name="branch-delivery-fee" type="number" step="0.01" min="0" id="branch-delivery-fee" 
                           value="<?php echo htmlspecialchars($formData['delivery_fee']); ?>">
                    <i class="fas fa-truck"></i>
                </div>

                <div class="form-group half-width">
                    <label for="branch-min-order">Minimum Order (<?php echo 'USD'; ?>)</label>
                    <input name="branch-min-order" type="number" step="0.01" min="0" id="branch-min-order" 
                           value="<?php echo htmlspecialchars($formData['minimum_order']); ?>">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                
                <hr>
                
                <h2>Geographical Coordinates (Optional)</h2>
                <p class="hint">These coordinates are used for map location services.</p>

                <div class="form-group half-width">
                    <label for="branch-latitude">Latitude (e.g., 34.05223)</label>
                    <input name="branch-latitude" type="number" step="0.0000001" min="-90" max="90" id="branch-latitude" 
                           value="<?php echo htmlspecialchars($formData['latitude'] ?? ''); ?>"
                           class="<?php echo isset($errors['latitude']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-globe-americas"></i>
                    <?php if (isset($errors['latitude'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['latitude']); ?></div><?php endif; ?>
                </div>

                <div class="form-group half-width">
                    <label for="branch-longitude">Longitude (e.g., -118.24368)</label>
                    <input name="branch-longitude" type="number" step="0.0000001" min="-180" max="180" id="branch-longitude" 
                           value="<?php echo htmlspecialchars($formData['longitude'] ?? ''); ?>"
                           class="<?php echo isset($errors['longitude']) ? 'input-error' : ''; ?>">
                    <i class="fas fa-globe-americas"></i>
                    <?php if (isset($errors['longitude'])): ?><div class="error-text"><?php echo htmlspecialchars($errors['longitude']); ?></div><?php endif; ?>
                </div>


                <button type="submit" class="btn-primary" id="submitBtn">
                    <span class="btn-text">Add Branch</span>
                    <i class="fas fa-spinner fa-spin spinner"></i>
                </button>
                <a href="restaurant-branches.php" class="btn-secondary">Cancel</a>
            </form>

            </div>
    </main>
</div>

<?php require_once 'layout/footer.php'; ?>