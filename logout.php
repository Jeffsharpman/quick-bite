<?php
require_once 'includes/config_session.php';

// Destroy everything
session_unset();
session_destroy();

// Clear cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Logging Out...</title>
  <link rel="stylesheet" href="assets/global.css">
  <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>
  <div style="text-align:center; padding:6rem; background:hsl(var(--card)); max-width:500px; margin:5% auto; border-radius:16px;">
    <h1>See You Soon!</h1>
    <p>You have been logged out successfully.</p>
    <p>Redirecting to login page in 2 seconds...</p>
    <a href="login.php" class="btn-primary">Go to Login Now</a>
  </div>
</body>
</html>