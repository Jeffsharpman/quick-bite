<?php
$title = 'QuickBite - Add New Branch';
require_once 'layout/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Sanitize inputs
        $branch_name      = trim($_POST['branch_name'] ?? '');
        $address_line1    = trim($_POST['address_line1'] ?? '');
        $address_line2    = trim($_POST['address_line2'] ?? '');
        $city             = trim($_POST['city'] ?? '');
        $state            = trim($_POST['state'] ?? '');
        $zip_code         = trim($_POST['zip_code'] ?? '');
        $country          = $_POST['country'] ?? 'NIGERIA';
        $phone_number     = trim($_POST['phone_number'] ?? '');
        $email            = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $manager_name     = trim($_POST['manager_name'] ?? '');
        $opening_hours    = trim($_POST['opening_hours'] ?? '');
        $seating_capacity = !empty($_POST['seating_capacity']) ? (int)$_POST['seating_capacity'] : null;
        $has_drive_thru   = isset($_POST['has_drive_thru']) ? 1 : 0;
        $established_date = $_POST['established_date'] ?? date('Y-m-d');
        $cover_image      = 'default-branch.jpg'; // default

        // Required fields check
        $required = ['branch_name', 'address_line1', 'city', 'state', 'zip_code', 'phone_number'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Please fill in all required fields.");
            }
        }

        // Handle Cover Image Upload
        if (!empty($_FILES['cover_image']['name'])) {
            $uploadDir = '../uploads/branches/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $fileName = time() . '_' . basename($_FILES['cover_image']['name']);
            $filePath = $uploadDir . $fileName;
            $fileType = pathinfo($filePath, PATHINFO_EXTENSION);

            // Validate file
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array(strtolower($fileType), $allowed)) {
                throw new Exception("Only JPG, PNG, WebP, and GIF images are allowed.");
            }
            if ($_FILES['cover_image']['size'] > 5 * 1024 * 1024) { // 5MB
                throw new Exception("Image must be under 5MB.");
            }

            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $filePath)) {
                $cover_image = $fileName;
            } else {
                throw new Exception("Failed to upload image.");
            }
        }

        // Insert into database
        $sql = "INSERT INTO branches (
                    branch_name, address_line1, address_line2, city, state, zip_code, country,
                    phone_number, email, manager_name, opening_hours, seating_capacity,
                    has_drive_thru, established_date, cover_image, restaurant_id
                ) VALUES (
                    :branch_name, :address_line1, :address_line2, :city, :state, :zip_code, :country,
                    :phone_number, :email, :manager_name, :opening_hours, :seating_capacity,
                    :has_drive_thru, :established_date, :cover_image, :restaurant_id
                )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':branch_name'       => $branch_name,
            ':address_line1'     => $address_line1,
            ':address_line2'     => $address_line2,
            ':city'              => $city,
            ':state'             => $state,
            ':zip_code'          => $zip_code,
            ':country'           => $country,
            ':phone_number'      => $phone_number,
            ':email'             => $email ?: null,
            ':manager_name'      => $manager_name ?: null,
            ':opening_hours'     => $opening_hours ?: null,
            ':seating_capacity'  => $seating_capacity,
            ':has_drive_thru'    => $has_drive_thru,
            ':established_date'  => $established_date,
            ':cover_image'       => $cover_image,
            ':restaurant_id'     => $restaurantId
        ]);

        $newBranchId = $pdo->lastInsertId();
        logActivity($_SESSION['user_id'] ?? null, "Branch Added", "Added branch: $branch_name (ID: $newBranchId)");

        $message = "Branch '$branch_name' has been successfully added!";
        header("Location: restaurant-branches.php?success=branch_added");
        exit();

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <section class="container">
            <div class="page-header">
                <h1>Add New Branch</h1>
                <p>Create a new branch location for your QuickBite restaurant</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card">
                <form id="addBranchForm" method="POST" action="" enctype="multipart/form-data">
                    <div class="form-grid">

                        <!-- Cover Image Upload -->
                        <div class="form-group full-width">
                            <label>Cover Image <span style="font-size:0.85rem; color: hsl(var(--muted-foreground));">(Optional - Recommended 1200x600)</span></label>
                            <div class="image-upload-wrapper">
                                <input type="file" id="cover_image" name="cover_image" accept="image/*" onchange="previewImage(this)">
                                <label for="cover_image" class="image-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Click to upload branch cover photo</span>
                                    <small>JPG, PNG, GIF up to 5MB</small>
                                </label>
                                <div id="image-preview" class="image-preview">
                                    <img src="uploads/branches/default-branch.jpg" alt="Preview">
                                    <button type="button" onclick="removeImage()" class="remove-img">&times;</button>
                                </div>
                            </div>
                        </div>

                        <!-- Branch Info -->
                        <div class="form-group">
                            <label for="branch_name">Branch Name <span class="required">*</span></label>
                            <input type="text" id="branch_name" name="branch_name" required 
                                   value="<?= htmlspecialchars($_POST['branch_name'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="manager_name">Manager Name</label>
                            <input type="text" id="manager_name" name="manager_name"
                                   value="<?= htmlspecialchars($_POST['manager_name'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="phone_number">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone_number" name="phone_number" required
                                   value="<?= htmlspecialchars($_POST['phone_number'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" />
                        </div>

                        <!-- Address Fields -->
                        <div class="form-group full-width">
                            <label for="address_line1">Address Line 1 <span class="required">*</span></label>
                            <input type="text" id="address_line1" name="address_line1" required
                                   value="<?= htmlspecialchars($_POST['address_line1'] ?? '') ?>" />
                        </div>

                        <div class="form-group full-width">
                            <label for="address_line2">Address Line 2 (Optional)</label>
                            <input type="text" id="address_line2" name="address_line2"
                                   value="<?= htmlspecialchars($_POST['address_line2'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="city">City <span class="required">*</span></label>
                            <input type="text" id="city" name="city" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="state">State/Province <span class="required">*</span></label>
                            <input type="text" id="state" name="state" required value="<?= htmlspecialchars($_POST['state'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="zip_code">ZIP/Postal Code <span class="required">*</span></label>
                            <input type="text" id="zip_code" name="zip_code" required value="<?= htmlspecialchars($_POST['zip_code'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="country">Country</label>
                            <select id="country" name="country">
                                <option value="NIGERIA" <?= ($_POST['country'] ?? 'NIGERIA') === 'NIGERIA' ? 'selected' : '' ?>>Nigeria</option>
                                <option value="US">United States</option>
                                <option value="GB">United Kingdom</option>
                                <option value="CA">Canada</option>
                            </select>
                        </div>

                        <!-- Additional Info -->
                        <div class="form-group">
                            <label for="seating_capacity">Seating Capacity</label>
                            <input type="number" id="seating_capacity" name="seating_capacity" min="1" placeholder="50"
                                   value="<?= htmlspecialchars($_POST['seating_capacity'] ?? '') ?>" />
                        </div>

                        <div class="form-group">
                            <label for="established_date">Established Date</label>
                            <input type="date" id="established_date" name="established_date"
                                   value="<?= htmlspecialchars($_POST['established_date'] ?? date('Y-m-d')) ?>" />
                        </div>

                        <div class="form-group">
                            <label for="opening_hours">Opening Hours</label>
                            <input type="text" id="opening_hours" name="opening_hours" placeholder="e.g., Mon-Sun: 8:00 AM - 11:00 PM"
                                   value="<?= htmlspecialchars($_POST['opening_hours'] ?? '') ?>" />
                        </div>

                        <div class="form-group checkbox-group">
                            <label>
                                <input type="checkbox" name="has_drive_thru" <?= isset($_POST['has_drive_thru']) ? 'checked' : '' ?> />
                                <span>Has Drive-Thru Service</span>
                            </label>
                        </div>

                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Branch
                        </button>
                        <br>
                        <a href="restaurant-branches.php" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Branches
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<!-- Image Preview Script -->
<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.querySelector('img').src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('cover_image').value = '';
    document.getElementById('image-preview').style.display = 'none';
    document.querySelector('.image-preview img').src = 'uploads/branches/default-branch.jpg';
}
</script>

<?php require_once 'layout/footer.php'; ?>