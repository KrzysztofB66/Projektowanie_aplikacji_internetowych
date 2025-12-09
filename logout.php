<?php
include 'includes/session.php';
include 'db.php';
include 'includes/token.php';

if (isset($_COOKIE['remember_token'])) {
    clearUserToken($conn, $_COOKIE['remember_token']);
    setcookie('remember_token', '', time() - 3600, "/");
}

session_unset();
session_destroy();
header("Location: index.php");
exit;
?>