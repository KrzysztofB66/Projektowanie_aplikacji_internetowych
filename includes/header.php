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

?>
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
<<<<<<< HEAD
=======
        <li class="nav-item"><a href="<?= BASE_URL ?>/shop.PHP" class="nav-link">Sklep</a></li>
>>>>>>> 874223675e8d3439e23150bde07e9d290b7213f0
        <li class="nav-item"><a href="<?= BASE_URL ?>/profile.php" class="nav-link">Profil</a></li>
      </ul>

      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-link">
            <span class="navbar-text me-3"><?= htmlspecialchars($_SESSION['username']) ?></span>
          </li>

         <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'moderator'): ?>
            <li class="nav-item"><a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-link text-warning">Panel admina</a></li>
            <li class="nav-item"><a href="<?= BASE_URL ?>/admin/comments.php" class="nav-link text-warning">Komentarze</a></li>
          <?php endif; ?>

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

