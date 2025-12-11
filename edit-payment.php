<?php
$title = 'QuickBite - Edit Payment Method';
require_once 'layout/header.php';

$getId = $_GET['id'] ?? null; // ID of the payment method to edit
$errors = [];
$success = false;

// 1. Validate ID and Fetch Existing Data
if (!$getId || !is_numeric($getId)) {
    // Redirect if no valid ID is provided
    header('Location: payment-methods.php');
    exit;
}

$query = "SELECT * FROM payment_methods WHERE id = ? AND user_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$getId, $userId]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    // Redirect if ID is invalid or doesn't belong to the user
    header('Location: payment-methods.php');
    exit;
}

// 2. Extract Data for Pre-population
$oldType = $result['type'];
$oldDetails = json_decode($result['details'], true);
$oldIsDefault = $result['is_default'];

// Variables to hold old data in case of validation error
$oldCardNumber = $oldDetails['last_four'] ?? ''; // Only last four
$oldExpiry = $oldDetails['expiry'] ?? '';
$oldBankName = $oldDetails['bank_name'] ?? '';
$oldAccountNumber = $oldDetails['account_number_last4'] ?? ''; // Only last four


// --- 3. PROCESS UPDATE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_payment'])) {
    
    // NOTE: The type should NOT be changed for an existing record in a real app, 
    // but we retrieve it from the form/hidden input for consistency.
    $type = trim($_POST['type'] ?? $oldType); 
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    $newDetails = null; // Will store the new JSON string

    // Type-specific fields validation and preparation
    if ($type === 'card') {
        // NOTE: In an EDIT scenario, you usually only update if the user enters *new* details.
        // If left empty, you keep the old details.
        $card_number = trim($_POST['card_number'] ?? '');
        $expiry = trim($_POST['expiry'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');
        
        // Validation check for new or required fields
        if (!empty($card_number) && !empty($expiry)) {
            // New card details provided - validate and prepare
            if (empty($cvv)) { $errors['card'] = 'CVV is required if changing card number.'; }
            
            $last_four = substr($card_number, -4);
            $newDetails = json_encode(['last_four' => $last_four, 'expiry' => $expiry]);
        } else {
            // No new card details provided, keep old details
            $newDetails = $result['details'];
        }

    } elseif ($type === 'bank_transfer') {
        $bank_name = trim($_POST['bank_name'] ?? '');
        $account_number = trim($_POST['account_number'] ?? '');
        
        if (!empty($bank_name) && !empty($account_number)) {
            // New bank details provided
            $newDetails = json_encode(['bank_name' => $bank_name, 'account_number_last4' => substr($account_number, -4)]);
        } else {
            // No new bank details provided, keep old details
            $newDetails = $result['details'];
        }
    } else {
        $errors['type'] = 'Invalid payment type';
    }


    if (empty($errors) && $newDetails) {
        try {
            // If setting as default, unset others
            if ($is_default) {
                $unsetStmt = $pdo->prepare("UPDATE payment_methods SET is_default = 0 WHERE user_id = ?");
                $unsetStmt->execute([$userId]);
            }

            // UPDATE EXISTING METHOD
            $updateStmt = $pdo->prepare("
                UPDATE payment_methods 
                SET 
                    type = ?, 
                    details = ?, 
                    is_default = ?, 
                    updated_at = NOW()
                WHERE 
                    id = ? AND user_id = ?
            ");
            $updateStmt->execute([$type, $newDetails, $is_default, $getId, $userId]);

            $success = true;
            header('Location: payment-methods.php?msg=Payment method updated successfully');
            exit;

        } catch(Exception $e) {
            $errorMessage = $e->getMessage();
            $action = 'edit payment';
            $description = $errorMessage . ' From IP: ' . $_SERVER['REMOTE_ADDR'];
            errorLogActivity($newUserId, $action, $description);
        }
    }
}



?>


    <main class="payment-methods-container">
        <h2><i class="fas fa-edit"></i> Edit Payment Method (<?= htmlspecialchars(ucfirst($oldType)) ?>)</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="error-msg">
                <p>Failed to update payment method:</p>
                <ul>
                    <?php foreach($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="edit-payment-form">
            <p>Note: To update card/account numbers, you may need to re-enter all fields for that type.</p>

            <form method="POST" action="">
                <input type="hidden" name="edit_payment" value="1">
                <input type="hidden" name="type" value="<?= htmlspecialchars($oldType) ?>">
                
                <div class="form-group">
                    <label>Current Type:</label>
                    <p><strong><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $oldType))) ?></strong></p>
                </div>

                <?php if ($oldType === 'card'): ?>
                    <div id="card-fields">
                        <div class="form-group">
                            <label for="card_number">Card Number</label>
                            <input type="text" id="card_number" name="card_number" 
                                placeholder="Re-enter full number if changing. Current ending: <?= htmlspecialchars($oldCardNumber) ?>">
                        </div>
                        <div class="form-group">
                            <label for="expiry">Expiry Date (MM/YY)</label>
                            <input type="text" id="expiry" name="expiry" 
                                value="<?= htmlspecialchars($oldExpiry) ?>" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123 (Required if changing card number)">
                        </div>
                        <?php if (isset($errors['card'])): ?><div class="error"><?= $errors['card'] ?></div><?php endif; ?>
                    </div>
                
                <?php elseif ($oldType === 'bank_transfer'): ?>
                    <div id="bank-fields">
                        <div class="form-group">
                            <label for="bank_name">Bank Name</label>
                            <input type="text" id="bank_name" name="bank_name" 
                                value="<?= htmlspecialchars($oldBankName) ?>" placeholder="e.g., Access Bank">
                        </div>
                        <div class="form-group">
                            <label for="account_number">Account Number</label>
                            <input type="text" id="account_number" name="account_number" 
                                placeholder="Re-enter full account number if changing. Current ending: <?= htmlspecialchars($oldAccountNumber) ?>">
                        </div>
                        <?php if (isset($errors['bank'])): ?><div class="error"><?= $errors['bank'] ?></div><?php endif; ?>
                    </div>
                <?php endif; ?>


                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_default" <?= $oldIsDefault ? 'checked' : '' ?>>
                        Set as Default Payment Method
                    </label>
                </div>

                <button type="submit" class="btn-submit">Save Changes</button>
            </form>
        </div>
    </main>

<?php require_once 'require_once './includes/header.php';/footer.php'; ?>