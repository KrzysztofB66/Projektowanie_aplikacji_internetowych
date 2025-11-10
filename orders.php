<?php
include 'includes/header.php';
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Pobieramy zamówienia wraz z danymi użytkownika
$sql = "SELECT o.*, u.username, u.email 
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<div class="container mt-5">
    <h2>Moje zamówienia</h2>

    <?php if ($orders->num_rows === 0): ?>
        <p>Nie masz jeszcze żadnych zamówień.</p>
    <?php else: ?>
        <table class="table table-dark table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nazwa użytkownika</th>
                    <th>Email</th>
                    <th>Adres</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($o = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['username']) ?></td>
                        <td><?= htmlspecialchars($o['email']) ?></td>
                        <td><?= htmlspecialchars($o['shipping_address']) ?></td>
                        <td><?= htmlspecialchars($o['status']) ?></td>
                        <td><?= $o['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
