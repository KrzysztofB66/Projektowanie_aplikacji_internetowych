<?php
include 'includes/header.php';
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// pobierz adres użytkownika
$stmt = $conn->prepare("SELECT street, house_number, city, postal_code, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || empty($user['street']) || empty($user['house_number']) || empty($user['city']) || empty($user['postal_code'])) {
    die("Brak pełnego adresu w profilu użytkownika. Uzupełnij go w ustawieniach profilu.");
}

// zbuduj adres w formie tekstowej
$address = "{$user['street']} {$user['house_number']}, {$user['postal_code']} {$user['city']}, tel: {$user['phone']}";

// pobierz elementy koszyka wraz z cenami
$sql = "SELECT c.game_id, c.quantity, g.price 
        FROM cart_items c
        JOIN games g ON c.game_id = g.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$items = $stmt->get_result();

if ($items->num_rows === 0) {
    die("Koszyk jest pusty.");
}

$conn->begin_transaction();

try {
    // utwórz zamówienie z total=0 na początek
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, shipping_address) VALUES (?, ?, ?)");
    $total = 0;
    $stmt->bind_param("ids", $user_id, $total, $address);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // dodaj pozycje do order_items i policz całkowitą cenę
    while ($item = $items->fetch_assoc()) {
        $game_id = $item['game_id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $total += $price * $quantity;

        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, game_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $game_id, $quantity, $price);
        $stmt2->execute();
    }

    // zaktualizuj łączną cenę zamówienia
    $stmt = $conn->prepare("UPDATE orders SET total = ? WHERE id = ?");
    $stmt->bind_param("di", $total, $order_id);
    $stmt->execute();

    // wyczyść koszyk
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $conn->commit();

    header("Location: orders.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Błąd przy składaniu zamówienia: " . $e->getMessage());
}
?>
