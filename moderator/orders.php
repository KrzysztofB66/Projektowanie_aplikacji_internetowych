<?php
include '../db.php';
include '../includes/auth.php'; 
requireLogin();

if ($user['role'] !== 'moderator') {
    die("Brak dostępu. Tylko moderator ma dostęp do tej strony.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
}

// pobierz wszystkie zamówienia z danymi użytkowników
$result = $conn->query("
    SELECT o.*, u.username, u.email 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");

// grupowanie zamówień według statusu
$statuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
$orders_by_status = [];
while ($row = $result->fetch_assoc()) {
    $orders_by_status[$row['status']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie zamówieniami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2>Zarządzanie zamówieniami</h2>

    <?php foreach ($statuses as $status): ?>
        <h4 class="mt-4 text-capitalize"><?= $status ?></h4>
        <?php if (empty($orders_by_status[$status])): ?>
            <p>Brak zamówień w tym statusie.</p>
        <?php else: ?>
            <table class="table table-dark table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Użytkownik</th>
                        <th>Email</th>
                        <th>Adres</th>
                        <th>Status</th>
                        <th>Akcja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders_by_status[$status] as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['shipping_address']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="status" class="form-select form-select-sm me-2">
                                        <?php foreach ($statuses as $s): ?>
                                            <option value="<?= $s ?>" <?= $row['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-primary btn-sm">Zapisz</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endforeach; ?>
</div>


</body>
<?php include '../includes/footer.php'; ?>
</html>