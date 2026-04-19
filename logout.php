<?php
// Sugdan ang session para naay ma-access nga session data
session_start();

// Paphason ang tanang session variables
$_SESSION = array();

// Kung gusto nimo i-delete gyud pati ang session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// I-destroy ang tibuok session sa server
session_destroy();

// I-redirect ang user balik sa USER LOGIN page
header("Location: user_login.php?logout=success");
exit();
?>