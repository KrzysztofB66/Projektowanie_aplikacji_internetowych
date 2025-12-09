<?php
include 'includes/auth.php'; 
include 'db.php';

requireLogin(); 

$user_id = $user['id'];
$game_id = (int)($_POST['game_id'] ?? 0);

if ($game_id <= 0) {
    header("Location: index.php");
    exit;
}

// sprawdź, czy już jest w ulubionych
$stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND game_id = ?");
$stmt->bind_param("ii", $user_id, $game_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND game_id = ?");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
} else {
    $stmt = $conn->prepare("INSERT INTO favorites (user_id, game_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $game_id);
    $stmt->execute();
}

header("Location: game.php?id=" . $game_id);
exit;
?>