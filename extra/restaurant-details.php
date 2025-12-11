<?php
// 
$title = 'QuickBite - Restaurant Details';
require_once 'layout/header.php';

// $id = $_GET['id'];

// $query = "SELECT name, email, phone_number FROM users WHERE id = :id AND role = 'restaurant_owner';";
// $stmt = $pdo->prepare($query);
// $stmt->bindParam(':id', $id);
// $stmt->execute();

// $restaurants = $stmt->fetch(PDO::FETCH_ASSOC);
// if($restaurants){

//   $query = "SELECT 
//       *
//     FROM restaurants
//     WHERE user_id =  :id
//     AND is_approved = 1";

//   $stmt = $pdo->prepare($query);
//   $stmt->bindParam(':id', $id, PDO::PARAM_INT);
//   $stmt->execute();

//   $restaurantInfo = $stmt->fetch (PDO::FETCH_ASSOC);

//   $query = "SELECT 
//       *
//     FROM reviews
//     WHERE restaurant_id =  :id";

//   $stmt = $pdo->prepare($query);
//   $stmt->bindParam(':id', $id, PDO::PARAM_INT);
//   $stmt->execute();

//   $restaurantReviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

//   $query = "SELECT 
//       *
//     FROM menu_items
//     WHERE restaurant_id =  :id";

//   $stmt = $pdo->prepare($query);
//   $stmt->bindParam(':id', $id, PDO::PARAM_INT);
//   $stmt->execute();

//   $restaurantMenu = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
// ?>
<main class="restaurant-detail-page">
  <!-- Hero Section -->
  <section class="restaurant-hero" style="background-image: url('../assets/default-rest.jpg');">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <h1><?
      // =$restaurants['name'] ?></h1>
      <div class="rating-big">
        <i class="fas fa-star"></i><?
        // =$restaurantInfo['rating'] ?>
        <span>( <?
        // =$restaurantInfo['review_count'] ?> reviews)</span>
      </div>
    </div>
  </section>

  <!-- Restaurant Info -->
  <section class="restaurant-info-section">
    <div class="container">
      <div class="info-grid">
        <div class="info-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <strong>Address</strong><br>
            <?
            // =$restaurants['address'] ?>
          </div>
        </div>
        <div class="info-item">
          <i class="fas fa-clock"></i>
          <div>
            <strong>Opening Hours</strong><br>
            Mon–Sun: 10:00 AM – 11:00 PM
          </div>
        </div>
        <div class="info-item">
          <i class="fas fa-phone"></i>
          <div>
            <strong>Phone</strong><br>
            <?
            // =$restaurants['phone_number'] ?>
          </div>
        </div>
        <div class="info-item">
          <i class="fas fa-envelope "></i>
          <div>
            <strong>Email</strong><br>
            <?
            // =$restaurants['email'] ?>
          </div>
        </div>
        <div class="info-item">
          <i class="fas fa-bicycle"></i>
          <div>
            <strong>Delivery</strong><br>
            <span style="color:#28a745;font-weight:700;">Free Delivery</span> on orders above ₦20,000
          </div>
        </div>
      </div>

      <div class="description-box">
        <h3>About Us</h3>
        <p><?
        // =$restaurantInfo['description'] ?>
        </p>
      </div>
    </div>
  </section>

  <!-- Menu Section -->
  <section class="menu-section">
    <div class="container">
      <h2>Menu</h2>

      <div class="menu-category">
        <h3>Pizza & Continental</h3>
        <div class="restaurant-grid">
          <?php
          //  foreach ($restaurantMenu as $key): ?>
          <article>
            <div class="card-image-wrapper">
              <img src="../assets/food-dessert.jpg" alt="Margherita Pizza" loading="lazy">
              <div class="overlay">
                <span class="badge featured">17% OFF</span>
                <div class="rating"><i class="fas fa-star"></i> 4.8</div>
              </div>
            </div>
            <div class="card-content">
              <h3 class="card-title"><?
              // =$key['name'] ?></h3>
              <p class="card-description"><?
              // =$key['description'] ?></p>
            </div>
            <div class="card-footer">
              <div class="delivery-time">
                <i class="fa-regular fa-clock"></i> 30–40 min
              </div>
              <div class="delivery-fee">
                <i class="fa fa-bicycle"></i>₦<?
                // =$key['price'] ?>
              </div>
            </div>
            <div><button class="add-to-cart-btn"><i class="fas fa-plus"></i> Add</button></div>
          </article>
          <?php
          //  endforeach ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Reviews Section -->
  <section class="reviews-section">
    <div class="container">
      <h2>Customer Reviews</h2>

      <?php
      //  if (isset($review_success)): ?>
      <div class="alert success"><?
      // = htmlspecialchars($review_success) ?></div>
      <?php
    //  endif; ?>
      <?php
      //  if (isset($review_error)): ?>
      <div class="alert error"><?
      // = htmlspecialchars($review_error) ?></div>
      <?php
    //  endif; ?>

      <!-- Write a Review Form (Styled) -->
      <div class="review-form-box">
        <h3>Write a Review</h3>
        <form method="POST" class="review-form">
          <div class="rating-input">
            <label>Rating:</label>
            <?php
            //  for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" name="rating" value="<?
            // = $i ?>" id="star<?
            // = $i ?>" required>
            <label for="star<?
            // = $i ?>"><i class="fas fa-star"></i></label>
            <?php
          //  endfor; ?>
          </div>
          <textarea name="comment" rows="5" placeholder="Share your experience..." required></textarea>
          <button type="submit" name="submit_review" class="btn-primary">Submit Review</button>
        </form>
      </div>

      <!-- Reviews List -->
      <div class="reviews-list">
        <!-- Default / Sample Review -->
        <?php
        //  foreach ($restaurantReviews as $keys):
        // $cusId = $keys['customer_id'];
        //   $query = "SELECT 
        //       name
        //     FROM users
        //     WHERE id =  :id";

        //   $stmt = $pdo->prepare($query);
        //   $stmt->bindParam(':id', $cusId, PDO::PARAM_INT);
        //   $stmt->execute();

        //   $customerInfo = $stmt->fetch (PDO::FETCH_ASSOC);
          
          ?>
        <div class="review-item">
          <div class="review-header">
            <h4><?
            // =$keys['title'] ?></h4>
            <div class="review-rating">
              <i class="fas fa-star filled"></i>
              <i class="fas fa-star filled"></i>
              <i class="fas fa-star filled"></i>
              <i class="fas fa-star filled"></i>
              <i class="fas fa-star filled"></i>
              <span><?
              // =$keys['rating'] ?></span>
            </div>
          </div>
          <p><?
          // =$keys['comment'] ?></p>
          <strong><?
          // =$customerInfo['name'] ?></strong>
          <small><?
          // =$keys['visit_date'] ?></small>
        </div>
        <?php
        //  endforeach ?>

      </div>
    </div>
  </section>
</main>

<?php
 
//}else{?>

<main class="restaurant-detail-page">
  <div class=" empty-state" id="emptyState">
    <i class="fas fa-shopping-bag"></i>
    <h3>Invalid link</h3>
    <p>Restaurants will appear here when available.</p>
  </div>
</main>
<?php

//}

require_once 'layout/footer.php';

?>