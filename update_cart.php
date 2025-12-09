<?php
include 'includes/auth.php';  
include 'db.php';

if (!$user) {
    header("Location: login.php");
    exit;
}

$user_id = $user['id'];  

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'], $_POST['action'])) {
    $cart_id = (int)$_POST['cart_id'];
    $action = $_POST['action'];

    switch ($action) {
        case 'increase':
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();
            break;

        case 'decrease':
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = GREATEST(quantity - 1, 1) WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();
            break;

        case 'remove':
            $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();
            break;
    }
}

header("Location: cart.php");
exit;

