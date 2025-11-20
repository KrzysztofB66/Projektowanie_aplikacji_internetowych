<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id AS cart_id, g.id AS game_id, g.title, g.image, g.price, c.quantity 
        FROM cart_items c
        JOIN games g ON c.game_id = g.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$items = $stmt->get_result();

$total_price = 0;
$cart_items = [];
while ($row = $items->fetch_assoc()) {
    $row['row_total'] = $row['price'] * $row['quantity'];
    $total_price += $row['row_total'];
    $cart_items[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Koszyk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include 'includes/header.php'; ?> 
<div class="container mt-5">
    <h2>Twój koszyk</h2>

    <?php if (empty($cart_items)): ?>
        <p>Twój koszyk jest pusty.</p>
    <?php else: ?>
        <table class="table table-dark table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>Gra</th>
                    <th>Ilość</th>
                    <th>Cena</th>
                    <th>Akcja</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $row): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($row['image']) ?>" width="50">
                            <?= htmlspecialchars($row['title']) ?>
                        </td>
                        <td>
                            <form action="update_cart.php" method="POST" class="d-flex align-items-center gap-2">
                                <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                                <button type="submit" name="action" value="decrease" class="btn btn-sm btn-outline-secondary">-</button>
                                <span><?= $row['quantity'] ?></span>
                                <button type="submit" name="action" value="increase" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                        </td>
                        <td><?= number_format($row['row_total'], 2, ',', ' ') ?> zł</td>
                        <td>
                            <form action="update_cart.php" method="POST">
                                <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
                                <button type="submit" name="action" value="remove" class="btn btn-sm btn-danger">Usuń</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-end fw-bold">Łącznie:</td>
                    <td class="fw-bold"><?= number_format($total_price, 2, ',', ' ') ?> zł</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <form action="place_order.php" method="POST">
            <button type="submit" class="btn btn-primary">Złóż zamówienie</button>
        </form>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>

</body>
</html>
