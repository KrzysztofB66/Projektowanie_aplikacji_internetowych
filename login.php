<?php
include_once 'includes/session.php';
include 'db.php';
include_once 'includes/token.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['color_preset'] = $user['color_preset'];

        if ($remember) {
            $token = generateToken();
            saveUserToken($conn, $user['id'], $token);
            setcookie('remember_token', $token, time() + (86400 * 30), "/");
        }

        header("Location: index.php");
        exit;
    } else {
        $message = "Nieprawidłowy login lub hasło!";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<?php $color_preset = $_SESSION['color_preset'] ?? 'default'; ?>
<body class="theme-<?= htmlspecialchars($color_preset) ?>">
<?php include 'includes/header.php'; ?>

<div class="login-container">
    <div class="login-image"></div>
    <div class="login-form">
        <h2 class="text-center mb-4">Logowanie</h2>

        <?php if ($message): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nazwa użytkownika:</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Hasło:</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Zapamiętaj mnie</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Zaloguj</button>
        </form>

        <div class="text-center mt-3">
            <a href="includes/oauth_redirect.php?provider=github" class="btn btn-primary w-100 mb-2"
               onclick="this.href='includes/oauth_redirect.php?provider=github&remember='+document.getElementById('remember').checked">
               Zaloguj przez GitHub
            </a>
            <a href="includes/oauth_redirect.php?provider=microsoft" class="btn btn-primary w-100 mb-2"
               onclick="this.href='includes/oauth_redirect.php?provider=microsoft&remember='+document.getElementById('remember').checked">
               Zaloguj przez Microsoft
            </a>
        </div>

        <div class="text-center mt-3">
            Nie masz konta? <a href="register.php" class="text-info">Zarejestruj się</a>
        </div>
    </div>
</div>

</body>
</html>
<?php include 'includes/footer.php'; ?>
