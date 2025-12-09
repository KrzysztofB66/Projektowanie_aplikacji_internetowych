<?php
include 'session.php';

$provider = $_GET['provider'] ?? '';
$remember = $_GET['remember'] ?? 0;
$_SESSION['remember_social'] = $remember;

if ($provider === 'github') {
    $_SESSION['oauth_provider'] = 'github';
    $client_id = 'Ov23lit0KP6s47LLtQWM';
    $redirect_uri = 'http://localhost/Projektowanie_aplikacji_internetowych-1/includes/oauth_callback.php';
    $url = "https://github.com/login/oauth/authorize?client_id=$client_id&redirect_uri=$redirect_uri&scope=user:email";
    header("Location: $url");
    exit;
}

if ($provider === 'microsoft') {
    $_SESSION['oauth_provider'] = 'microsoft';
    $client_id = 'aacfc5a6-8be6-4b0b-81d7-f2e739340ef8';
    $redirect_uri = 'http://localhost/Projektowanie_aplikacji_internetowych-1/includes/oauth_callback.php';
    $url = "https://login.microsoftonline.com/common/oauth2/v2.0/authorize?client_id=$client_id&response_type=code&redirect_uri=".urlencode($redirect_uri)."&response_mode=query&scope=User.Read";
    header("Location: $url");
    exit;
}

die('Nieznany provider');
?>