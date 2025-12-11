<?php
$title = 'QuickBite - Restaurant Settings';
require_once 'layout/header.php';

$ownerId = $_SESSION['userId'] ?? 0;
if (!$ownerId) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success_msg = '';

// Config
$uploadDir = '../uploads/restaurant/';
$maxSize = 10 * 1024 * 1024; // 10MB
$allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
$defaultLogo = 'default-logo.jpg';
$defaultCover = 'default-restaurant.jpg';

// Ensure upload directory exists
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// Fetch current restaurant
$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE owner_id = ? LIMIT 1");
$stmt->execute([$ownerId]);
$restaurant = $stmt->fetch(PDO::FETCH_ASSOC);
$exists = (bool)$restaurant;

// Default values
$old = [
    'name' => $restaurant['name'] ?? '',
    'description' => $restaurant['description'] ?? '',
    'address' => $restaurant['address'] ?? '',
    'phone_number' => $restaurant['phone_number'] ?? '',
    'logo' => $restaurant['logo'] ?? $defaultLogo,
    'cover_image' => $restaurant['cover_image'] ?? $defaultCover,
    'opening_hours' => $restaurant['opening_hours'] ?? '09:00',
    'closing_hours' => $restaurant['closing_hours'] ?? '21:00',
    'delivery_fee' => $restaurant['delivery_fee'] ?? 0.00,
    'minimum_order' => $restaurant['minimum_order'] ?? 0.00,
];
$restaurantId = $restaurant['id'] ?? null;

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone_number'] ?? '');
    $opening = $_POST['opening_hours'] ?? null;
    $closing = $_POST['closing_hours'] ?? null;
    $delivery_fee = (float)($_POST['delivery_fee'] ?? 0);
    $minimum_order = (float)($_POST['minimum_order'] ?? 0);

    // Validation
    if (empty($name)) $errors[] = "Restaurant name is required.";
    if (empty($address)) $errors[] = "Address is required.";

    $finalLogo = $old['logo'];
    $finalCover = $old['cover_image'];

    // === LOGO: URL or Upload ===
    if (!empty($_POST['logo_url']) && is_url($_POST['logo_url'])) {
        $finalLogo = $_POST['logo_url'];
    } elseif (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $f = $_FILES['logo_file'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['size'] > $maxSize) $errors[] = "Logo too large.";
        elseif (!in_array($ext, $allowedExts)) $errors[] = "Invalid logo format.";
        else {
            $newName = 'logo_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($f['tmp_name'], $uploadDir . $newName)) {
                if ($old['logo'] !== $defaultLogo && !is_url($old['logo']) && file_exists($uploadDir . $old['logo'])) {
                    @unlink($uploadDir . $old['logo']);
                }
                $finalLogo = $newName;
            } else $errors[] = "Failed to upload logo.";
        }
    }

    // === COVER IMAGE: URL or Upload ===
    if (!empty($_POST['cover_url']) && is_url($_POST['cover_url'])) {
        $finalCover = $_POST['cover_url'];
    } elseif (!empty($_FILES['cover_file']['name']) && $_FILES['cover_file']['error'] === UPLOAD_ERR_OK) {
        $f = $_FILES['cover_file'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['size'] > $maxSize) $errors[] = "Cover image too large.";
        elseif (!in_array($ext, $allowedExts)) $errors[] = "Invalid cover image format.";
        else {
            $newName = 'cover_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($f['tmp_name'], $uploadDir . $newName)) {
                if ($old['cover_image'] !== $defaultCover && !is_url($old['cover_image']) && file_exists($uploadDir . $old['cover_image'])) {
                    @unlink($uploadDir . $old['cover_image']);
                }
                $finalCover = $newName;
            } else $errors[] = "Failed to upload cover.";
        }
    }

    // Save to DB
    if (empty($errors)) {
        try {
            if ($exists) {
                $sql = "UPDATE restaurants SET 
                    name=?, description=?, address=?, phone_number=?, logo=?, cover_image=?,
                    opening_hours=?, closing_hours=?, delivery_fee=?, minimum_order=?, updated_at=NOW()
                    WHERE id=? AND owner_id=?";
                $params = [$name, $description, $address, $phone, $finalLogo, $finalCover,
                           $opening, $closing, $delivery_fee, $minimum_order, $restaurantId, $ownerId];
            } else {
                $sql = "INSERT INTO restaurants 
                    (owner_id, name, description, address, phone_number, logo, cover_image,
                     opening_hours, closing_hours, delivery_fee, minimum_order)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?)";
                $params = [$ownerId, $name, $description, $address, $phone, $finalLogo, $finalCover,
                           $opening, $closing, $delivery_fee, $minimum_order];
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $_SESSION['success_msg'] = "Settings saved successfully!";
            header("Location: restaurant-settings.php");
            exit;
        } catch (Exception $e) {
            $errors[] = "Database error. Please try again.";
        }
    }

    // On error: repopulate form
    $old['name'] = $name;
    $old['description'] = $description;
    $old['address'] = $address;
    $old['phone_number'] = $phone;
    $old['opening_hours'] = $opening;
    $old['closing_hours'] = $closing;
    $old['delivery_fee'] = $delivery_fee;
    $old['minimum_order'] = $minimum_order;
    $old['logo'] = $finalLogo;
    $old['cover_image'] = $finalCover;
}

// Success message from session
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page">
        <section class="container">
            <div class="page-header">
                <h1>Restaurant Settings</h1>
            </div>

            <?php if ($errors): ?>
                <div class="alert error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
            <?php elseif ($success_msg): ?>
                <div class="alert success"><?= htmlspecialchars($success_msg) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="settings-form">
                <!-- Logo & Cover -->
                <div class="image-section">
                    <div class="image-card">
                        <h3>Restaurant Logo</h3>
                        <img id="logoPreview" src="<?= is_url($old['logo']) ? $old['logo'] : $uploadDir . $old['logo'] ?>" alt="Logo">
                        <input type="file" name="logo_file" accept="image/*" onchange="previewImage(this, 'logoPreview')">
                        <p>Or enter image URL:</p>
                        <input type="url" name="logo_url" placeholder="https://example.com/logo.jpg">
                    </div>

                    <div class="image-card">
                        <h3>Cover / Banner Image</h3>
                        <img id="coverPreview" src="<?= is_url($old['cover_image']) ? $old['cover_image'] : ($old['cover_image'] !== $defaultCover ? $uploadDir . $old['cover_image'] : 'https://via.placeholder.com/1200x400?text=Restaurant+Cover') ?>" alt="Cover">
                        <input type="file" name="cover_file" accept="image/*" onchange="previewImage(this, 'coverPreview')">
                        <p>Or enter image URL:</p>
                        <input type="url" name="cover_url" placeholder="https://example.com/banner.jpg">
                    </div>
                </div>

                <div class="settings-grid">
                    <!-- Restaurant Info -->
                    <div class="settings-card">
                        <h3>Basic Information</h3>
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description"><?= htmlspecialchars($old['description']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Address *</label>
                            <textarea name="address" required><?= htmlspecialchars($old['address']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone_number" value="<?= htmlspecialchars($old['phone_number']) ?>">
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="settings-card">
                        <h3>Business Hours</h3>
                        <div class="time-group">
                            <div class="form-group">
                                <label>Opening Time</label>
                                <input type="time" name="opening_hours" value="<?= $old['opening_hours'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Closing Time</label>
                                <input type="time" name="closing_hours" value="<?= $old['closing_hours'] ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Delivery -->
                    <div class="settings-card">
                        <h3>Delivery Settings</h3>
                        <div class="form-group">
                            <label>Minimum Order (₦)</label>
                            <input type="number" step="0.01" name="minimum_order" value="<?= $old['minimum_order'] ?>">
                        </div>
                        <div class="form-group">
                            <label>Delivery Fee (₦)</label>
                            <input type="number" step="0.01" name="delivery_fee" value="<?= $old['delivery_fee'] ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    Save Changes
                </button>
            </form>
        </section>
    </main>
</div>

<script src="assets/js/image-preview.js"></script>
<?php require_once 'layout/footer.php'; ?>