<?php
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include_once ROOT_PATH . '/includes/header.php';
include_once ROOT_PATH . '/db.php';

// --- Sprawdzenie roli ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko moderator może tu wejść.</div>");
}

$moderator_id = $_SESSION['user_id'];

// --- Pobranie kategorii przypisanych do moderatora ---
$stmt = $conn->prepare("SELECT category_id FROM moderator_categories WHERE moderator_id = ?");
$stmt->bind_param("i", $moderator_id);
$stmt->execute();
$res = $stmt->get_result();
$cat_ids = [];
while ($r = $res->fetch_assoc()) {
    $cat_ids[] = $r['category_id'];
}

if (empty($cat_ids)) {
    echo "<div class='container mt-4'>Nie przypisano żadnych kategorii.</div>";
    include ROOT_PATH . '/includes/footer.php';
    exit;
}

// --- Paginacja ---
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$per_page = 10;
$offset = ($page-1)*$per_page;

// --- Przygotowanie IN(...) listy kategorii ---
$in = implode(',', $cat_ids);

// --- Pobranie komentarzy ---
$sql_comments = "SELECT c.id, c.content, c.status, c.created_at, u.username, g.title
                 FROM comments c
                 JOIN users u ON c.user_id = u.id
                 JOIN games g ON c.game_id = g.id
                 WHERE g.category_id IN ($in)
                 ORDER BY c.created_at DESC
                 LIMIT $per_page OFFSET $offset";
$comments = $conn->query($sql_comments);

// --- Całkowita liczba komentarzy ---
$sql_count = "SELECT COUNT(*) as total
              FROM comments c
              JOIN games g ON c.game_id = g.id
              WHERE g.category_id IN ($in)";
$total_comments = $conn->query($sql_count)->fetch_assoc()['total'];
$total_pages = ceil($total_comments / $per_page);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel Moderatora — Zarządzanie komentarzami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<div class="container mt-5">
  <h3 class="mb-4">Komentarze do moderacji</h3>

  <table class="table table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th>Użytkownik</th>
        <th>Gra</th>
        <th>Gatunek</th>
        <th>Treść</th>
        <th>Status</th>
        <th>Akcje</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($c = $comments->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($c['username']) ?></td>
        <td><?= htmlspecialchars($c['title']) ?></td>
        <td><?= htmlspecialchars($c['genre']) ?></td>
        <td><?= htmlspecialchars($c['content']) ?></td>
        <td>
          <span class="badge 
            <?= $c['status'] === 'pending' ? 'bg-warning' : ($c['status'] === 'approved' ? 'bg-success' : 'bg-danger') ?>">
            <?= $c['status'] ?>
          </span>
        </td>
        <td>
          <a href="moderate_comment.php?id=<?= $c['id'] ?>&action=approve" class="btn btn-success btn-sm">Zatwierdź</a>
          <a href="moderate_comment.php?id=<?= $c['id'] ?>&action=reject" class="btn btn-danger btn-sm">Odrzuć</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>