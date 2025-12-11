<script>
    // This runs automatically on page load
    window.addEventListener('load', function() {
        fetch('/api/update_cart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ dish_id: '<?php echo $_POST['dish_id']; ?>', quantity: '<?php echo $_POST['quantity']; ?>' })
        })
        .then(response => response.json())
        .then(data => {
            // Update UI, e.g., show a message or update cart count
            document.getElementById('cart-status').innerText = 'Item added! Total items: ' + data.total;
        })
        .catch(error => console.error('Error:', error));
    });
</script>




<div class="dish-card">
    <h2>Delicious Pizza</h2>
    <p>Price: $12.99</p>
    <form action="/add_to_cart.php" method="POST">
        <input type="hidden" name="dish_id" value="123">
        <input type="hidden" name="quantity" value="1">
        <button type="submit">Add to Cart</button>
    </form>
</div>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dish Card Example</title>
</head>
<body>
    <div class="dish-card">
        <h2>Delicious Pizza</h2>
        <p>Price: $12.99</p>
        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="dish_id" value="123">
            <input type="number" name="quantity" value="1" min="1"> <!-- Optional: Allow user to select quantity -->
            <button type="submit">Add to Cart</button>
        </form>
    </div>
</body>
</html>






<?php
session_start();

// Simulate adding to cart (replace with your actual cart logic, e.g., database insert)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dish_id = isset($_POST['dish_id']) ? intval($_POST['dish_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if ($dish_id > 0 && $quantity > 0) {
        if (isset($_SESSION['cart'][$dish_id])) {
            $_SESSION['cart'][$dish_id] += $quantity;
        } else {
            $_SESSION['cart'][$dish_id] = $quantity;
        }
        $message = "Item added to cart successfully!";
    } else {
        $message = "Invalid item or quantity.";
    }
} else {
    $message = "No item to add.";
}

// Calculate total items in cart for demo
$total_items = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add to Cart</title>
</head>
<body>
    <h1><?php echo $message; ?></h1>
    <p id="cart-status">Updating cart...</p>
    <a href="dish_card.html">Back to Menu</a> <!-- Or redirect back automatically if preferred -->

    <script>
        // AJAX runs on page load for async updates (e.g., to an API endpoint)
        window.onload = function() {
            // Example: Send data to a server API for further processing or real-time updates
            fetch('/api/update_cart.php', {  // Replace with your actual API endpoint
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    dish_id: <?php echo json_encode($dish_id); ?>,
                    quantity: <?php echo json_encode($quantity); ?>
                })
            })
            .then(response => response.json())
            .then(data => {
                // Update UI with response (e.g., from API)
                document.getElementById('cart-status').innerText = 'Cart updated! Total items: ' + data.total_items;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('cart-status').innerText = 'Error updating cart.';
            });
        };
    </script>
</body>
</html>




<?php
header('Content-Type: application/json');
session_start();

// Simulate processing (reuse cart from session)
$input = json_decode(file_get_contents('php://input'), true);
$dish_id = isset($input['dish_id']) ? intval($input['dish_id']) : 0;
$quantity = isset($input['quantity']) ? intval($input['quantity']) : 1;

// Assuming cart is already updated in add_to_cart.php, just recalculate total
$total_items = array_sum($_SESSION['cart'] ?? []);

echo json_encode([
    'success' => true,
    'total_items' => $total_items
]);
?></body>



To retrieve all cart items after they've been added (as per the session-based implementation in the previous code), you don't need a formal "query" like in a database—simply access the `$_SESSION['cart']` array on any page where the session is active. This array holds dish IDs as keys and quantities as values.

### Steps to Get and Display Cart Items
1. **Start the Session**: Always call `session_start()` at the top of any PHP file that needs access to the cart.
2. **Check if Cart Exists**: Verify `$_SESSION['cart']` is set to avoid errors.
3. **Loop Through Items**: Iterate over the array to get each item. For a real app, you'd fetch additional details (e.g., dish name, price) from a database or array.
4. **Handle Empty Cart**: Show a message if the cart is empty.

### Example: Create a `cart.php` Page
This page displays all cart items in a simple table. Assume you have a way to get dish details (e.g., via a mock function or DB query—I've included a placeholder).

```php
<?php
session_start();

// Mock function to get dish details (replace with your DB query or actual data source)
function getDishDetails($dish_id) {
    // Example data; in reality, query your database: SELECT name, price FROM dishes WHERE id = ?
    $dishes = [
        123 => ['name' => 'Delicious Pizza', 'price' => 12.99],
        // Add more dishes...
    ];
    return $dishes[$dish_id] ?? ['name' => 'Unknown', 'price' => 0.00];
}

// Get cart items
$cart_items = $_SESSION['cart'] ?? [];
$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Your Shopping Cart</h1>
    
    <?php if (empty($cart_items)): ?>
        <p>Your cart is empty. <a href="dish_card.html">Go back to menu</a>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Dish Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $dish_id => $quantity): 
                    $details = getDishDetails($dish_id);
                    $subtotal = $details['price'] * $quantity;
                    $total_price += $subtotal;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($details['name']); ?></td>
                        <td><?php echo $quantity; ?></td>
                        <td>$<?php echo number_format($details['price'], 2); ?></td>
                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td>$<?php echo number_format($total_price, 2); ?></td>
                </tr>
            </tfoot>
        </table>
        <p><a href="dish_card.html">Continue Shopping</a> | <a href="checkout.php">Proceed to Checkout</a></p>
    <?php endif; ?>
</body>
</html>
```

### How It Works
- **Accessing the Cart**: `$_SESSION['cart']` is an associative array (e.g., `[123 => 2, 456 => 1]`).
- **Displaying Details**: The `getDishDetails` function is a placeholder. In a production app, replace it with a database query (e.g., using PDO or MySQLi):
  ```php
  // Example DB query (assuming PDO connection $pdo)
  $stmt = $pdo->prepare("SELECT name, price FROM dishes WHERE id = ?");
  $stmt->execute([$dish_id]);
  return $stmt->fetch(PDO::FETCH_ASSOC) ?? ['name' => 'Unknown', 'price' => 0.00];
  ```
- **Adding More Functionality**: You could add forms to update quantities or remove items (e.g., another POST form that modifies `$_SESSION['cart']`).
- **Edge Cases**: Handle session expiration, invalid items, or large carts. For persistence across sessions, migrate to a database (store cart in a `carts` table with user_id).

If you're using a database instead of sessions (e.g., for logged-in users), let me know for SQL query examples! For instance, you'd INSERT on add, then SELECT from a `cart_items` table grouped by user/session ID.




// Example DB query (assuming PDO connection $pdo)
$stmt = $pdo->prepare("SELECT name, price FROM dishes WHERE id = ?");
$stmt->execute([$dish_id]);
return $stmt->fetch(PDO::FETCH_ASSOC) ?? ['name' => 'Unknown', 'price' => 0.00];




fetch('/api/data', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ key: 'value' })
})
.then(response => response.json())
.then(data => {
    // Handle the response data
})
.catch(error => console.error('Error:', error));

















### Steps to Add Items to a Session-Based Cart in PHP

Implementing a shopping cart using PHP sessions is a common approach for backend storage. Sessions store data on the server, tied to a user's browser via a session ID (usually in a cookie). Below are detailed steps, assuming a basic setup with items having IDs, names, prices, etc. This builds on standard e-commerce patterns.

1. **Start the Session**:
   - Always call `session_start()` at the top of every PHP script that interacts with the session. This initializes or resumes the session.
   - Place it before any output (e.g., HTML or echoes) to avoid "headers already sent" errors.
   - Example:
     ```php
     <?php
     session_start();
     ?>
     ```

2. **Initialize the Cart in the Session**:
   - Check if `$_SESSION['cart']` exists. If not, create it as an empty array (associative for easy item management, e.g., key = item ID, value = item details).
   - This prevents errors when adding the first item.
   - Example:
     ```php
     if (!isset($_SESSION['cart'])) {
         $_SESSION['cart'] = [];
     }
     ```

3. **Add an Item to the Cart**:
   - Collect item data from user input (e.g., via POST from a form or AJAX).
   - If the item already exists (check by ID), increment its quantity.
   - Otherwise, add a new entry with details like quantity (default 1), name, price.
   - Sanitize inputs to prevent security issues (e.g., use `intval()` for IDs, `floatval()` for prices).
   - Example function:
     ```php
     function addToCart($id, $name, $price, $quantity = 1) {
         $id = intval($id);
         $price = floatval($price);
         $quantity = intval($quantity);

         if (isset($_SESSION['cart'][$id])) {
             $_SESSION['cart'][$id]['quantity'] += $quantity;
         } else {
             $_SESSION['cart'][$id] = [
                 'id' => $id,
                 'name' => $name,
                 'price' => $price,
                 'quantity' => $quantity
             ];
         }
     }
     ```
   - Usage: Call this in your handler script, e.g., after processing POST data.

4. **Handle Addition via Form or AJAX**:
   - For a form: Use a POST form on the product page, submit to a script that calls the add function, then redirects.
   - For AJAX (as in your JS code): Send POST to a PHP endpoint (e.g., `add_to_cart.php`), process addition, and return JSON success/response.

### Steps to Calculate Cart Totals

Totals include subtotal (sum of item prices × quantities), plus any extras like tax, delivery fees. Do this server-side for accuracy and security.

1. **Define a Function to Calculate Totals**:
   - Loop through `$_SESSION['cart']`.
   - Compute subtotal by multiplying price and quantity for each item.
   - Add fixed/variable fees (e.g., tax rate, delivery).
   - Return an array with breakdowns for easy use.
   - Example:
     ```php
     function calculateCartTotals($taxRate = 0.1, $deliveryFee = 5.00, $serviceFee = 2.00) {
         $subtotal = 0.0;
         $itemCount = 0;

         foreach ($_SESSION['cart'] as $item) {
             $subtotal += $item['price'] * $item['quantity'];
             $itemCount += $item['quantity'];
         }

         $tax = $subtotal * $taxRate;
         $total = $subtotal + $tax + $deliveryFee + $serviceFee;

         return [
             'items' => $_SESSION['cart'],
             'count' => $itemCount,
             'subtotal' => number_format($subtotal, 2),
             'tax' => number_format($tax, 2),
             'delivery' => number_format($deliveryFee, 2),
             'service' => number_format($serviceFee, 2),
             'total' => number_format($total, 2),
             'is_empty' => empty($_SESSION['cart'])
         ];
     }
     ```

2. **Call the Function When Needed**:
   - In your PHP endpoint (e.g., for AJAX load), compute and return as JSON: `echo json_encode(calculateCartTotals());`.
   - On the cart page, call it to display summaries.

3. **Update Totals Dynamically**:
   - After any cart change (add/update/remove), recalculate.
   - In JS (via AJAX response), update UI elements with the new totals.

### Steps to Query (Retrieve) the Cart

"Querying" here means accessing and displaying the cart contents from the session.

1. **Access the Cart Data**:
   - After `session_start()`, simply read `$_SESSION['cart']`.
   - Handle empty cart gracefully.

2. **Create a Retrieval Function**:
   - Return the cart array or enhanced data (e.g., with totals).
   - Example:
     ```php
     function getCart() {
         return calculateCartTotals(); // Reuses the totals function for full data
     }
     ```

3. **Display or Return the Cart**:
   - **On a Cart Page**: Loop through the array and output HTML (e.g., table or cards).
     ```php
     $cartData = getCart();
     if ($cartData['is_empty']) {
         echo "<p>Cart is empty.</p>";
     } else {
         echo "<table><thead><tr><th>Item</th><th>Qty</th><th>Price</th></tr></thead><tbody>";
         foreach ($cartData['items'] as $item) {
             echo "<tr><td>{$item['name']}</td><td>{$item['quantity']}</td><td>\${$item['price']}</td></tr>";
         }
         echo "</tbody></table>";
         echo "<p>Total: \${$cartData['total']}</p>";
     }
     ```
   - **Via AJAX**: In your endpoint, return JSON: `echo json_encode(getCart());`. JS then renders it (as in your `renderCart` function).

4. **Additional Operations**:
   - Update quantity: Similar to add, but set directly: `$_SESSION['cart'][$id]['quantity'] = $newQty;`.
   - Remove item: `unset($_SESSION['cart'][$id]);`.
   - Clear cart: `$_SESSION['cart'] = [];`.
   - Always recalculate totals after changes.

### Best Practices
- **Security**: Validate all inputs (e.g., ensure prices aren't tampered with by fetching from DB on add/calc).
- **Persistence**: Sessions expire (default 24 min idle); for longer, migrate to DB on user login.
- **Edge Cases**: Handle zero quantities, invalid IDs, session hijacking (use HTTPS).
- **Testing**: Use tools like Postman for AJAX, or browser dev tools to inspect sessions.

This matches the structure in your provided code. If integrating with a database (e.g., for product details), fetch names/prices from DB during calculation to ensure accuracy.