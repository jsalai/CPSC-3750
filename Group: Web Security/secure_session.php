<?php
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_only_cookies', 1);

session_start();

// Regenerate session ID every 15 minutes
if (!isset($_SESSION['last_activity']) || time() - $_SESSION['last_activity'] > 900) {
    session_regenerate_id(true);
    $_SESSION['last_activity'] = time();
}
