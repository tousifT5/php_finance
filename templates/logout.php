<?php
    session_start();
    $_SESSION = array();

    // Destroy the session
    session_destroy();

    // Redirect to the login page
    // Assuming login.php is in the same 'templates' directory
    header("Location: login.php");
    exit();
?>