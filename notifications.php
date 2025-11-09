<?php
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include ROOT_PATH . '/includes/header.php';
include ROOT_PATH . '/db.php';

// --- Sprawdzenie logowania ---
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Oznacz wszystkie jako przeczytane ---
if (isset($_GET['mark_read']) && $_GET['mark_read'] === '1') {
    $conn->query("UPDATE events SET is_read = 1 WHERE user_id = $user_id AND is_read = 0");
    header("Location: " . BASE_URL . "/notifications.php");
    exit;
}

// --- Pobranie powiadomień użytkownika ---
$stmt = $conn->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Powiadomienia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-bell"></i> Powiadomienia</h3>
        <a href="?mark_read=1" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-check2-all"></i> Oznacz wszystkie jako przeczytane
        </a>
    </div>

    <?php if ($notifications->num_rows === 0): ?>
        <div class="alert alert-info text-center">Brak powiadomień.</div>
    <?php else: ?>
        <ul class="list-group shadow-sm">
            <?php while ($n = $notifications->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between align-items-start
                    <?= $n['is_read'] ? '' : 'list-group-item-warning' ?>">
                    <div>
                        <strong><?= htmlspecialchars($n['message']) ?></strong><br>
                        <small class="text-muted"><?= $n['created_at'] ?></small>
                    </div>
                    <?php if (!$n['is_read']): ?>
                        <span class="badge bg-danger rounded-pill">Nowe</span>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>
