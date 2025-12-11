<?php

// ========================================
// 1. SESSION CONFIGURATION
// ========================================

// Use only cookies and enforce strict mode for better security
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

// Configure cookie parameters
session_set_cookie_params([
    'lifetime' => 86400 * 7, // Set session cookie lifetime to 1 week (adjust as needed)
    'domain' => 'localhost',
    'path' => '/',
    'secure' => true, // Ensure secure is true in production with HTTPS
    'httponly' => true // Prevent client-side JS access
]);

session_start();

// Define the regeneration interval: 24 hours in seconds
$daily_interval = 86400; // 60 * 60 * 24

// ========================================
// 2. SESSION REGENERATION LOGIC
// ========================================

// Check if the session needs regeneration (once per day)
if (!isset($_SESSION['last_regeneration']) || (time() - $_SESSION['last_regeneration']) >= $daily_interval) {
    
    // Check if a user is logged in
    if (isset($_SESSION['userId'])) {
        // Logged-in regeneration (regenerate ID and link it to user)
        regenerateSessionIdLoggedIn(); 
    } else {
        // Anonymous user regeneration (standard ID regeneration)
        regenerateSessionId(); 
    }
}

// ========================================
// 3. REGENERATION FUNCTIONS
// ========================================

/**
 * Regenerates the session ID and links it to the logged-in user ID.
 * Should be used when $_SESSION['userId'] is set.
 */
function regenerateSessionIdLoggedIn(): void {
    // Regenerate the ID and delete the old session file
    session_regenerate_id(true);

    // Create a new, stronger, user-linked session ID
    $newSessionId = session_create_id();
    $userId = $_SESSION['userId'];
    $sessionId = $newSessionId . '-' . $userId;
    
    // Set the new session ID
    session_id($sessionId);

    // Update the last regeneration time
    $_SESSION['last_regeneration'] = time();
}

/**
 * Regenerates the session ID for anonymous users.
 * Should be used when $_SESSION['userId'] is NOT set.
 */
function regenerateSessionId(): void {
    // Regenerate the ID and delete the old session file
    session_regenerate_id(true);
    
    // Update the last regeneration time
    $_SESSION['last_regeneration'] = time();
}

// ========================================
// 4. USAGE EXAMPLE (For Testing)
// ========================================

// Example of how to set a user ID upon successful login
/*
if (/* user authentication successful * /) {
    $_SESSION['userId'] = 123; 
    // Trigger immediate regeneration upon login for maximum security
    regenerateSessionIdLoggedIn(); 
}
*/

// echo "Current Session ID: " . session_id() . "<br>";
// echo "Last Regeneration: " . date('Y-m-d H:i:s', $_SESSION['last_regeneration']) . "<br>";