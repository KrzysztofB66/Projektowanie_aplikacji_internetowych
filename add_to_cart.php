<?php
include 'includes/auth.php'; 

if (!$user) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$user_id = $user['id'];
$game_id = intval($_POST['game_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if ($game_id <= 0) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$check = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND game_id = ?");
$check->bind_param("ii", $user_id, $game_id);
$check->execute();
$result = $check->get_result();

if ($row = $result->fetch_assoc()) {
    // jeśli jest, zaktualizuj ilość
    $new_qty = $row['quantity'] + $quantity;
    $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $update->bind_param("ii", $new_qty, $row['id']);
    $update->execute();
} else {
    // jeśli nie, dodaj nowy rekord
    $insert = $conn->prepare("INSERT INTO cart_items (user_id, game_id, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $user_id, $game_id, $quantity);
    $insert->execute();
}


header("Location: " . ($_SERVER['HTTP_REFERER'] ?? BASE_URL . "/index.php"));
exit;

?>

