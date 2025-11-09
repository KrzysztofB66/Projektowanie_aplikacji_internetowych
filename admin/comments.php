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

// --- Ustal kategorię moderatora ---
$category_filter = '';
if ($role === 'moderator') {
    $cat_result = $conn->query("SELECT id FROM categories WHERE moderator_id = $user_id");
    $category_ids = [];
    while ($row = $cat_result->fetch_assoc()) {
        $category_ids[] = $row['id'];
    }
    if (!empty($category_ids)) {
        $ids_str = implode(',', $category_ids);
        $category_filter = "WHERE g.category_id IN ($ids_str)";
    } else {
        $category_filter = "WHERE 0"; // brak przypisanych kategorii
    }
}

// --- Paginacja ---
$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// --- Liczenie wszystkich komentarzy ---
$total_sql = "
    SELECT COUNT(*) AS total
    FROM comments c
    JOIN games g ON c.game_id = g.id
    " . ($category_filter ?: "");
$total_result = $conn->query($total_sql);
$total_comments = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_comments / $per_page);

// --- Pobranie komentarzy ---
$sql = "
    SELECT c.id, c.content, c.status, c.created_at, g.title AS game_title, u.username 
    FROM comments c
    JOIN games g ON c.game_id = g.id
    JOIN users u ON c.user_id = u.id
    " . ($category_filter ?: "") . "
    ORDER BY c.created_at DESC
    LIMIT $per_page OFFSET $offset
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zarządzaj slajderem</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-info mb-4">Moderacja komentarzy</h2>

    <?php if ($result->num_rows === 0): ?>
        <p class="text-muted">Brak komentarzy do wyświetlenia.</p>
    <?php else: ?>
        <div class="table-responsive">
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
                            <td><?= nl2br(htmlspecialchars($c['content'])) ?></td>
                            <td>
                                <?php if ($c['status'] === 'approved'): ?>
                                    <span class="badge bg-success">zatwierdzony</span>
                                <?php elseif ($c['status'] === 'rejected'): ?>
                                    <span class="badge bg-danger">odrzucony</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">oczekuje</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $c['created_at'] ?></td>
                            <td>
                                <?php if ($c['status'] === 'pending'): ?>
                                    <a href="?approve=<?= $c['id'] ?>" class="btn btn-sm btn-success">Zatwierdź</a>
                                    <a href="?reject=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Odrzuć</a>
                                <?php endif; ?>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć?')">Usuń</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- PAGINACJA -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center mt-4">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>