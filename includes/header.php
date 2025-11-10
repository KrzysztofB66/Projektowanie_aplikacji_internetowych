<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');
}

include_once ROOT_PATH . '/db.php';

$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) AS total FROM cart_items WHERE user_id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $cart_count = $result['total'] ?? 0;
}

$colorPreset = $_SESSION['color_preset'] ?? 'default';

$pending_count = 0;
if (isset($_SESSION['user_id'], $_SESSION['role']) && in_array($_SESSION['role'], ['moderator', 'admin'])) {
    $user_id = $_SESSION['user_id'];

    if ($_SESSION['role'] === 'moderator') {
        $stmt = $conn->prepare("SELECT category_id FROM moderator_categories WHERE moderator_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $cat_ids = [];
        while ($r = $res->fetch_assoc()) {
            $cat_ids[] = $r['category_id'];
        }
        if (!empty($cat_ids)) {
            $in = implode(',', $cat_ids);
            $sql = "SELECT COUNT(*) as total 
                    FROM comments c 
                    JOIN games g ON c.game_id = g.id 
                    WHERE c.status = 'pending' AND g.category_id IN ($in)";
            $pending_count = $conn->query($sql)->fetch_assoc()['total'];
        }
    } elseif ($_SESSION['role'] === 'admin') {
        $sql = "SELECT COUNT(*) as total FROM comments WHERE status = 'pending'";
        $pending_count = $conn->query($sql)->fetch_assoc()['total'];
    }
}


$notifications_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT COUNT(*) AS unread FROM events WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $notifications_count = $stmt->get_result()->fetch_assoc()['unread'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Portal o grach</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="theme-<?= htmlspecialchars($colorPreset) ?>">

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">Portal o grach</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a href="<?= BASE_URL ?>/index.php" class="nav-link">Strona główna</a></li>
        <li class="nav-item"><a href="<?= BASE_URL ?>/profile.php" class="nav-link">Profil</a></li>
      </ul>

      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-link">
            <span class="navbar-text me-3"><?= htmlspecialchars($_SESSION['username']) ?></span>
          </li>

          <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
              <a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-link ">Panel admina</a>
            </li>
            <li class="nav-item">
              <a href="<?= BASE_URL ?>/admin/comments.php" class="nav-link ">
                Komentarze
                <?php if ($pending_count > 0): ?>
                  <span class="badge bg-danger rounded-circle position-absolute top-2  translate-middle">
                    <?= $pending_count ?>
                  </span>
                <?php endif; ?>
              </a>

            </li>

          <?php elseif ($_SESSION['role'] === 'moderator'): ?>
            <li class="nav-item position-relative">
              <a href="<?= BASE_URL ?>/moderator/dashboard.php" class="nav-link ">
                Panel moderatora
                <?php if ($pending_count > 0): ?>
                  <span class="badge bg-danger rounded-circle position-absolute top-1 start-100 translate-middle">
                    <?= $pending_count ?>
                  </span>
                <?php endif; ?>
              </a>
            </li>
            
          <?php endif; ?>

          <!--powiadomienia-->
          <li class="nav-item">
            <a href="<?= BASE_URL ?>/notifications.php" class="nav-link text-secondary position-relative">
              <i class="bi bi-bell"></i>
              <?php if ($notifications_count > 0): ?>
                <span class="badge bg-danger rounded-circle position-absolute top-1 start-100 translate-middle">
                  <?= $notifications_count ?>
                </span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link position-relative" href="<?= BASE_URL ?>/cart.php">
              Koszyk
              <?php if ($cart_count > 0): ?>
                <span class="position-absolute top-1 start-100 translate-middle badge rounded-circle bg-danger">
                  <?= $cart_count ?>
              </span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link position-relative" href="<?= BASE_URL ?>/orders.php">
              Moje zamówienia
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= BASE_URL ?>/logout.php" class="nav-link text-danger">Wyloguj</a>
          </li>

        <?php else: ?>
          <li class="nav-item"><a href="<?= BASE_URL ?>/login.php" class="nav-link">Zaloguj</a></li>
          <li class="nav-item"><a href="<?= BASE_URL ?>/register.php" class="nav-link">Rejestracja</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>


