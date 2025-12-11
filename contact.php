<?php
$title = 'QuickBite - Contact page';  
include 'layout/header.php'; 
if (isset($_SESSION['userId'])):

  $query = "SELECT *
  FROM restaurants;";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $restaurant = $stmt->fetch(PDO::FETCH_ASSOC);
?>

  <main class="container">
    <div class="page-hero">
      <h1>Get in Touch</h1>
      <p>We’re here for you 11 AM – 11 PM • 7 days a week</p>
    </div>

    <section class="grid-3">
          <div class="info-card">
            <i class="fa fa-phone fa-3x" style="color:hsl(var(--primary)); margin-bottom:1rem;"></i>
            <h3>Call Us</h3>
            <p style="font-size:1.4rem; font-weight:bold;"><?=$restaurant['phone_number'] ?></p>
            <small>Instant support</small>
          </div>

          <div class="info-card">
            <i class="fab fa-whatsapp fa-3x" style="color:#25D366; margin-bottom:1rem;"></i>
            <h3>WhatsApp</h3>
            <p style="font-size:1.4rem; font-weight:bold;"><?=$restaurant['phone_number'] ?></p>
            <a href="" target="_blank" class="btn-primary"
              style="background:#25D366; margin-top:1rem; display:inline-block;">
              Chat on WhatsApp
            </a>
          </div>

          <div class="info-card">
            <i class="fa fa-map-marker-alt fa-3x" style="color:hsl(var(--primary)); margin-bottom:1rem;"></i>
            <h3>Visit Us</h3>
            <p><?=$restaurant['address'] ?></p>
            <a href="https://maps.google.com/?q=123+Main+St,+Ikorodu,+Lagos" target="_blank" class="btn-primary"
              style="margin-top:1rem;">
              Open in Google Maps
            </a>
          </div>
    </section>

    <section style="margin-top:3rem; margin-bottom:6rem; border-radius:16px; overflow:hidden; box-shadow:var(--shadow);">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15858.756281781895!2d3.3308331!3d6.5828469!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8e23f15c7e7b%3A0x6d9f7e51c6b8f36d!2sLagos%2C%20Nigeria!5e0!3m2!1sen!2sng!4v1700000000000!5m2!1sen!2sng" 
        width="100%" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
      </iframe>
    </section>
  </main>

  <?php else:?>

  <!-- Main Content -->
<main class="container">
    <div class="page-hero">
      <h1>Get in Touch</h1>
      <p>We’re here for you 11 AM – 11 PM • 7 days a week</p>
    </div>

    <section class="grid-3">
      <div class="info-card">
        <i class="fa fa-phone fa-3x" style="color:hsl(var(--primary)); margin-bottom:1rem;"></i>
        <h3>Call Us</h3>
        <p style="font-size:1.4rem; font-weight:bold;">08012345678</p>
        <small>Instant support</small>
      </div>

      <div class="info-card">
        <i class="fab fa-whatsapp fa-3x" style="color:#25D366; margin-bottom:1rem;"></i>
        <h3>WhatsApp</h3>
        <p style="font-size:1.4rem; font-weight:bold;">08012345678</p>
        <a href="" target="_blank" class="btn-primary"
          style="background:#25D366; margin-top:1rem; display:inline-block;">
          Chat on WhatsApp
        </a>
      </div>

      <div class="info-card">
    <i class="fa fa-map-marker-alt fa-3x" style="color:hsl(var(--primary)); margin-bottom:1rem;"></i>
    <h3>Visit Us</h3>
    <p>123 Main St, Lagos</p> 
    <a href="https://maps.google.com/?q=123+Main+St,+Ikorodu,+Lagos" target="_blank" class="btn-primary"
      style="margin-top:1rem;">
      Open in Google Maps
    </a>
  </section>

<section style="margin-top:3rem; margin-bottom:6rem; border-radius:16px; overflow:hidden; box-shadow:var(--shadow);">
 <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15858.756281781895!2d3.3308331!3d6.5828469!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8e23f15c7e7b%3A0x6d9f7e51c6b8f36d!2sLagos%2C%20Nigeria!5e0!3m2!1sen!2sng!4v1700000000000!5m2!1sen!2sng" 
  width="100%" 
  height="400" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy">
</iframe>
  </section>
  </main>

<?php
endif;

include 'layout/footer.php'; ?>
