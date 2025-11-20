<?php
 session_start();
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include_once ROOT_PATH . '/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>Brak dostępu! Tylko administrator ma uprawnienia do tej sekcji.</div>
         </div>");
}

if (!isset($_GET['id'])) die("Brak ID użytkownika!");
$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) die("Nie znaleziono użytkownika!");

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';

    if (!empty($username)) {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, role = ?, password_hash = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $role, $hashed, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $role, $id);
        }
        $stmt->execute();
        $stmt->close();
        $message = "Dane użytkownika zostały zaktualizowane!";
        $user['username'] = $username;
        $user['role'] = $role;
    } else {
        $message = "Nazwa użytkownika nie może być pusta!";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel Moderatora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-3">Edytuj użytkownika</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Nazwa użytkownika</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rola</label>
            <select name="role" class="form-select">
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Użytkownik</option>
                <option value="moderator" <?= $user['role'] === 'moderator' ? 'selected' : '' ?>>Moderator</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nowe hasło (opcjonalnie)</label>
            <input type="password" name="password" class="form-control" placeholder="Zmień hasło">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
        <a href="manage_users.php" class="btn btn-secondary">Powrót</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

