<?php
include '../db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko administrator może tu wejść.</div>");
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
    <h2 class="mb-4 text-center">Panel Moderatora</h2>

    <!-- Nawigacja administratora -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="comments.php" class="btn btn-info">Moderacja komentarzy</a>
        <a href="orders.php" class="btn btn-info">Zarządzaj zamówieniami</a>
    </div>

    

<?php include '../includes/footer.php'; ?>
</body>
</html>

