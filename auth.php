
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if administrator is logged in
function requireLogin() {

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {

        header("Location: login.php");
        exit;

    }

}

?>
