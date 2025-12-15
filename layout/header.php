<?php 
require_once 'includes/config_session.php';
require_once 'includes/db.php'; 
require_once 'includes/functions.php'; 

if (!isLoggedIn()) { 
    redirect('login.php'); 
}

if (isAdmin()) {
    redirect('unauthorized.php');
}

if (!isset($_SESSION['restaurantId'])) {
    redirect('index.php');
}



$restaurantId = (int)$_SESSION['restaurantId'];
$userId = (int)$_SESSION['userId'];
$cartData = calculateCartTotals();
$cartCount = $cartData['count'] ?? 0;
$websiteName = 'QuickBites';
$websiteLogoPath = 'assets/img/logo.png'; // fallback

// === Get Restaurant Name ===
try {
    $stmt = $pdo->prepare("SELECT name, cover_image FROM restaurants WHERE id = ? LIMIT 1");
    $stmt->execute([$restaurantId]);
    $resultRest = $stmt->fetch(PDO::FETCH_ASSOC);
    $restaurantName = $resultRest['name'] ?? 'Restaurant';
} catch (Exception $e) {
    error_log("Header restaurant fetch error: " . $e->getMessage());
    $restaurantName = 'Restaurant';
}

// === Get Default Address + Branch ===
$addInfo = null;
$address_id = $restaurant_id = $branch_id = $delivery_address = $branchName = null;

try {
    $stmt = $pdo->prepare("SELECT * FROM addresses WHERE user_id = ? AND is_default = 1 LIMIT 1");
    $stmt->execute([$userId]);
    $addInfo = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($addInfo) {
        $address_id = (int)$addInfo['id'];
        $delivery_address = $addInfo['street'];
        $customerStreet = $addInfo['street'];
        $customerCity = $addInfo['city'];
        $customerState = $addInfo['state'];
        $customerCountry = $addInfo['country'] ?? 'Nigeria';

        $nearestBranch = getBestBranchForCustomer($customerStreet, $customerCity, $customerState, $customerCountry);
        
        if ($nearestBranch && !empty($nearestBranch['id'])) {
            $branch_id = (int)$nearestBranch['id'];

            $stmt2 = $pdo->prepare("SELECT branch_name FROM branches WHERE id = ? LIMIT 1");
            $stmt2->execute([$branch_id]);
            $branchResult = $stmt2->fetch(PDO::FETCH_ASSOC);
            $branchName = $branchResult['branch_name'] ?? 'Main Branch';
        }
    }
} catch (Exception $e) {
    error_log("Header address/branch error: " . $e->getMessage());
}

// === Site Name & Logo from DB ===
try {
    $settings = getSiteSettings(['restaurant_name', 'site_logo']);
    $websiteName = $settings['restaurant_name'] ?? $websiteName;
    
    if (!empty($settings['site_logo'])) {
        $websiteLogoPath = 'uploads/site/' . $settings['site_logo'];
    }
} catch (Exception $e) {
    error_log("Site settings error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title ?? 'QuickBites') ?></title>
    <link rel="icon" href="<?=$websiteLogoPath ?>" type="image/x-icon">
   <!-- global -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="assets/global.css" />
  <link rel="stylesheet" href="assets/header.css" />
  <link rel="stylesheet" href="assets/footer.css" />
  <link rel="stylesheet" href="assets/index.css" />
  <link rel="stylesheet" href="assets/view-restaurant.css" />
  <link rel="stylesheet" href="assets/branch.css" />
  <link rel="stylesheet" href="assets/add.css" />
  <link rel="stylesheet" href="assets/checkout.css">
  <link rel="stylesheet" href="assets/address.css">
  <link rel="stylesheet" href="assets/cart.css" />
  <link rel="stylesheet" href="assets/others.css" />
  <link rel="stylesheet" href="assets/profile.css" />
  <link rel="stylesheet" href="assets/payment.css" />
  <link rel="stylesheet" href="assets/review.css" />
  <link rel="stylesheet" href="assets/track-orders.css" />
</head>
<body>
    <header class="site-logo">
        <div class="logo-container">
            <a href="index.php" class="logo-section">
                <img class="logo-icon" src="<?= htmlspecialchars($websiteLogoPath) ?>" alt="<?= htmlspecialchars($websiteName) ?>">
                <div>
                    <h1><?= htmlspecialchars($websiteName) ?></h1>
                </div>
            </a>
        </div>
    </header>

    <div class="browse-container">
        <a href="clear-restaurant.php" class="browse-btn">
            <i class="fa fa-utensils"></i> Browse Restaurants
        </a>
    </div>

    <!-- Your existing JS for hide/show header -->
    <script>
    const logo = document.querySelector('.site-logo');
    const browse = document.querySelector('.browse-container');
    const elements = [logo, browse];
    
    let inactivityTimeout;
    const inactivityDelay = 5000; // 5 seconds of inactivity


    document.addEventListener("DOMContentLoaded", function () {
        const browseBtn = document.querySelector('a.browse-btn');

        if (browseBtn) {
            browseBtn.addEventListener("click", function (e) {
                e.preventDefault(); // Stop the link from going immediately

                // Beautiful confirmation dialog
                const confirmed = confirm(
                    "Your cart will be cleared when you browse other restaurants.\n\nAre you sure you want to continue?"
                );

                if (confirmed) {
                    // User clicked "OK" → go to the page and clear cart
                    window.location.href = this.href;
                }
                // If user clicks "Cancel" → do nothing, stay on page
            });
        }
    });

    function showElements() {
      elements.forEach(el => el.classList.remove('hidden'));
      resetInactivityTimer();
    }

    function hideElements() {
      elements.forEach(el => el.classList.add('hidden'));
    }

    function resetInactivityTimer() {
      clearTimeout(inactivityTimeout);
      inactivityTimeout = setTimeout(hideElements, inactivityDelay);
    }

    // Event listeners for activity
    ['mousemove', 'keydown', 'touchstart'].forEach(event => {
      document.addEventListener(event, showElements);
    });

    // Separate scroll listener
    window.addEventListener('scroll', showElements);

    // Initial show
    showElements();
  </script>
</body>
</html>
