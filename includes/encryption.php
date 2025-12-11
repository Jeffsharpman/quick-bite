<?php
define('ENCRYPTION_KEY', '<?php echo bin2hex(random_bytes(16)); ?>');
define('CIPHER_METHOD', 'AES-256-CBC');

function encrypt_string($plaintext) {
    if (empty($plaintext)) return '';
    
    $iv = random_bytes(openssl_cipher_iv_length(CIPHER_METHOD));
    $encrypted = openssl_encrypt($plaintext, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv);
    $iv_base64 = base64_encode($iv);
    return base64_encode($encrypted . '::' . $iv_base64);
}

function decrypt_string($encrypted) {
    if (empty($encrypted)) return '';
    
    $data = base64_decode($encrypted);
    if ($data === false) return '';
    
    $parts = explode('::', $data, 2);
    if (count($parts) !== 2) return '';
    
    [$encrypted_data, $iv_base64] = $parts;
    $iv = base64_decode($iv_base64);
    
    if ($iv === false) return '';
    
    return openssl_decrypt($encrypted_data, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv) ?: '';
}

// Optional: Auto-generate key if not set (for first-time setup)
if (ENCRYPTION_KEY === 'your-super-secret-32-char-key-here1234') {
    die('<h3>SECURITY ALERT</h3><p>You must change the <code>ENCRYPTION_KEY</code> in <code>includes/encryption.php</code> to a strong random 32-character string!</p>');
}
?>