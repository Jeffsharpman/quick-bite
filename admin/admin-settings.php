<?php
$title = 'QuickBite - Admin Settings';
require_once 'layout/header.php';
require_once '../includes/encryption.php';

$errors = [];
$success = '';

// Upload directory
$uploadDir = '../uploads/site/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
$maxSize = 10 * 1024 * 1024; // 10MB

// Helper: Check if string is valid URL
// function is_url($string) {
//     return filter_var($string, FILTER_VALIDATE_URL) !== false;
// }

// === Load All Settings ===
$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value, setting_type, encrypted FROM site_settings");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $value = $row['encrypted'] ? decrypt_string($row['setting_value']) : $row['setting_value'];
    $settings[$row['setting_key']] = [
        'value' => $value ?? '',
        'type' => $row['setting_type'],
        'encrypted' => (bool)$row['encrypted']
    ];
}

// Default fallback values
$defaults = [
    'restaurant_name' => 'QuickBite Restaurant',
    'currency_code' => 'NGN',
    'currency_symbol' => '₦',
    'site_logo' => 'default-logo.png',
    'support_email' => 'support@quickbite.com',
    'support_phone' => '+234 800 000 0000',
    'address' => 'Lagos, Nigeria',
    'restaurant_commission_rate' => '15',
    'vat_percentage' => '7.5',
    'paystack_mode' => 'test',
    'enable_delivery' => '1',
    'enable_pickup' => '1',
    'maintenance_mode' => '0'
];

foreach ($defaults   as $key => $val) {
    if (!isset($settings[$key])) {
        $settings[$key] = ['value' => $val, 'type' => is_numeric($val) ? 'number' : 'string', 'encrypted' => false];
    }
}

// === Handle Form Submission ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputs = [
        // General
        'restaurant_name' => trim($_POST['restaurant_name'] ?? ''),
        'currency_code' => strtoupper(trim($_POST['currency_code'] ?? 'NGN')),
        'currency_symbol' => trim($_POST['currency_symbol'] ?? '₦'),

        // Contact
        'support_email' => trim($_POST['support_email'] ?? ''),
        'support_phone' => trim($_POST['support_phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),

        // Fees & Commission
        'restaurant_commission_rate' => floatval($_POST['restaurant_commission_rate'] ?? 0),
        'vat_percentage' => floatval($_POST['vat_percentage'] ?? 0),
        'delivery_fee_fixed' => floatval($_POST['delivery_fee_fixed'] ?? 0),
        'minimum_order_amount' => floatval($_POST['minimum_order_amount'] ?? 0),

        // Paystack
        'paystack_mode' => $_POST['paystack_mode'] ?? 'test',
        'paystack_public_key' => trim($_POST['paystack_public_key'] ?? ''),
        'paystack_secret_key' => trim($_POST['paystack_secret_key'] ?? ''),
        'paystack_test_public_key' => trim($_POST['paystack_test_public_key'] ?? ''),
        'paystack_test_secret_key' => trim($_POST['paystack_test_secret_key'] ?? ''),

        // Toggles
        'enable_delivery' => isset($_POST['enable_delivery']) ? '1' : '0',
        'enable_pickup' => isset($_POST['enable_pickup']) ? '1' : '0',
        'enable_wallet' => isset($_POST['enable_wallet']) ? '1' : '0',
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0',
    ];

    // === Handle Logo Upload or URL ===
    $currentLogo = $settings['site_logo']['value'] ?? 'default-logo.png';
    $newLogo = $currentLogo;

    if (!empty($_POST['site_logo_url']) && is_url($_POST['site_logo_url'])) {
        $newLogo = $_POST['site_logo_url'];
    } elseif (!empty($_FILES['site_logo_file']['name']) && $_FILES['site_logo_file']['error'] === 0) {
        $file = $_FILES['site_logo_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($ext, ['jpg','jpeg','png','webp','svg']) && $file['size'] <= $maxSize) {
            $newFileName = 'logo-' . time() . '.' . $ext;
            $dest = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                // Delete old local file
                if (!is_url($currentLogo) && file_exists($uploadDir . $currentLogo) && $currentLogo !== 'default-logo.png') {
                    @unlink($uploadDir . $currentLogo);
                }
                $newLogo = $newFileName;
            } else {
                $errors[] = "Failed to upload logo.";
            }
        } else {
            $errors[] = "Invalid logo format or size > 10MB.";
        }
    }

    // === Save to DB ===
    if (empty($errors)) {
        foreach ($inputs as $key => $value) {
            $isEncrypted = in_array($key, ['paystack_secret_key', 'paystack_test_secret_key']) && !empty($value);
            $finalValue = $isEncrypted ? encrypt_string($value) : $value;
            $type = match(true) {
                is_bool($value) || in_array($value, ['0','1']) => 'boolean',
                is_numeric($value) => 'number',
                default => 'string'
            };

            $pdo->prepare("
                INSERT INTO site_settings (setting_key, setting_value, setting_type, encrypted)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    setting_value = ?, setting_type = ?, encrypted = ?, updated_at = NOW()
            ")->execute([
                $key, $finalValue, $type, $isEncrypted ? 1 : 0,
                $finalValue, $type, $isEncrypted ? 1 : 0
            ]);
        }

        // Save logo
        $pdo->prepare("
            INSERT INTO site_settings (setting_key, setting_value, setting_type)
            VALUES ('site_logo', ?, 'string')
            ON DUPLICATE KEY UPDATE setting_value = ?
        ")->execute([$newLogo, $newLogo]);

        $_SESSION['admin_success'] = "Settings saved successfully!";
        header("Location: admin-settings.php");
        exit;
    }
}

if (isset($_SESSION['admin_success'])) {
    $success = $_SESSION['admin_success'];
    unset($_SESSION['admin_success']);
}
?>

<link rel="stylesheet" href="../assets/css/admin-settings.css">

<div class="dashboard-wrapper">
    <main class="dashboard-page">
        <section class="container">
            <div class="page-header">
                <h1>Platform Settings</h1>
                <p>Configure restaurant, fees, payment, and features</p>
            </div>

            <?php if ($success): ?>
                <div class="alert success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert error">
                    <?php foreach ($errors as $e): ?>
                        <p><?= htmlspecialchars($e) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="settings-form">

                <!-- 1. General & Branding -->
                <div class="settings-card">
                    <h2>General & Branding</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Restaurant Name</label>
                            <input type="text" name="restaurant_name" value="<?= htmlspecialchars($settings['restaurant_name']['value']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Currency</label>
                            <input type="text" name="currency_code" value="<?= htmlspecialchars($settings['currency_code']['value']) ?>" placeholder="NGN" maxlength="3">
                            <input type="text" name="currency_symbol" value="<?= htmlspecialchars($settings['currency_symbol']['value']) ?>" placeholder="₦" style="width:80px;margin-top:8px;">
                        </div>
                        <div class="form-group">
                            <label>Site Logo</label>
                            <div class="image-upload">
                                <img id="logoPreview" src="<?= is_url($settings['site_logo']['value']) ? $settings['site_logo']['value'] : $uploadDir . $settings['site_logo']['value'] ?>" alt="Logo">
                                <input type="file" name="site_logo_file" accept="image/*" onchange="previewImage(this,'logoPreview')">
                                <small>Or paste image URL:</small>
                                <input type="url" name="site_logo_url" placeholder="https://...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Contact Info -->
                <div class="settings-card">
                    <h2>Contact Information</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Support Email</label>
                            <input type="email" name="support_email" value="<?= htmlspecialchars($settings['support_email']['value']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Support Phone</label>
                            <input type="text" name="support_phone" value="<?= htmlspecialchars($settings['support_phone']['value']) ?>">
                        </div>
                        <div class="form-group full">
                            <label>Address</label>
                            <textarea name="address"><?= htmlspecialchars($settings['address']['value']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- 3. Fees & Charges -->
                <div class="settings-card">
                    <h2>Fees & Charges</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Commission Rate (%)</label>
                            <input type="number" step="0.01" name="restaurant_commission_rate" value="<?= $settings['restaurant_commission_rate']['value'] ?>">
                        </div>
                        <div class="form-group">
                            <label>VAT / Tax (%)</label>
                            <input type="number" step="0.01" name="vat_percentage" value="<?= $settings['vat_percentage']['value'] ?>">
                        </div>
                        <div class="form-group">
                            <label>Fixed Delivery Fee (₦)</label>
                            <input type="number" name="delivery_fee_fixed" value="<?= $settings['delivery_fee_fixed']['value'] ?? '0' ?>">
                        </div>
                        <div class="form-group">
                            <label>Min. Order Amount (₦)</label>
                            <input type="number" name="minimum_order_amount" value="<?= $settings['minimum_order_amount']['value'] ?? '0' ?>">
                        </div>
                    </div>
                </div>

                <!-- 4. Paystack Configuration -->
                <div class="settings-card">
                    <h2>Paystack Payment Gateway</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Mode</label>
                            <select name="paystack_mode">
                                <option value="test" <?= $settings['paystack_mode']['value'] === 'test' ? 'selected' : '' ?>>Test Mode</option>
                                <option value="live" <?= $settings['paystack_mode']['value'] === 'live' ? 'selected' : '' ?>>Live Mode</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Test Public Key</label>
                            <input type="text" name="paystack_test_public_key" value="<?= htmlspecialchars($settings['paystack_test_public_key']['value'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Test Secret Key</label>
                            <input type="password" name="paystack_test_secret_key" placeholder="Leave blank to keep current">
                            <small>Encrypted</small>
                        </div>
                        <div class="form-group">
                            <label>Live Public Key</label>
                            <input type="text" name="paystack_public_key" value="<?= htmlspecialchars($settings['paystack_public_key']['value'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Live Secret Key</label>
                            <input type="password" name="paystack_secret_key" placeholder="Leave blank to keep current">
                            <small>Encrypted & secure</small>
                        </div>
                    </div>
                </div>

                <!-- 5. Features -->
                <div class="settings-card">
                    <h2>Features & Toggles</h2>
                    <div class="toggle-grid">
                        <label><input type="checkbox" name="enable_delivery" <?= $settings['enable_delivery']['value'] == '1' ? 'checked' : '' ?>> Enable Delivery</label>
                        <label><input type="checkbox" name="enable_pickup" <?= $settings['enable_pickup']['value'] == '1' ? 'checked' : '' ?>> Enable Pickup</label>
                        <label><input type="checkbox" name="enable_wallet" <?= ($settings['enable_wallet']['value'] ?? '0') == '1' ? 'checked' : '' ?>> Enable Wallet System</label>
                        <label><input type="checkbox" name="maintenance_mode" <?= $settings['maintenance_mode']['value'] == '1' ? 'checked' : '' ?>> Maintenance Mode</label>
                    </div>
                </div>

                <button type="submit" class="btn-primary large">Save All Settings</button>
            </form>
        </section>
    </main>
</div>

<script src="../assets/js/image-preview.js"></script>
<?php require_once 'layout/footer.php'; ?>