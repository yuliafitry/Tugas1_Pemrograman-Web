<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    header("Location: /biodata-web2/biodata-web/login.php");
    exit;
}
?>