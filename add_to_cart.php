<?php
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include ROOT_PATH . '/includes/header.php';
include ROOT_PATH . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$game_id = intval($_POST['game_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if ($game_id <= 0) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// czy produkt już jest w koszyku
$check = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND game_id = ?");
$check->bind_param("ii", $user_id, $game_id);
$check->execute();
$result = $check->get_result();

if ($row = $result->fetch_assoc()) {
    // jeśli tak zaktualizuj ilość
    $new_qty = $row['quantity'] + $quantity;
    $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $update->bind_param("ii", $new_qty, $row['id']);
    $update->execute();
} else {
    $insert = $conn->prepare("INSERT INTO cart_items (user_id, game_id, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $user_id, $game_id, $quantity);
    $insert->execute();
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>

