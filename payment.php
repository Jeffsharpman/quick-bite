<?php
$title = 'QuickBite - Payment Methods';
require_once 'layout/header.php';

$errors = [];
$success = false;

// Assume payment_methods table exists with: id, user_id, type (card/bank_transfer/cash_on_delivery), details (json or fields like card_number_last4, expiry, bank_name), is_default, created_at

// Fetch user's payment methods
$stmt = $pdo->prepare("SELECT * FROM payment_methods WHERE user_id = ? ORDER BY is_default DESC, created_at DESC");
$stmt->execute([$userId]);
$paymentMethods = $stmt->fetchAll();

// Process add new payment form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_payment'])) {
    $type = trim($_POST['type'] ?? '');
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    // Type-specific fields
    if ($type === 'card') {
        $card_number = trim($_POST['card_number'] ?? '');
        $expiry = trim($_POST['expiry'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');
        // Validate and mask (in real app, use Stripe/Paystack API, don't store full card)
        if (empty($card_number) || empty($expiry) || empty($cvv)) {
            $errors['card'] = 'All card fields are required';
        }
        $last_four = substr($card_number, -4);
        $details = json_encode(['last_four' => $last_four, 'expiry' => $expiry]);
    } elseif ($type === 'bank_transfer') {
        $bank_name = trim($_POST['bank_name'] ?? '');
        $account_number = trim($_POST['account_number'] ?? '');
        if (empty($bank_name) || empty($account_number)) {
            $errors['bank'] = 'All bank fields are required';
        }
        $details = json_encode(['bank_name' => $bank_name, 'account_number_last4' => substr($account_number, -4)]);
    } else {
        $errors['type'] = 'Invalid payment type';
    }

    if (empty($errors)) {
        try {
            // If setting as default, unset others
            if ($is_default) {
                $unsetStmt = $pdo->prepare("UPDATE payment_methods SET is_default = 0 WHERE user_id = ?");
                $unsetStmt->execute([$userId]);
            }

            // Insert new method (in real app, tokenize via payment gateway)
            $insertStmt = $pdo->prepare("
                INSERT INTO payment_methods 
                (user_id, type, details, is_default) 
                VALUES (?, ?, ?, ?)
            ");
            $insertStmt->execute([$userId, $type, $details, $is_default]);

            $success = true;
            header('Location: payment-methods.php?msg=Payment method added');
            exit;

        } catch(Exception $e) {
            $errorMessage = $e->getMessage();
            $action = 'payment Error';
            $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
            errorLogActivity($newUserId, $action, $description);
        }
    }
}

// Handle delete (example)
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $deleteStmt = $pdo->prepare("DELETE FROM payment_methods WHERE id = ? AND user_id = ?");
    $deleteStmt->execute([$deleteId, $userId]);
    header('Location: payment-methods.php?msg=Payment method deleted');
    exit;
}

// Handle set default (example)
if (isset($_GET['set_default_id'])) {
    $setId = $_GET['set_default_id'];
    $unsetStmt = $pdo->prepare("UPDATE payment_methods SET is_default = 0 WHERE user_id = ?");
    $unsetStmt->execute([$userId]);
    $setStmt = $pdo->prepare("UPDATE payment_methods SET is_default = 1 WHERE id = ? AND user_id = ?");
    $setStmt->execute([$setId, $userId]);
    header('Location: payment-methods.php?msg=Default updated');
    exit;
}


?>


    <main class="payment-methods-container">
        <h2><i class="fas fa-credit-card"></i> Your Payment Methods</h2>

        <?php if (isset($_GET['msg'])): ?>
            <div class="success-msg"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

       

        <!-- Add New Payment Form -->
        <div class="add-payment-form">
            <h3>Add New Payment Method</h3>
            <form method="POST" action="">
                <input type="hidden" name="add_payment" value="1">
                <div class="form-group">
                    <label for="type">Payment Type *</label>
                    <select id="type" name="type" onchange="togglePaymentFields(this.value)">
                        <option value="">Select Type</option>
                        <option value="card">Credit/Debit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                    <?php if (isset($errors['type'])): ?><div class="error"><?= $errors['type'] ?></div><?php endif; ?>
                </div>

                <!-- Card Fields -->
                <div id="card-fields" class="hidden">
                    <div class="form-group">
                        <label for="card_number">Card Number *</label>
                        <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="form-group">
                        <label for="expiry">Expiry Date (MM/YY) *</label>
                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV *</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123">
                    </div>
                    <?php if (isset($errors['card'])): ?><div class="error"><?= $errors['card'] ?></div><?php endif; ?>
                </div>

                <!-- Bank Fields -->
                <div id="bank-fields" class="hidden">
                    <div class="form-group">
                        <label for="bank_name">Bank Name *</label>
                        <input type="text" id="bank_name" name="bank_name" placeholder="e.g., Access Bank">
                    </div>
                    <div class="form-group">
                        <label for="account_number">Account Number *</label>
                        <input type="text" id="account_number" name="account_number" placeholder="1234567890">
                    </div>
                    <?php if (isset($errors['bank'])): ?><div class="error"><?= $errors['bank'] ?></div><?php endif; ?>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_default">
                        Set as Default
                    </label>
                </div>

                <button type="submit" class="btn-submit">Add Payment Method</button>
            </form>
        </div>
    </main>

    <!-- JavaScript to toggle fields -->
    <script>
        function togglePaymentFields(type) {
            document.getElementById('card-fields').classList.add('hidden');
            document.getElementById('bank-fields').classList.add('hidden');
            if (type === 'card') {
                document.getElementById('card-fields').classList.remove('hidden');
            } else if (type === 'bank_transfer') {
                document.getElementById('bank-fields').classList.remove('hidden');
            }
        }
    </script>

<?php require_once 'layout/footer.php'; ?>