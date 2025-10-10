<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$game_id = (int)$_POST['game_id'];

// sprawdź, czy już jest w ulubionych
$stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND game_id = ?");
$stmt->bind_param("ii", $user_id, $game_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // usuń z ulubionych
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND game_id = ?");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
} else {
    // dodaj do ulubionych
    $stmt = $conn->prepare("INSERT INTO favorites (user_id, game_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
}

header("Location: game.php?id=" . $game_id);
exit;
