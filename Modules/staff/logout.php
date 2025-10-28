<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Optional: delete remember-me cookie if used
if (isset($_COOKIE['user_token'])) {
    setcookie('user_token', '', time() - 3600, '/');
}

// Redirect to login/home page
header("Location: ../../index.php");
exit;
