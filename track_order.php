<?php 
$title = 'QuickBite - Order Tracking';
require_once 'layout/header.php';

if (isset($_SESSION['userId'])):

$id = $_GET['id'];
$stmt = $pdo->query("SELECT * FROM orders WHERE id = $id" );
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> -->
   
    <div class="tracking-container">
        <header class="tracking-header">
            <h1>Track Your Order</h1>
            <p>Order Code: <span id="order-code"># <?=$order['order_code'] ?></span></p>
        </header>

        <main class="tracking-content">
            <section class="tracking-timeline">
                <h3>Order Progress</h3>
                <div class="timeline-steps" data-current-status="<?=$order['status'] ?>">
                    <?php if ($order['status'] === 'failed'): ?>
                        <div class="step pending">
                            <div class="step-icon"><i class="fas fa-cancel"></i></div>
                            <div class="step-label">Failed</div>
                        </div>
                    <?php elseif($order['status'] === 'cancelled'):?>
                        <div class="step pending">
                            <div class="step-icon"><i class="fas fa-trash"></i></div>
                            <div class="step-label">Cancelled</div>
                        </div>
                    <?php else:?>
                        <?php if ($order['payment_method'] === 'cash_on_delivery'): ?>
                            <div class="step pending">
                                <div class="step-icon"><i class="fas fa-receipt"></i></div>
                                <div class="step-label">Order Placed</div>
                            </div>
                            
                            <div class="step confirmed">
                                <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                                <div class="step-label">Confirmed</div>
                            </div>
                            
                            <div class="step preparing">
                                <div class="step-icon"><i class="fas fa-utensils"></i></div>
                                <div class="step-label">Preparing Food</div>
                            </div>
                            
                            <div class="step ready">
                                <div class="step-icon"><i class="fas fa-utensils"></i></div>
                                <div class="step-label"> Ready</div>
                            </div>
                            
                            <div class="step out_for_delivery">
                                <div class="step-icon"><i class="fas fa-motorcycle"></i></div>
                                <div class="step-label">Out for Delivery</div>
                            </div>
                            
                            <div class="step delivered">
                                <div class="step-icon"><i class="fas fa-box"></i></div>
                                <div class="step-label">Delivered</div>
                            </div>
                        <?php elseif ($order['payment_method'] === 'online'): ?>
                            <div class="step pending_payment">
                                <div class="step-icon"><i class="fas fa-receipt"></i></div>
                                <div class="step-label">order Placed</div>
                            </div>
                            
                            <div class="step confirmed_payment">
                                <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                                <div class="step-label">Confirmed</div>
                            </div>
                            
                            <div class="step preparing">
                                <div class="step-icon"><i class="fas fa-utensils"></i></div>
                                <div class="step-label">Preparing Food</div>
                            </div>
                            
                            <div class="step ready">
                                <div class="step-icon"><i class="fas fa-utensils"></i></div>
                                <div class="step-label"> Ready</div>
                            </div>
                            
                            <div class="step out_for_delivery">
                                <div class="step-icon"><i class="fas fa-motorcycle"></i></div>
                                <div class="step-label">Out for Delivery</div>
                            </div>
                            
                            <div class="step delivered">
                                <div class="step-icon"><i class="fas fa-box"></i></div>
                                <div class="step-label">Delivered</div>
                            </div>
                        <?php endif ?>
                    <?php endif;?>
                </div>
            </section>
            
            <hr>

            <section class="order-details">
                <h3>Order Summary</h3>
                <div class="details-grid">
                    <div><strong>Restaurant:</strong> <span id="rest-name"><?=$restaurantName ?></span></div>
                    <div><strong>Branch :</strong> <span id="branch-id"><?=$branchName ?></span></div>
                    <div><strong>Total Amount:</strong> <span id="total-amount">N <?=$order['grand_total'] ?></span></div>
                    <div><strong>Payment Method:</strong> <span id="payment-method"><?=$order['payment_method'] ?></span></div>
                    <div><strong>Delivery Address:</strong> <span id="address-details"><?=$customerStreet ?>, <?=$customerCity ?>, <?=$customerState ?></span></div>
                    <div><strong>Time Placed:</strong> <span id="created-at"><?=$order['created_at'] ?></span></div>
                </div>
            </section>
            
            <hr>

            <section class="cost-summary">
                <h3>Cost Breakdown</h3>
                <div class="cost-row"><span>Subtotal:</span><span>N <?=$order['total_amount'] ?></span></div>
                <div class="cost-row"><span>Tax:</span><span>N <?=$order['vat'] ?></span></div>
                <div class="cost-row"><span>Service Fee:</span><span>N <?=$order['platform_fee'] ?></span></div>
                <div class="cost-row"><span>Delivery Fee:</span><span>N <?=$order['delivery_fee'] ?></span></div>
                <div class="cost-row discount"><span>Discount Amount:</span><span>- N <?=$order['discount_amount'] ?></span></div>
                <div class="cost-row grand-total"><span>Grand Total:</span><span>N <?=$order['grand_total'] ?></span></div>
            </section>
            
            <button class="contact-btn"><i class="fas fa-headset"></i> Contact Support</button>
            <?php if ($order['status'] === 'delivered'): ?>
            <?php elseif($order['status'] === 'out_for_delivery'): ?>
            <?php elseif($order['status'] === 'preparing'): ?>
            <?php elseif($order['status'] === 'payment_completed'): ?>
            <?php elseif($order['status'] === 'ready'): ?>
            <?php elseif($order['status'] === 'cancelled'): ?>
            <?php else: ?>
                <form  method="POST" action="update_status.php" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <div class="order-actions">
                        <button class="cancel-btn" type="submit" name="status" value="cancelled">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            <?php endif?>
        </main>
    </div>

    <script>
        const timeline = document.querySelector('.timeline-steps');
        const currentStatus = timeline.getAttribute('data-current-status');
        
        // Find all steps up to and including the current status and mark them as complete
        let isComplete = false;
        timeline.querySelectorAll('.step').forEach(step => {
            if (!isComplete) {
                step.classList.add('complete');
            }
            if (step.classList.contains(currentStatus)) {
                isComplete = true; // Stop highlighting after the current step
            }
        });

        // Set the active step
        timeline.querySelector(`.${currentStatus}`).classList.add('active');
    </script>

    

<?php

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user_id = $_POST['user_id'] ?? null;
            $restaurant_id = $_POST['restaurant_id'] ?? null;
            $order_id = $_POST['order_id'] ?? null;
            $menu_id = $_POST['menu_id'] ?? null;
            $branch_id = $_POST['branch_id'] ?? null;
            $rating = $_POST['rating'] ?? null;
            $comment = $_POST['comment'] ?? ''; // Default to empty string if not set

            $user_id = (int)$user_id;
            $restaurant_id = (int)$restaurant_id;
            $rating = (int)$rating;

            if (empty($user_id) || empty($restaurant_id) || empty($rating)) {
                return "Error: User ID, Restaurant ID, and Rating are required fields.";
            }

            $rating = (int)$rating; // Ensure it's an integer
            if ($rating < 1 || $rating > 5) {
                return "Error: Rating must be between 1 and 5.";
            }
            
            // Sanitize and prepare data
            $comment = trim($comment); // Remove whitespace from comment

            $order_id = empty($order_id) ? NULL : (int)$order_id;
            $menu_id = empty($menu_id) ? NULL : (int)$menu_id;
            $branch_id = empty($branch_id) ? NULL : (int)$branch_id;
          
            $query = "INSERT INTO reviews (user_id, restaurant_id, order_id, menu_id, rating, comment, branch_id) VALUES (:user_id, :restaurant_id, :order_id, :menu_id, :rating, :comment, :branch_id);";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':restaurant_id', $restaurant_id);
            $stmt->bindParam(':order_id', $order_id);
            $stmt->bindParam(':menu_id', $menu_id);
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment);
            $stmt->bindParam(':branch_id', $branch_id);
            $stmt->execute();
          

      } else {
          // Optionally display the form or an instruction
          // echo "Please submit the review form.";
      }

?>

    <section class="review-container">
        <header>
            <h1>Rate Your Experience</h1>
            <p>Your feedback helps us and other users make better choices.</p>
        </header>

        <form action="" method="POST" class="review-form">
            <input type="hidden" name="user_id" value="<?=$order['user_id'] ?>">
            <input type="hidden" name="restaurant_id" value="<?=$order['restaurant_id'] ?>">
            <input type="hidden" name="branch_id" value="<?=$order['branch_id'] ?>">
            <input type="hidden" name="order_id" value="<?=$order['id'] ?>">
            <input type="hidden" name="menu_id" value="1"> <div class="form-group">
                <label for="rating">Rating</label>
                <div class="rating-stars" data-current-rating="5">
                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5" title="5 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="4 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="3 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="2 stars"><i class="fas fa-star"></i></label>
                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="1 star"><i class="fas fa-star"></i></label>
                </div>
            </div>

            <div class="form-group">
                <label for="comment">Comment (Optional)</label>
                <textarea id="comment" name="comment" rows="5" placeholder="Share details about your experience..."></textarea>
            </div>

            <button type="submit" class="submit-btn">Submit Review</button>
        </form>
      </section>



    
    <script>
        // Set the default rating to 5 on page load (matching the radio button state)
        document.getElementById('star5').checked = true;
    </script>

<?php else:?>
  
<!-- Main Content -->
<main class="profile-page">
  <section class="profile-section container">
    <!-- Page Header -->
    <header class="page-header">
      <h1>Orders</h1>
      <p>Manage your orders</p>
    </header>

    <nav class="settings-list" aria-label="Account settings">
      <a href="login.php" class="setting-item">
        <i class="fa fa-sign-in-alt" aria-hidden="true"></i>
        <div class="setting-content">
          <h3>Login</h3>
          <p>Login to gain full access</p>
        </div>
        <i class="fa fa-chevron-right" aria-hidden="true"></i>
      </a>
    </nav>
  </section>
</main>
  
<?php endif;
require_once 'layout/footer.php'; ?> 