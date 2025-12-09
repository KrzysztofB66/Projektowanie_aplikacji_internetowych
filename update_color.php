<?php
include 'includes/auth.php';
include 'db.php';

if (!$user) {
    header("Location: login.php");
    exit;
}

$user_id = $user['id'];
$color_preset = $_POST['color_preset'] ?? 'default';

$allowed = ['default', 'red', 'green', 'blue'];
if (!in_array($color_preset, $allowed)) {
    die("Nieprawidłowy motyw!");
}


$sql = "UPDATE users SET color_preset = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $color_preset, $user_id);
$stmt->execute();


$user['color_preset'] = $color_preset;

header("Location: profile.php");
exit;
?>