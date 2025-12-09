<?php
include 'session.php';
include '../db.php';
include 'token.php';

$provider = $_SESSION['oauth_provider'] ?? '';
$remember = $_SESSION['remember_social'] ?? false;

$code = $_GET['code'] ?? '';
if (!$code) die("Brak kodu autoryzacji.");

if ($provider === 'github') {
    $client_id = 'Ov23lit0KP6s47LLtQWM';
    $client_secret = '8a83cf233fdb07d8d72ff4c6c7731c37e8cb5b27';
    $url = 'https://github.com/login/oauth/access_token';

    $data = [
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'code' => $code
    ];

    $opts = [
        'http' => [
            'method' => "POST",
            'header' => "Accept: application/json\r\nContent-Type: application/json\r\n",
            'content' => json_encode($data)
        ]
    ];
    $context = stream_context_create($opts);
    $result = file_get_contents($url, false, $context);
    $tokenData = json_decode($result, true);
    $access_token = $tokenData['access_token'];

    $userData = json_decode(file_get_contents("https://api.github.com/user", false, stream_context_create([
        'http' => ['header' => "User-Agent: PHP\r\nAuthorization: token $access_token"]
    ])), true);

    $emailData = json_decode(file_get_contents("https://api.github.com/user/emails", false, stream_context_create([
        'http' => ['header' => "User-Agent: PHP\r\nAuthorization: token $access_token"]
    ])), true);

    $email = $emailData[0]['email'] ?? $userData['login'] . '@github.com';
    $username = $userData['login'];

} elseif ($provider === 'microsoft') {
    $client_id = 'aacfc5a6-8be6-4b0b-81d7-f2e739340ef8';
    $client_secret = 'auI8Q~T5keUVglR~faWKFVj2RlpPeZr-oWCITc78';
    $redirect_uri = 'http://localhost/Projektowanie_aplikacji_internetowych-1/includes/oauth_callback.php';

    $token_url = "https://login.microsoftonline.com/common/oauth2/v2.0/token";
    $postFields = http_build_query([
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'code' => $code,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ]);

    $opts = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $postFields
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($token_url, false, $context);
    if (!$response) {
        die("Błąd połączenia z Microsoft Token Endpoint");
    }

    $tokenData = json_decode($response, true);
    if (!isset($tokenData['access_token'])) {
        die("Nie udało się pobrać tokena: ".json_encode($tokenData));
    }

    $access_token = $tokenData['access_token'];

    $userData = json_decode(file_get_contents("https://graph.microsoft.com/v1.0/me", false, stream_context_create([
        'http' => ['header' => "Authorization: Bearer $access_token\r\n"]
    ])), true);

    $email = $userData['mail'] ?? $userData['userPrincipalName'];
    $username = $userData['displayName'] ?? $userData['userPrincipalName'];
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, '')");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $user_id = $stmt->insert_id;
} else {
    $user_id = $user['id'];
}

$_SESSION['user_id'] = $user_id;
$_SESSION['username'] = $username;
$_SESSION['role'] = $user['role'] ?? 'user';
$_SESSION['color_preset'] = $user['color_preset'] ?? 'default';

if ($remember) {
    $token = generateToken();
    saveUserToken($conn, $user_id, $token);
    setcookie('remember_token', $token, time() + (86400*30), "/");
}

header("Location: ../index.php");
exit;
?>
