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

$in = implode(',', $cat_ids);

// --- Paginacja po 5 ---
$per_page = 5;

// Pending
$page_pending = isset($_GET['page_pending']) ? max(1,(int)$_GET['page_pending']) : 1;
$offset_pending = ($page_pending-1)*$per_page;

// Done
$page_done = isset($_GET['page_done']) ? max(1,(int)$_GET['page_done']) : 1;
$offset_done = ($page_done-1)*$per_page;

// --- Pobranie komentarzy pending ---
$sql_pending = "SELECT c.id, c.content, c.status, c.created_at, u.username, g.title
                FROM comments c
                JOIN users u ON c.user_id = u.id
                JOIN games g ON c.game_id = g.id
                WHERE g.category_id IN ($in) AND c.status = 'pending'
                ORDER BY c.created_at DESC
                LIMIT $per_page OFFSET $offset_pending";
$pending_comments = $conn->query($sql_pending);

// --- Całkowita liczba komentarzy pending ---
$sql_pending_count = "SELECT COUNT(*) as total
                      FROM comments c
                      JOIN games g ON c.game_id = g.id
                      WHERE g.category_id IN ($in) AND c.status='pending'";
$total_pending = $conn->query($sql_pending_count)->fetch_assoc()['total'];
$total_pages_pending = ceil($total_pending / $per_page);

// --- Pobranie komentarzy approved/rejected ---
$sql_done = "SELECT c.id, c.content, c.status, c.created_at, u.username, g.title
             FROM comments c
             JOIN users u ON c.user_id = u.id
             JOIN games g ON c.game_id = g.id
             WHERE g.category_id IN ($in) AND c.status IN ('approved','rejected')
             ORDER BY c.created_at DESC
             LIMIT $per_page OFFSET $offset_done";
$done_comments = $conn->query($sql_done);

// --- Całkowita liczba komentarzy done ---
$sql_done_count = "SELECT COUNT(*) as total
                   FROM comments c
                   JOIN games g ON c.game_id = g.id
                   WHERE g.category_id IN ($in) AND c.status IN ('approved','rejected')";
$total_done = $conn->query($sql_done_count)->fetch_assoc()['total'];
$total_pages_done = ceil($total_done / $per_page);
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
  <table class="table table-dark table-bordered table-hover align-middle">
    <thead>
      <tr>
        <th>Użytkownik</th>
        <th>Gra</th>
        <th>Treść</th>
        <th>Status</th>
        <th>Akcje</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($pending_comments->num_rows === 0): ?>
        <tr><td colspan="5">Brak komentarzy do moderacji.</td></tr>
      <?php else: ?>
        <?php while ($c = $pending_comments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($c['username']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($c['content']) ?></td>
          <td><span class="badge bg-warning"><?= $c['status'] ?></span></td>
          <td>
            <a href="moderate_comment.php?id=<?= $c['id'] ?>" class="btn btn-success btn-sm">Moderuj komentarz</a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Paginacja pending -->
  <?php if ($total_pages_pending > 1): ?>
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($p=1; $p<=$total_pages_pending; $p++): ?>
          <li class="page-item <?= $p==$page_pending ? 'active' : '' ?>">
            <a class="page-link btn btn-primary" href="?page_pending=<?= $p ?>&page_done=<?= $page_done ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

<div class="container mt-5">
  <h3 class="mb-4 mt-5">Komentarze zatwierdzone / odrzucone</h3>
  <table class="table table-dark table-bordered table-hover align-middle">
    <thead>
      <tr>
        <th>Użytkownik</th>
        <th>Gra</th>
        <th>Treść</th>
        <th>Status</th>
        <th>Akcje</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($done_comments->num_rows === 0): ?>
        <tr><td colspan="5">Brak komentarzy zatwierdzonych lub odrzuconych.</td></tr>
      <?php else: ?>
        <?php while ($c = $done_comments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($c['username']) ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($c['content']) ?></td>
          <td>
            <span class="badge <?= $c['status'] === 'approved' ? 'bg-success' : 'bg-danger' ?>">
              <?= $c['status'] ?>
            </span>
          </td>
          <td>
            <a href="moderate_comment.php?id=<?= $c['id'] ?>" class="btn btn-success btn-sm">Moderuj komentarz</a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Paginacja done -->
  <?php if ($total_pages_done > 1): ?>
    <nav>
      <ul class="pagination justify-content-center">
        <?php for ($p=1; $p<=$total_pages_done; $p++): ?>
          <li class="page-item <?= $p==$page_done ? 'active' : '' ?>">
            <a class="page-link btn btn-primary" href="?page_done=<?= $p ?>&page_pending=<?= $page_pending ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>
