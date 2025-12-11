<?php
require_once '../includes/config_session.php';
require_once '../includes/functions.php'; 
require_once '../includes/db.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: content-management.php");
    exit;
}

$uploadDir = '../uploads/banners/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$link        = trim($_POST['link'] ?? '');
$position    = $_POST['position'] ?? 'homepage';
$active      = isset($_POST['active']) ? 1 : 0;
$imagePath   = null;

if (empty($title)) {
    $_SESSION['error'] = "Title is required.";
    header("Location: add-banner.php" . (isset($_POST['id']) ? "?id=" . $_POST['id'] : ""));
    exit;
}

// Handle image upload (only if new file uploaded)
if (!empty($_FILES['image']['name'])) {
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $file = $_FILES['image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] === 0 && in_array($ext, $allowed) && $file['size'] <= 2 * 1024 * 1024) {
        $newName = 'banner-' . uniqid() . '.' . $ext;
        $dest = $uploadDir . $newName;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $imagePath = $newName;
        } else {
            $_SESSION['error'] = "Failed to upload image.";
            header("Location: add-banner.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Invalid image. Use JPG/PNG/WebP, max 2MB.";
        header("Location: add-banner.php");
        exit;
    }
}

try {
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        // === EDIT MODE ===
        $id = $_POST['id'];
        $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetch();

        $sql = "UPDATE banners SET 
                title = ?, description = ?, link = ?, position = ?, active = ?, image = ?
                WHERE id = ?";

        $params = [$title, $description, $link, $position, $active, $imagePath, $id];

        $pdo->prepare($sql)->execute($params);

        // Delete old image if new one uploaded
        if ($imagePath && $old && file_exists("..{$old['image']}")) {
            @unlink("..{$old['image']}");
        }

        $_SESSION['success'] = "Banner updated successfully!";
    } else {
        // === ADD NEW BANNER ===
        if (!$imagePath) {
            $_SESSION['error'] = "Image is required for new banner.";
            header("Location: add-banner.php");
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO banners (restaurant_id, user_id, title, description, image, link, position, active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            1,                    // change if you have multi-restaurant logic
            $_SESSION['user_id'] ?? 1,
            $title,
            $description,
            $imagePath,
            $link,
            $position,
            $active
        ]);

        $_SESSION['success'] = "Banner created successfully!";
    }

    header("Location: content-management.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = "Database error: " . $e->getMessage();
    header("Location: add-banner.php");
    exit;
}