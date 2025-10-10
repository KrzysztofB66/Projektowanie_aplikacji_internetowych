<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand text-info fw-bold" href="index.php">🎮 Portal o grach</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a href="index.php" class="nav-link">Strona główna</a></li>
        <li class="nav-item"><a href="profile.php" class="nav-link">Profil</a></li>
      </ul>

      <ul class="navbar-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <span class="navbar-text me-3 text-info">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
          </li>

          <?php if ($_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
              <a href="admin/dashboard.php" class="nav-link text-warning">Panel admina</a>
            </li>
          <?php endif; ?>

          <li class="nav-item">
            <a href="logout.php" class="nav-link text-danger">Wyloguj</a>
          </li>
        <?php else: ?>
          <li class="nav-item"><a href="login.php" class="nav-link">Zaloguj</a></li>
          <li class="nav-item"><a href="register.php" class="nav-link">Rejestracja</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
