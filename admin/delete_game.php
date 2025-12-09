<?php
include '../db.php';
include '../includes/auth.php';

requireLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Brak uprawnień.");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM games WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
