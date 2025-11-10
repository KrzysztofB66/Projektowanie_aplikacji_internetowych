<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko administrator może tu wejść.</div>");
}


?>



<div class="container mt-5">
    <h2 class="mb-4 text-center">Panel Moderatora</h2>

    <!-- Nawigacja administratora -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="comments.php" class="btn btn-info">Moderacja komentarzy</a>
        <a href="orders.php" class="btn btn-info">Zarządzaj zamówieniami</a>
    </div>

    

<?php include '../includes/footer.php'; ?>
</body>
</html>

