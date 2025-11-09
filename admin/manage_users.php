<?php
// --- Safe paths ---
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include_once ROOT_PATH . '/includes/header.php';
include_once ROOT_PATH . '/db.php';

// --- Access control ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger shadow-sm'>Brak dostępu! Tylko administrator ma uprawnienia do tej sekcji.</div>
          </div>";
    include_once ROOT_PATH . '/includes/footer.php';
    exit;
}

// --- Handle Add User ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (!empty($username) && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $username, $hashed, $role);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit;
}

// --- Handle Delete User ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id !== $_SESSION['user_id']) { // prevent self-delete
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
    header("Location: manage_users.php");
    exit;
}

// --- Handle Edit User ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $id = intval($_POST['id']);
    $username = trim($_POST['username']);
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username = ?, role = ?, password_hash = ? WHERE id = ?");
        $stmt->bind_param('sssi', $username, $role, $hashed, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
        $stmt->bind_param('ssi', $username, $role, $id);
    }

    $stmt->execute();
    header("Location: manage_users.php");
    exit;
}

// --- Fetch all users ---
$users = $conn->query("SELECT id, username, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie użytkownikami — Portal o grach</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center text-info mb-4">Zarządzanie użytkownikami</h1>

    <!-- ADD USER FORM -->
    <div class="card bg-dark text-light shadow p-4 mb-4">
        <h4 class="text-info mb-3">Dodaj nowego użytkownika</h4>
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="username" class="form-control" placeholder="Nazwa użytkownika" required>
            </div>
            <div class="col-md-4">
                <input type="password" name="password" class="form-control" placeholder="Hasło" required>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="user">Użytkownik</option>
                    <option value="moderator">Moderator</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" name="add_user" class="btn btn-primary w-100">Dodaj</button>
            </div>
        </form>
    </div>

    <!-- USER LIST -->
    <div class="card bg-dark text-light shadow p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead class="text-info">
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
                                        <button class="btn btn-sm btn-info me-2" data-bs-toggle="modal" data-bs-target="#editModal<?= $u['id'] ?>">Edytuj</button>
                                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Czy na pewno chcesz usunąć użytkownika?')">Usuń</a>
                                    <?php else: ?>
                                        <span class="text-muted">Brak akcji</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-light">
                                        <div class="modal-header border-info">
                                            <h5 class="modal-title text-info">Edytuj użytkownika</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Nazwa użytkownika</label>
                                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($u['username']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Rola</label>
                                                    <select name="role" class="form-select">
                                                        <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>Użytkownik</option>
                                                        <option value="moderator" <?= $u['role'] === 'moderator' ? 'selected' : '' ?>>Moderator</option>
                                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nowe hasło (opcjonalnie)</label>
                                                    <input type="password" name="password" class="form-control" placeholder="Zmień hasło">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-info">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                                                <button type="submit" name="edit_user" class="btn btn-primary">Zapisz zmiany</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Brak użytkowników w bazie</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>
