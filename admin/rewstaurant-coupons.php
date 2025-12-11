<?php
$title = 'QuickBite - Coupon Management';
require_once 'layout/header.php'; // Assumes $pdo and session start


$restaurantId = $_SESSION['userId'];
$errors = [];
$successMessage = '';
$coupons = [];
$branches = [];

// --- 1. Fetch Existing Branches (for the form select) ---
try {
    $branchQuery = "SELECT id, name FROM branches WHERE restaurant_id = :restaurant_id ORDER BY name";
    $stmt = $pdo->prepare($branchQuery);
    $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
    $stmt->execute();
    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log error, but don't stop the page load
    error_log("Branch fetch error: " . $e->getMessage());
}

// --- 2. Handle Coupon Addition (POST Request) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_coupon'])) {
    // Sanitize and Collect Input
    $code = trim($_POST['code'] ?? '');
    $discountType = $_POST['discount_type'] ?? '';
    $discountValue = (float)($_POST['discount_value'] ?? 0.00);
    $minOrder = (float)($_POST['min_order'] ?? 0.00);
    $maxDiscount = (float)($_POST['max_discount'] ?? 0.00);
    $usageLimit = (int)($_POST['usage_limit'] ?? 1);
    $expiryDate = trim($_POST['expiry_date'] ?? '');
    // branch_id is set to NULL if "All Branches" is selected (value is '')
    $branchId = !empty($_POST['branch_id']) ? (int)$_POST['branch_id'] : null;
    $active = isset($_POST['active']) ? 1 : 0;
    
    // --- Validation ---
    if (empty($code) || strlen($code) > 50) {
        $errors['code'] = 'Coupon Code must be between 1 and 50 characters.';
    }
    if (!in_array($discountType, ['percentage', 'fixed'])) {
        $errors['discount_type'] = 'Invalid discount type.';
    }
    if ($discountValue <= 0) {
        $errors['discount_value'] = 'Discount value must be greater than zero.';
    } elseif ($discountType === 'percentage' && $discountValue > 100) {
        $errors['discount_value'] = 'Percentage discount cannot exceed 100%.';
    }
    if ($usageLimit < 1) {
        $errors['usage_limit'] = 'Usage limit must be at least 1.';
    }
    if (!empty($expiryDate) && !strtotime($expiryDate)) {
        $errors['expiry_date'] = 'Invalid expiry date format.';
    }

    if (empty($errors)) {
        try {
            // Check for existing code (UNIQUE constraint)
            $checkQuery = "SELECT COUNT(*) FROM coupons WHERE code = :code AND restaurant_id = :restaurant_id";
            $checkStmt = $pdo->prepare($checkQuery);
            $checkStmt->bindParam(':code', $code, PDO::PARAM_STR);
            $checkStmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
            $checkStmt->execute();
            if ($checkStmt->fetchColumn() > 0) {
                $errors['code'] = 'This coupon code already exists for your restaurant.';
            }

            if (empty($errors)) {
                $query = "INSERT INTO coupons (restaurant_id, code, discount_type, discount_value, min_order, max_discount, usage_limit, expiry_date, branch_id, active)
                          VALUES (:restaurant_id, :code, :discount_type, :discount_value, :min_order, :max_discount, :usage_limit, :expiry_date, :branch_id, :active)";
                
                $stmt = $pdo->prepare($query);

                $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
                $stmt->bindParam(':code', $code, PDO::PARAM_STR);
                $stmt->bindParam(':discount_type', $discountType, PDO::PARAM_STR);
                $stmt->bindParam(':discount_value', $discountValue); // Default is STR, which is fine for DECIMAL
                $stmt->bindParam(':min_order', $minOrder);
                // Bind max_discount. If 0.00 was entered, use NULL for a cleaner database
                $maxDiscountBind = ($maxDiscount > 0) ? $maxDiscount : NULL;
                $stmt->bindParam(':max_discount', $maxDiscountBind); 
                $stmt->bindParam(':usage_limit', $usageLimit, PDO::PARAM_INT);
                // Bind expiry_date. If empty, use NULL
                $expiryDateBind = !empty($expiryDate) ? $expiryDate : NULL;
                $stmt->bindParam(':expiry_date', $expiryDateBind);
                // branch_id is already prepared as $branchId (INT or NULL)
                $stmt->bindParam(':branch_id', $branchId, $branchId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindParam(':active', $active, PDO::PARAM_BOOL);

                $stmt->execute();

                $successMessage = 'Coupon **' . htmlspecialchars($code) . '** added successfully!';
                
                // Redirect to self to clear POST data and display fresh table
                header('Location: coupons.php?status=success&code=' . urlencode($code));
                exit;
            }

        } catch (PDOException $e) {
            $errors['db'] = 'Database error: Could not add coupon. ' . $e->getMessage();
            error_log("Coupon insert error: " . $e->getMessage());
        }
    }
}

// --- 3. Fetch Coupons (GET Request or after POST) ---
if (isset($_GET['status']) && $_GET['status'] === 'success' && isset($_GET['code'])) {
    $successMessage = 'Coupon **' . htmlspecialchars($_GET['code']) . '** added successfully!';
}

try {
    $listQuery = "
        SELECT 
            c.*, 
            b.name AS branch_name
        FROM 
            coupons c
        LEFT JOIN 
            branches b ON c.branch_id = b.id
        WHERE 
            c.restaurant_id = :restaurant_id 
        ORDER BY 
            c.created_at DESC";
            
    $stmt = $pdo->prepare($listQuery);
    $stmt->bindParam(':restaurant_id', $restaurantId, PDO::PARAM_INT);
    $stmt->execute();
    $coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $errors['list'] = 'Error retrieving coupons: ' . $e->getMessage();
    error_log("Coupon list error: " . $e->getMessage());
}

// --- End PHP Logic ---
?>

<div class="dashboard-wrapper">
    <main class="dashboard-page" id="mainContent">
        <div class="page-header">
            <h1>🏷️ Coupon Management</h1>
            <p>Create and manage discount codes for your restaurant.</p>
        </div>

        <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success success-message">
            <i class="fas fa-check-circle"></i> <?php echo $successMessage; ?>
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

        <div class="card add-coupon-section">
            <div class="card-header">
                <h2>➕ Add New Coupon</h2>
            </div>
            <div class="card-body">
                <form id="add-coupon-form" method="POST">
                    <input type="hidden" name="add_coupon" value="1">
                    
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="code">Coupon Code</label>
                            <input name="code" type="text" id="code" placeholder="NEWYEAR25" required maxlength="50" class="form-control <?php echo isset($errors['code']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['code'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['code']); ?></div><?php endif; ?>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="discount_type">Discount Type</label>
                            <select name="discount_type" id="discount_type" required class="form-control <?php echo isset($errors['discount_type']) ? 'is-invalid' : ''; ?>">
                                <option value="percentage" selected>Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                            <?php if (isset($errors['discount_type'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['discount_type']); ?></div><?php endif; ?>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="discount_value">Discount Value</label>
                            <input name="discount_value" type="number" step="0.01" min="0.01" id="discount_value" placeholder="10.00" required class="form-control <?php echo isset($errors['discount_value']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['discount_value'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['discount_value']); ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="min_order">Minimum Order ($)</label>
                            <input name="min_order" type="number" step="0.01" min="0.00" id="min_order" value="0.00" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="max_discount">Max Discount Cap ($)</label>
                            <input name="max_discount" type="number" step="0.01" min="0.00" id="max_discount" placeholder="0.00 (No cap)" class="form-control">
                        </div>

                        <div class="form-group col-md-4">
                            <label for="usage_limit">Usage Limit (Total)</label>
                            <input name="usage_limit" type="number" min="1" id="usage_limit" value="1" required class="form-control <?php echo isset($errors['usage_limit']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['usage_limit'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['usage_limit']); ?></div><?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                         <div class="form-group col-md-6">
                            <label for="branch_id">Applicable Branch</label>
                            <select name="branch_id" id="branch_id" class="form-control">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?php echo $branch['id']; ?>">
                                        <?php echo htmlspecialchars($branch['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="expiry_date">Expiry Date (Optional)</label>
                            <input name="expiry_date" type="date" id="expiry_date" class="form-control <?php echo isset($errors['expiry_date']) ? 'is-invalid' : ''; ?>">
                            <?php if (isset($errors['expiry_date'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['expiry_date']); ?></div><?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group form-check mt-3">
                        <input name="active" type="checkbox" id="active" class="form-check-input" checked>
                        <label class="form-check-label" for="active">Coupon is Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Create Coupon
                    </button>
                </form>
            </div>
        </div>
        
        <hr/>

        <div class="card mt-4 coupon-list-section">
            <div class="card-header">
                <h2>📋 Existing Coupons (<?php echo count($coupons); ?>)</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Discount</th>
                                <th>Min. Order</th>
                                <th>Branch</th>
                                <th>Limit/Used</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($coupons)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No coupons have been created yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($coupons as $coupon): 
                                    $isExpired = $coupon['expiry_date'] && strtotime($coupon['expiry_date']) < time();
                                    $statusClass = $coupon['active'] && !$isExpired ? 'bg-success' : 'bg-danger';
                                    $statusText = $coupon['active'] && !$isExpired ? 'Active' : ($isExpired ? 'Expired' : 'Inactive');
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($coupon['code']); ?></strong></td>
                                    <td>
                                        <?php 
                                            $val = $coupon['discount_value'];
                                            if ($coupon['discount_type'] === 'percentage') {
                                                echo $val . '% Off';
                                            } else {
                                                echo '$' . number_format($val, 2) . ' Off';
                                            }
                                        ?>
                                    </td>
                                    <td>$<?php echo number_format($coupon['min_order'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($coupon['branch_name'] ?? 'All Branches'); ?></td>
                                    <td><?php echo $coupon['used_count'] . ' / ' . $coupon['usage_limit']; ?></td>
                                    <td><?php echo $coupon['expiry_date'] ? date('M j, Y', strtotime($coupon['expiry_date'])) : 'N/A'; ?></td>
                                    <td><span class="badge <?php echo $statusClass; ?> text-white"><?php echo $statusText; ?></span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" title="Edit"><i class="fas fa-edit"></i></button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>
</div>

<?php require_once 'layout/footer.php'; ?>