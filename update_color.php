<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$color_preset = $_POST['color_preset'] ?? 'default';

$allowed = ['default', 'red', 'green', 'blue'];
if (!in_array($color_preset, $allowed)) {
    die("Nieprawidłowy motyw!");
}

// Aktualizuj w bazie
$sql = "UPDATE users SET color_preset = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $color_preset, $user_id);
$stmt->execute();

// Zaktualizuj sesję
$_SESSION['color_preset'] = $color_preset;

header("Location: profile.php");
exit;
?>

