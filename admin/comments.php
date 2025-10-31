<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'moderator')) {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko moderator lub admin ma dostęp do tej strony.</div>");
}

// Akcje (zatwierdź / usuń)
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE comments SET status = 'approved' WHERE id = $id");
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM comments WHERE id = $id");
}

// Pobranie wszystkich komentarzy
$result = $conn->query("
    SELECT c.id, c.content, c.status, c.created_at, g.title AS game_title, u.username 
    FROM comments c
    JOIN games g ON c.game_id = g.id
    JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
");
?>
<div class="container mt-5">
    <h2 class="text-info mb-4">💬 Moderacja komentarzy</h2>

    <table class="table table-dark table-bordered align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Użytkownik</th>
                <th>Gra</th>
                <th>Treść</th>
                <th>Status</th>
                <th>Data</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($c = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td>@<?= htmlspecialchars($c['username']) ?></td>
                    <td><?= htmlspecialchars($c['game_title']) ?></td>
                    <td><?= htmlspecialchars($c['content']) ?></td>
                    <td>
                        <?php if ($c['status'] === 'approved'): ?>
                            <span class="badge bg-success">zatwierdzony</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">oczekuje</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $c['created_at'] ?></td>
                    <td>
                        <?php if ($c['status'] === 'pending'): ?>
                            <a href="?approve=<?= $c['id'] ?>" class="btn btn-sm btn-success">Zatwierdź</a>
                        <?php endif; ?>
                        <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć?')">Usuń</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
