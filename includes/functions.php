<?php
// Validation helpers
function text_inputs($data) {
    return trim(htmlspecialchars(htmlentities($data, ENT_QUOTES, 'UTF-8')));
}

function isDataEmpty($data) {
    return empty(trim($data));
}

function usernamelength($userName) {
    return strlen($userName) < 4;
}

function emailValidation($email) {
    return !filter_var($email, FILTER_VALIDATE_EMAIL);
}

function passwordlength($pwd) {
    return strlen($pwd) < 8;
} 

function passwordCharacter($pwd) {
    return !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $pwd);
}

function validateEmail($result) {
    return $result && !empty($result['email']);
}

function isBanned($result) {
    return $result && $result['status'] === 'banned';
}

// Session helpers
function isLoggedIn() {
    return isset($_SESSION['userId']);
}

function isAdmin() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'rider', 'branch_manager', 'restaurant_owner', 'staff']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function generateOrderId() {
    return 'QB' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

function getCart() {
    return $_SESSION['cart'] ?? [];
}

function getSiteSettings($keys = [])
{
    global $pdo;

    $in  = str_repeat('?,', count($keys) - 1) . '?';
    $sql = "SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ($in)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($keys);
    $results = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // Return as associative array, fallback to null if not found
    $output = [];
    foreach ($keys as $key) {
        $output[$key] = $results[$key] ?? null;
    }

    return $output;
}

function calculateCartTotals()
{
    global $pdo;

    // === 1. Get Restaurant ID (safely) ===
    $restaurant_id = $_SESSION['restaurantId'] ?? null;
    if (!$restaurant_id) {
        return ['is_empty' => true, 'error' => 'No restaurant selected'];
    }

    try {
        // === 2. Fetch Site Settings (Platform Fee & VAT) ===
        $settings = getSiteSettings(['platform_charges_percent', 'vat_fee_percent']);

        $platformChargePercent = (float)($settings['platform_charges_percent'] ?? 15.0);  // 15%
        $vatPercent           = (float)($settings['vat_fee_percent'] ?? 7.5);           // 7.5%

        // === 3. Fetch Restaurant Delivery Fee ===
        $stmt = $pdo->prepare("SELECT delivery_fee FROM restaurants WHERE id = ? LIMIT 1");
        $stmt->execute([$restaurant_id]);
        $restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

        $deliveryFee = $restaurant ? (float)$restaurant['delivery_fee'] : 0.0;

        // === 4. Calculate Cart Subtotal ===
        $cart = getCart();
        $subtotal = 0.0;
        $itemCount = 0;

        foreach ($cart as $item) {
            $price    = (float)($item['price'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);
            $subtotal += $price * $quantity;
            $itemCount += $quantity;
        }

        // === 5. Calculate All Fees ===
        $platformFee   = round($subtotal * ($platformChargePercent / 100), 2);
        $vatAmount     = round($subtotal * ($vatPercent / 100), 2);
        $serviceFee    = 0.00; // You can make this dynamic later

        $total = $subtotal + $deliveryFee + $platformFee + $vatAmount + $serviceFee;

        // === 6. Return Formatted + Raw Values ===
        return [
            'items'             => $cart,
            'count'             => $itemCount,
            'subtotal'          => number_format($subtotal, 2),
            'subtotal_raw'      => $subtotal,

            'delivery'          => number_format($deliveryFee, 2),
            'delivery_raw'      => $deliveryFee,

            'platform_fee'      => number_format($platformFee, 2),
            'platform_fee_raw'  => $platformFee,
            'platform_percent'  => $platformChargePercent,

            'vat'               => number_format($vatAmount, 2),
            'vat_raw'           => $vatAmount,
            'vat_percent'       => $vatPercent,

            'service_fee'       => number_format($serviceFee, 2),
            'service_fee_raw'   => $serviceFee,

            'total'             => number_format($total, 2),
            'total_raw'         => $total,

            'is_empty'          => empty($cart)
        ];

    } catch (Exception $e) {
        error_log("Cart calculation error: " . $e->getMessage());
        return [
            'is_empty' => true,
            'error'    => 'Unable to calculate cart totals'
        ];
    }
}

function fetchPendingOrderByReference($reference) {
    global $pdo;
    // Fetch total_amount for comparison, status to check for 'pending_payment',
    // and amount_paid to see the initial recorded value (usually 0.00).
    $sql = "SELECT id, total_amount, status, order_code, amount_paid 
             FROM orders 
             WHERE paystack_ref = :ref 
             LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['ref' => $reference]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

function finaliseOrderOnline($paystack_ref, $amount_paid, $transaction_data)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        // === Extract payment method from Paystack data ===
        $channel = $transaction_data['channel'] ?? 'unknown';
        $auth = $transaction_data['authorization'] ?? [];

        $payment_method = 'unknown';

        if ($channel === 'card') {
            $brand = strtolower($auth['brand'] ?? '');
            $payment_method = in_array($brand, ['visa', 'mastercard', 'verve']) 
                ? "card_{$brand}" 
                : 'card';
        } elseif ($channel === 'bank') {
            $payment_method = 'bank_transfer';
            if (!empty($auth['bank'])) {
                $payment_method .= '_' . strtolower(str_replace(' ', '_', $auth['bank']));
            }
        } elseif ($channel === 'ussd') {
            $payment_method = 'ussd';
        } elseif ($channel === 'qr') {
            $payment_method = 'qr';
        } elseif ($channel === 'mobile_money') {
            $payment_method = 'mobile_money';
        }

        // === Update orders table ===
        $sql = "UPDATE orders 
                SET status = 'payment_completed',
                    amount_paid = :amount_paid,
                    updated_at = NOW()
                WHERE paystack_ref = :ref 
                  AND status = 'pending_payment'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':ref' => $paystack_ref,
            ':amount_paid' => $amount_paid
        ]);

        $updated = $stmt->rowCount() > 0;

        // === Update payment_transactions with real method ===
        $sql = "UPDATE payment_transactions 
                SET status = 'success',
                    payment_method = :payment_method,
                    payload = :payload,
                    paid_at = NOW()
                WHERE gateway_reference = :ref AND status = 'pending'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':ref'            => $paystack_ref,
            ':payment_method' => $payment_method,
            ':payload'        => json_encode($transaction_data)
        ]);

        if ($updated) {
            unset($_SESSION['cart']);
        }

        $stmt = $pdo->prepare("SELECT order_code FROM orders WHERE paystack_ref = ?");
        $stmt->execute([$paystack_ref]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        $pdo->commit();
        return $order['order_code'] ?? false;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("finaliseOrderOnline Error: " . $e->getMessage());
        return false;
    }
}


function insertOrderItems(int $order_id, array $items): void {
    global $pdo;
    $sql = "INSERT INTO order_items (order_id, menu_id, quantity, price, subtotal, created_at)
             VALUES (:order_id, :menu_id, :quantity, :price, :subtotal, NOW())";
    $stmt = $pdo->prepare($sql);

    foreach ($items as $item) {
        $menu_id = intval($item['id'] ?? 0);
        $quantity = intval($item['quantity'] ?? 1);
        $price = floatval($item['price'] ?? 0.00);
        $subtotal = round($price * $quantity, 2);

        if ($menu_id > 0 && $order_id > 0) {
            $stmt->execute([
                'order_id' => $order_id,
                'menu_id' => $menu_id,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal
            ]);
        }
    }
}

function createOrder(
    array $cartData, 
    int $user_id, 
    int $restaurant_id, 
    int $branch_id, 
    int $address_id, 
    string $payment_method, 
    string $status = 'pending', 
    ?string $paystack_reference = null
) {
    global $pdo;

    // Validate required IDs
    if ($user_id <= 0 || $restaurant_id <= 0 || $branch_id <= 0 || $address_id <= 0) {
        error_log("createOrder: Missing vital IDs");
        return false;
    }

    try {
        $pdo->beginTransaction();

        $order_code = generateOrderId();

        // Use correct keys from the NEW calculateCartTotals()
        $delivery_fee     = $cartData['delivery_raw'] ?? 0.0;
        $platform_fee     = $cartData['platform_fee_raw'] ?? 0.0;  // ← This replaced service_fee
        $vat              = $cartData['vat_raw'] ?? 0.0;           // ← This replaced tax_raw
        $grand_total      = $cartData['total_raw'] ?? 0.0;
        $total_amount     = $cartData['subtotal_raw'];
        $discount_amount  = 0.00;
        $amount_paid      = 0.00;

        // For online payments
        if (in_array($payment_method, ['card', 'bank_transfer', 'online', 'paystack'])) {
            $status = 'pending_payment';
        }

        $sql = "INSERT INTO orders (
            order_code, user_id, restaurant_id, address_id, branch_id,
            delivery_fee, platform_fee, vat, discount_amount, total_amount,
            grand_total, amount_paid, payment_method, status, paystack_ref,
            created_at, updated_at
        ) VALUES (
            :order_code, :user_id, :restaurant_id, :address_id, :branch_id,
            :delivery_fee, :platform_fee, :vat, :discount_amount, :total_amount,
            :grand_total, :amount_paid, :payment_method, :status, :paystack_ref,
            NOW(), NOW()
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':order_code'       => $order_code,
            ':user_id'          => $user_id,
            ':restaurant_id'    => $restaurant_id,
            ':branch_id'        => $branch_id,
            ':address_id'       => $address_id,
            ':delivery_fee'     => $delivery_fee,
            ':platform_fee'     => $platform_fee,        // ← Fixed: was service_fee
            ':vat'              => $vat,                  // ← Fixed: was tax
            ':discount_amount'  => $discount_amount,
            ':total_amount'     => $total_amount,
            ':grand_total'      => $grand_total,
            ':amount_paid'      => $amount_paid,
            ':payment_method'   => $payment_method,
            ':status'            => $status,
            ':paystack_ref'     => $paystack_reference
        ]);

        $order_id = $pdo->lastInsertId();

        // Insert order items
        insertOrderItems($order_id, $cartData['items']);

        // Optional: Log activity
        logActivity($user_id, "Order Created", "Order #$order_code | Total: ₦" . number_format($grand_total, 2));

        $pdo->commit();
        return $order_id;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("createOrder Error: " . $e->getMessage());
        return false;
    }
}







function getDailyOrders($pdo, $restaurantId = null, $branchId = null) {
  $where = $branchId ? "branch_id = ?" : ($restaurantId ? "restaurant_id = ?" : "");
  $param = $branchId ?: ($restaurantId ?: null);

  $sql = "SELECT 
            DATE(created_at) as date,
            COUNT(*) as count
          FROM orders 
          WHERE created_at >= CURDATE() - INTERVAL 30 DAY";
  if ($where) $sql .= " AND $where";
  $sql .= " GROUP BY DATE(created_at) ORDER BY date";

  $stmt = $pdo->prepare($sql);
  if ($param) $stmt->execute([$param]);
  else $stmt->execute();

  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Fill missing days
  $data = [];
  for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('M j', strtotime($date));
    $found = false;
    foreach ($results as $row) {
      if ($row['date'] == $date) {
        $data[] = ['label' => $label, 'count' => (int)$row['count']];
        $found = true;
        break;
      }
    }
    if (!$found) $data[] = ['label' => $label, 'count' => 0];
  }
  return $data;
}

function getMonthlyOrders($pdo, $restaurantId = null, $branchId = null) {
  $where = $branchId ? "branch_id = ?" : ($restaurantId ? "restaurant_id = ?" : "");
  $param = $branchId ?: ($restaurantId ?: null);

  $sql = "SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as count
          FROM orders 
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)";
  if ($where) $sql .= " AND $where";
  $sql .= " GROUP BY month ORDER BY month";

  $stmt = $pdo->prepare($sql);
  if ($param) $stmt->execute([$param]);
  else $stmt->execute();

  $results = $stmt->fetchAll();
  $data = [];
  for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime($month));
    $count = 0;
    foreach ($results as $r) {
      if ($r['month'] == $month) { $count = $r['count']; break; }
    }
    $data[] = ['label' => $label, 'count' => (int)$count];
  }
  return $data;
}

function getYearlyOrders($pdo, $restaurantId = null, $branchId = null) {
  $where = $branchId ? "branch_id = ?" : ($restaurantId ? "restaurant_id = ?" : "");
  $param = $branchId ?: ($restaurantId ?: null);

  $sql = "SELECT 
            YEAR(created_at) as year,
            COUNT(*) as count
          FROM orders 
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 YEAR)";
  if ($where) $sql .= " AND $where";
  $sql .= " GROUP BY year ORDER BY year";

  $stmt = $pdo->prepare($sql);
  if ($param) $stmt->execute([$param]);
  else $stmt->execute();

  $results = $stmt->fetchAll();
  $data = [];
  for ($i = 4; $i >= 0; $i--) {
    $year = date('Y') - $i;
    $count = 0;
    foreach ($results as $r) {
      if ($r['year'] == $year) { $count = $r['count']; break; }
    }
    $data[] = ['label' => $year, 'count' => (int)$count];
  }
  return $data;
}

function errorLogActivity($userId, $action, $description = null)
{
    global $pdo; 

    $action = trim($action);
    $description = $description ? trim($description) : null;

    if (empty($action)) {
        return false;
    }

    try {
        $sql = "INSERT INTO error_logs (user_id, action, description, created_at) 
                VALUES (:user_id, :action, :description, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id'     => $userId,           
            ':action'      => $action,
            ':description' => $description
        ]);

        return true;

    } catch (PDOException $e) {
        error_log("Log failed: " . $e->getMessage());
        return false;
    }
}

function logActivity($userId, $action, $description = null)
{
    global $pdo; 

    $action = trim($action);
    $description = $description ? trim($description) : null;

    if (empty($action)) {
        return false;
    }

    try {
        $sql = "INSERT INTO logs (user_id, action, description, created_at) 
                VALUES (:user_id, :action, :description, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id'     => $userId,           
            ':action'      => $action,
            ':description' => $description
        ]);

        return true;

    } catch (PDOException $e) {
        error_log("Log failed: " . $e->getMessage());
        return false;
    }
}

function getBestBranchForCustomer($customerStreet, $customerCity, $customerState, $customerCountry) {
    global $pdo;
    // Normalize inputs (trim and uppercase for country/state)
    $street = trim($customerStreet);
    $city   = trim($customerCity);
    $state  = trim($customerState);
    $country = strtoupper(trim($customerCountry));
    // Priority 1: Street (partial match) + city + state + country
    $sql = "SELECT id, branch_name, address_line1, city, state, country
            FROM branches
            WHERE address_line1 LIKE ?
              AND city = ?
              AND state = ?
              AND country = ?
              AND is_active = 1
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "%$street%",
        $city,
        $state,
        $country
    ]);
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Priority 2: Same City → State → Country (ignore street)
    $sql = "SELECT id, branch_name, address_line1, city, state, country
            FROM branches
            WHERE city = ?
              AND state = ?
              AND country = ?
              AND is_active = 1
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$city, $state, $country]);
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Priority 3: Same State → Country
    $sql = "SELECT id, branch_name, address_line1, city, state, country
            FROM branches
            WHERE state = ?
              AND country = ?
              AND is_active = 1
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$state, $country]);
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Priority 4: Same Country only
    $sql = "SELECT id, branch_name, address_line1, city, state, country
            FROM branches
            WHERE country = ?
              AND is_active = 1
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$country]);
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Ultimate fallback (should never happen if you have at least one branch)
    $stmt = $pdo->query("SELECT id, branch_name, address_line1, city, state, country
                         FROM branches WHERE is_active = 1 LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 

function getOrdersInRange($pdo, $restaurantId, $branchId, $days = null, $start = null, $end = null) {
    $where = "WHERE restaurant_id = ? AND branch_id = ? AND status IN ('confirmed', 'preparing', 'out_for_delivery', 'delivered')";
    $params = [$restaurantId, $branchId];

    if ($days !== null) {
        $where .= " AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $params[] = $days;
    } elseif ($start && $end) {
        $where .= " AND DATE(created_at) BETWEEN ? AND ?";
        $params[] = $start;
        $params[] = $end;
    }

    $sql = "SELECT * FROM orders $where  AND status = 'delivered' ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRestaurantOrdersInRange($pdo, $restaurantId, $days = null, $start = null, $end = null) {
    $where = "WHERE restaurant_id = ? AND status IN ('confirmed', 'preparing', 'out_for_delivery', 'delivered')";
    $params = [$restaurantId];

    if ($days !== null) {
        $where .= " AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $params[] = $days;
    } elseif ($start && $end) {
        $where .= " AND DATE(created_at) BETWEEN ? AND ?";
        $params[] = $start;
        $params[] = $end;
    }

    $sql = "SELECT * FROM orders $where  AND status = 'delivered' ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAdminOrdersInRange($pdo, $days = null, $start = null, $end = null) {
    $where = "WHERE status IN ('confirmed', 'preparing', 'out_for_delivery', 'delivered')";

    if ($days !== null) {
        $where .= " AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $params[] = $days;
    } elseif ($start && $end) {
        $where .= " AND DATE(created_at) BETWEEN ? AND ?";
        $params[] = $start;
        $params[] = $end;
    }

    $sql = "SELECT * FROM orders $where  AND status = 'delivered' ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getRestaurantDailyOrders($pdo, $restaurantId) {
    $stmt = $pdo->prepare("
        SELECT DATE(created_at) as date, COUNT(*) as count
        FROM orders 
        WHERE restaurant_id = ?
          AND status IN ('confirmed','preparing','out_for_delivery','delivered')
          AND created_at >= DATE_SUB(NOW(), INTERVAL 29 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date
    ");
    $stmt->execute([$restaurantId]);
    $rows = $stmt->fetchAll();
    return array_map(fn($r) => [
        'label' => date('M j', strtotime($r['date'])),
        'count' => (int)$r['count']
    ], $rows);
}

function getRestaurantMonthlyOrders($pdo, $restaurantId) {
    $stmt = $pdo->prepare("
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count
        FROM orders 
        WHERE restaurant_id = ?
          AND status IN ('confirmed','preparing','out_for_delivery','delivered')
          AND created_at >= DATE_SUB(NOW(), INTERVAL 11 MONTH)
        GROUP BY month
        ORDER BY month
    ");
    $stmt->execute([$restaurantId]);
    $rows = $stmt->fetchAll();
    return array_map(fn($r) => [
        'label' => date('M Y', strtotime($r['month'] . '-01')),
        'count' => (int)$r['count']
    ], $rows);
}

function getRestaurantYearlyOrders($pdo, $restaurantId) {
    $stmt = $pdo->prepare("
        SELECT YEAR(created_at) as year, COUNT(*) as count
        FROM orders 
        WHERE restaurant_id = ?
          AND status IN ('confirmed','preparing','out_for_delivery','delivered')
        GROUP BY year
        ORDER BY year
    ");
    $stmt->execute([$restaurantId]);
    $rows = $stmt->fetchAll();
    return array_map(fn($r) => [
        'label' => $r['year'],
        'count' => (int)$r['count']
    ], $rows);
}


function createPaymentTransaction(array $data)
{
    global $pdo; // ← This is how you access $pdo

    $defaults = [
        'gateway'        => 'paystack',
        'currency'       => 'NGN',
        'status'         => 'pending',
        'payment_method' => 'card',
        'payload'        => null,
        'metadata'       => null,
        'paid_at'        => null,
    ];

    $data = array_merge($defaults, $data);

    $required = ['order_id', 'user_id', 'gateway_reference', 'amount'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new InvalidArgumentException("Field '$field' is required.");
        }
    }

    $sql = "INSERT INTO payment_transactions (
                order_id, user_id, gateway_reference, gateway, amount, currency,
                payment_method, status, payload, metadata, paid_at
            ) VALUES (
                :order_id, :user_id, :gateway_reference, :gateway, :amount, :currency,
                :payment_method, :status, :payload, :metadata, :paid_at
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':order_id'         => $data['order_id'],
        ':user_id'          => $data['user_id'],
        ':gateway_reference'=> $data['gateway_reference'],
        ':gateway'          => $data['gateway'],
        ':amount'           => $data['amount'],
        ':currency'         => $data['currency'],
        ':payment_method'   => $data['payment_method'],
        ':status'           => $data['status'],
        ':payload'          => $data['payload'],
        ':metadata'         => $data['metadata'],
        ':paid_at'          => $data['paid_at'],
    ]);

    return (int)$pdo->lastInsertId();
}

function is_url($string) {
    return filter_var($string, FILTER_VALIDATE_URL) !== false;
}


// function logActivity($pdo, $user_id, $action, $description) {
//     try {
//         $stmt = $pdo->prepare("INSERT INTO logs (user_id, action, description) VALUES (?, ?, ?)");
//         $stmt->execute([$user_id, $action, $description]);
//     } catch (PDOException $e) {
//         error_log("Log activity error: " . $e->getMessage());
//     }
// }

// Get site setting value
function getSiteSetting($pdo, $key, $default = null) {
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result ?: $default;
    } catch (PDOException $e) {
        error_log("Get site setting error: " . $e->getMessage());
        return $default;
    }
}

// function redirect($url, $permanent = false) {
//     header('Location: ' . $url, true, $permanent ? 301 : 302);
//     exit();
// }

// Simple Paystack class wrapper (basic implementation)
class Paystack {
    private $secret_key;
    private $base_url = 'https://api.paystack.co';
    
    public function __construct($secret_key) {
        $this->secret_key = $secret_key;
    }
    
    public function transaction($method, $data = []) {
        $url = $this->base_url . "/transaction/$method";
        $response = $this->makeRequest('POST', $url, $data);
        return $response;
    }
    
    private function makeRequest($method, $url, $data = []) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->secret_key,
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $decoded = json_decode($response);
        
        return (object)[
            'status' => $http_code == 200,
            'message' => $decoded->message ?? ($http_code == 200 ? 'Success' : 'Error'),
            'data' => $decoded->data ?? null
        ];
    }
}
?>