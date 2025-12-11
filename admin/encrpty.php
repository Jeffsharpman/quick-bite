    <?php
    // includes/encrypt.php
    define('ENCRYPTION_KEY', 'your-super-secret-256-bit-key-here-32-chars'); // Change this!
    define('CIPHER', 'AES-256-CBC');

    function encrypt_string($plain_text) {
        $iv = random_bytes(openssl_cipher_iv_length(CIPHER));
        $encrypted = openssl_encrypt($plain_text, CIPHER, ENCRYPTION_KEY, 0, $iv);
        return base64_encode($encrypted . '::' . base64_encode($iv));
    }

    function decrypt_string($encrypted_string) {
        if (empty($encrypted_string)) return '';
        $parts = explode('::', base64_decode($encrypted_string), 2);
        if (count($parts) !== 2) return '';
        [$encrypted_data, $iv] = $parts;
        $iv = base64_decode($iv);
        return openssl_decrypt($encrypted_data, CIPHER, ENCRYPTION_KEY, 0, $iv) ?: '';
    }



    // php -r "echo bin2hex(random_bytes(16)); echo \"\n\";"
    # Example output: 4f8a1b2c3d4e5f60718293a4b5c6d7e8 → 32 chars



    // ALTER TABLE site_settings 
    // ADD COLUMN value_encrypted LONGBLOB NULL AFTER setting_value;


    require_once 'includes/encrypt.php';

    function get_setting($key, $default = null) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT setting_value, value_encrypted, encrypted FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return $default;

        // If it's marked as encrypted and has encrypted value
        if (!empty($row['encrypted']) && !empty($row['value_encrypted'])) {
            return decrypt_string($row['value_encrypted']);
        }

        return $row['setting_value'] ?? $default;
    }

    function save_setting($key, $value, $encrypted = false) {
        global $pdo;

        if ($encrypted) {
            $encrypted_value = encrypt_string($value);
            $stmt = $pdo->prepare("UPDATE site_settings SET value_encrypted = ?, encrypted = 1, updated_at = NOW() WHERE setting_key = ?");
            $stmt->execute([$encrypted_value, $key]);
        } else {
            $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ?, encrypted = 0, value_encrypted = NULL, updated_at = NOW() WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
        }
    }



    $paystack_secret = get_setting('paystack_secret_key'); // ← Returns plain text!


    // <div class="form-group">
    //     <label>Paystack Secret Key</label>
    //     <input type="text" name="paystack_secret_key" 
    //            value="<?= htmlspecialchars($paystack_secret) ?>" 
    //            placeholder="sk_live_xxxxxxxxxxxxxxxxxxxx">
    //     <small>This is decrypted only for admins. Saved encrypted.</small>
    // </div>


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $secret_key = trim($_POST['paystack_secret_key']);

        // Save encrypted
        save_setting('paystack_secret_key', $secret_key, true);

        // Save normal settings
        save_setting('site_name', $_POST['site_name'], false);
    }



    // In your payment processor file
    $secret_key = get_setting('paystack_secret_key'); // ← Automatically decrypted

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $secret_key,
            "Content-Type: application/json"
        ],
    ]);



    // Run once after adding encryption
    $old = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE encrypted = 0 AND setting_key LIKE '%secret%'")->fetchAll();
    foreach ($old as $row) {
        if (!empty($row['setting_value'])) {
            save_setting($row['setting_key'], $row['setting_value'], true);
        }
    }
    ?>