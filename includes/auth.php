<?php
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
include 'session.php';
include_once ROOT_PATH . '/db.php';    
include 'token.php';

$user = null;

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}


if (!$user && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $user = getUserByToken($conn, $token);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['color_preset'] = $user['color_preset'];
    }



function requireLogin() {
    global $user;
    if (!$user) {
        header("Location: login.php");
        exit;
    }
}

?>
