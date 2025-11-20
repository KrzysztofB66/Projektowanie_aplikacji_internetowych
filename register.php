
<?php
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Hasła nie są takie same!";
    } elseif (strlen($password) < 4) {
        $message = "Hasło musi mieć co najmniej 4 znaki.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Taki użytkownik już istnieje!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hash);
            if ($stmt->execute()) {
                $message = "Rejestracja zakończona sukcesem!";
            } else {
                $message = "Błąd podczas rejestracji.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
<div class="login-container">
    <div class="login-image"></div>
    

    <?php if ($message): ?>
        <div class="alert alert-warning text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <div class="login-form">
    <h2 class="text-center mb-4">Rejestracja użytkownika</h2>
    <form method="POST" class="mx-auto" style="max-width:400px;">
        <div class="mb-3">
            <label class="form-label">Nazwa użytkownika:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Hasło:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Powtórz hasło:</label>
            <input type="password" name="confirm" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Zarejestruj</button>
    </form>
    <div class="text-center mt-3">
        <a href="login.php" class="text-info">Zaloguj się</a>
    </div>
    </div>
    
</div>
</body>
</html>

<?php include 'includes/footer.php'; ?>