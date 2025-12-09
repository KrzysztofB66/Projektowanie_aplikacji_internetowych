<?php
include_once '../db.php';
include_once '../includes/auth.php';
requireLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>Brak dostępu! Tylko administrator ma uprawnienia do tej sekcji.</div>
          </div>";
    include_once ROOT_PATH . '/includes/footer.php';
    exit;
}

if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

// dodawanie użytkownika
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $username, $hashed, $role);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_users.php");
    exit;
}

// usuwanie użytkownika
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_users.php");
    exit;
}

$users = $conn->query("SELECT id, username, role FROM users ORDER BY id ASC");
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
    <div class="card shadow p-4 mb-4">
        <h1 class="text-center mb-4">Zarządzanie użytkownikami</h1>
        
        <h4 class="mb-3">Dodaj nowego użytkownika</h4>
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <label >Nazwa użytkownika</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Hasło</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>Typ</label>
                <select name="role" class="form-select">
                    <option value="user">Użytkownik</option>
                    <option value="moderator">Moderator</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div class="col-md-1">
                <label></label>
                <button type="submit" name="add_user" class="btn btn-primary">Dodaj</button>
            </div>
        </form>
    </div>

    <!-- USER LIST -->
    <div class="card shadow p-4">
        <div class="table-responsive">
            <table class="table table-dark table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nazwa użytkownika</th>
                        <th>Rola</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users && $users->num_rows > 0): ?>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td>
                                    <?php
                                    $badgeClass = match ($u['role']) {
                                        'admin' => 'bg-danger',
                                        'moderator' => 'bg-warning text-dark',
                                        default => 'bg-secondary',
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                        <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-info me-2">Edytuj</a>
                                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Czy na pewno chcesz usunąć użytkownika?')">Usuń</a>
                                    <?php else: ?>
                                        <span class="text-muted">Brak akcji</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Brak użytkowników w bazie</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php include '../includes/footer.php'; ?>
</body>
</html>

