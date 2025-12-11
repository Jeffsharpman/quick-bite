<?php
$title = 'QuickBite - Unauthorized Access';
// require_once 'layout/header.php'; 
?>

<link rel="stylesheet" href="./assets/global.css">
<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <div class="unauthorized-container">
      <div class="page-header">
        <i class="fas fa-lock fa-3x" style="color: hsl(var(--primary)); margin-bottom: 1rem;"></i>
        <h1>🔒 Access Denied</h1>
        <p>You do not have the required **permissions** to view this page.</p>
      </div>

      <div class="error-details">
        <h3>Need Assistance?</h3>
        <p>If you believe this is an error, please contact your restaurant **administrator** or **owner**.</p>
        
        <div class="actions">
          <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Go to Dashboard
          </a>
          <a href="logout.php" class="logout-link">
             Logout
          </a>
        </div>
      </div>
    </div>
  </main>
</div> 

<style>
/* ========================================
   UNAUTHORIZED PAGE STYLES
   ======================================== */
.unauthorized-container {
    max-width: 600px;
    margin: 4rem auto;
    padding: 2rem;
    background: hsl(var(--card));
    border: 1px solid hsl(var(--border));
    border-radius: var(--radius);
    box-shadow: var(--shadow-card);
    text-align: center;
}

.unauthorized-container .page-header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.unauthorized-container .page-header p {
    color: hsl(var(--card-foreground));
    opacity: 0.8;
}

.error-details {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px dashed hsl(var(--border));
}

.error-details h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: hsl(var(--foreground));
    /* Override gradient for a standard heading */
    background: none;
    -webkit-background-clip: unset;
    background-clip: unset;
    color: hsl(var(--primary)); 
}

.error-details p {
    margin-bottom: 2rem;
    font-size: 1rem;
}

.actions {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    align-items: center;
}

.back-button {
    display: inline-flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    background: var(--gradient-primary);
    color: hsl(var(--foreground));
    border-radius: 0.5rem;
    font-weight: 600;
    transition: box-shadow 0.3s ease;
}

.back-btn:hover {
    box-shadow: 0 0 15px hsl(var(--primary) / 0.6);
}

.back-btn i {
    margin-right: 0.5rem;
}

.logout-link {
    color: hsl(var(--muted-foreground, #999));
    font-size: 0.9rem;
    padding: 0.5rem;
}

.logout-link:hover {
    color: hsl(var(--primary));
}
</style>

<?php 
// require_once 'layout/footer.php'; ?>