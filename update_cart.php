<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'], $_POST['action'])) {
    $cart_id = (int)$_POST['cart_id'];
    $action = $_POST['action'];

    switch ($action) {
        case 'increase':
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?");
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            break;

        case 'decrease':
            // zmniejsz tylko jeśli > 1
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = GREATEST(quantity - 1, 1) WHERE id = ?");
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            break;

        case 'remove':
            $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ?");
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            break;
    }
}

header("Location: cart.php");
exit;
?>
