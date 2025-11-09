<?php
include '../db.php';
include '../includes/header.php';

// --- Sprawdzenie uprawnień ---
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'moderator'])) {
    echo "<div class='container mt-5 text-warning'>Brak dostępu! Tylko moderator lub admin ma dostęp do tej strony.</div>";
    include '../includes/footer.php';
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// --- Obsługa akcji ---
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE comments SET status = 'approved' WHERE id = $id");
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE comments SET status = 'rejected' WHERE id = $id");
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM comments WHERE id = $id");
}

// --- Filtr kategorii moderatora ---
$category_filter = '';
if ($role === 'moderator') {
    $cat_result = $conn->query("SELECT id FROM categories WHERE moderator_id = $user_id");
    $category_ids = [];
    while ($row = $cat_result->fetch_assoc()) {
        $category_ids[] = $row['id'];
    }
    if (!empty($category_ids)) {
        $ids_str = implode(',', $category_ids);
        $category_filter = "AND g.category_id IN ($ids_str)";
    } else {
        $category_filter = "AND 0"; // brak przypisanych kategorii
    }
}

// --- Paginacja ---
$per_page = 5;

// Pending
$page_pending = isset($_GET['page_pending']) ? max(1, (int)$_GET['page_pending']) : 1;
$offset_pending = ($page_pending-1)*$per_page;

// Done
$page_done = isset($_GET['page_done']) ? max(1, (int)$_GET['page_done']) : 1;
$offset_done = ($page_done-1)*$per_page;

// --- Komentarze oczekujące ---
$sql_pending = "SELECT c.id, c.content, c.status, c.created_at, g.title AS game_title, u.username
                FROM comments c
                JOIN games g ON c.game_id = g.id
                JOIN users u ON c.user_id = u.id
                WHERE c.status='pending' $category_filter
                ORDER BY c.created_at DESC
                LIMIT $per_page OFFSET $offset_pending";
$pending_comments = $conn->query($sql_pending);

$total_pending = $conn->query("SELECT COUNT(*) as total FROM comments c JOIN games g ON c.game_id=g.id WHERE c.status='pending' $category_filter")->fetch_assoc()['total'];
$total_pages_pending = ceil($total_pending/$per_page);

// --- Komentarze zatwierdzone / odrzucone ---
$sql_done = "SELECT c.id, c.content, c.status, c.created_at, g.title AS game_title, u.username
             FROM comments c
             JOIN games g ON c.game_id = g.id
             JOIN users u ON c.user_id = u.id
             WHERE c.status IN ('approved','rejected') $category_filter
             ORDER BY c.created_at DESC
             LIMIT $per_page OFFSET $offset_done";
$done_comments = $conn->query($sql_done);

$total_done = $conn->query("SELECT COUNT(*) as total FROM comments c JOIN games g ON c.game_id=g.id WHERE c.status IN ('approved','rejected') $category_filter")->fetch_assoc()['total'];
$total_pages_done = ceil($total_done/$per_page);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel administratora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 text-info">Komentarze oczekujące</h3>
    <div class="table-responsive">
        <table class="table table-dark table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>Użytkownik</th>
                    <th>Gra</th>
                    <th>Treść</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($pending_comments->num_rows === 0): ?>
                    <tr><td colspan="6" class="text-center">Brak komentarzy oczekujących.</td></tr>
                <?php else: ?>
                    <?php while ($c = $pending_comments->fetch_assoc()): ?>
                        <tr>
                            <td>@<?= htmlspecialchars($c['username']) ?></td>
                            <td><?= htmlspecialchars($c['game_title']) ?></td>
                            <td><?= nl2br(htmlspecialchars($c['content'])) ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $c['status'] ?></span></td>
                            <td><?= $c['created_at'] ?></td>
                            <td>
                                <a href="?approve=<?= $c['id'] ?>" class="btn btn-sm btn-success">Zatwierdź</a>
                                <a href="?reject=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Odrzuć</a>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć?')">Usuń</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginacja pending -->
    <?php if ($total_pages_pending > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i=1; $i<=$total_pages_pending; $i++): ?>
                    <li class="page-item <?= $i==$page_pending?'active':'' ?>">
                        <a class="page-link" href="?page_pending=<?= $i ?>&page_done=<?= $page_done ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<div class="container mt-5">
    <h3 class="mb-4">Komentarze zatwierdzone / odrzucone</h3>
    <div class="table-responsive">
        <table class="table table-dark table-bordered table-hover align-middle">
            <thead >
                <tr>
                    <th>Użytkownik</th>
                    <th>Gra</th>
                    <th>Treść</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($done_comments->num_rows === 0): ?>
                    <tr><td colspan="6" class="text-center">Brak komentarzy zatwierdzonych lub odrzuconych.</td></tr>
                <?php else: ?>
                    <?php while ($c = $done_comments->fetch_assoc()): ?>
                        <tr>
                            <td>@<?= htmlspecialchars($c['username']) ?></td>
                            <td><?= htmlspecialchars($c['game_title']) ?></td>
                            <td><?= nl2br(htmlspecialchars($c['content'])) ?></td>
                            <td>
                                <span class="badge <?= $c['status']=='approved'?'bg-success':'bg-danger' ?>">
                                    <?= $c['status'] ?>
                                </span>
                            </td>
                            <td><?= $c['created_at'] ?></td>
                            <td>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć?')">Usuń</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginacja done -->
    <?php if ($total_pages_done > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i=1; $i<=$total_pages_done; $i++): ?>
                    <li class="page-item <?= $i==$page_done?'active':'' ?>">
                        <a class="page-link btn btn-primary" href="?page_done=<?= $i ?>&page_pending=<?= $page_pending ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>
