<?php
session_start();
if (!defined('ROOT_PATH')) define('ROOT_PATH', realpath(__DIR__ . '/..'));
if (!defined('BASE_URL')) define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');

include ROOT_PATH . '/db.php';

// --- Sprawdzenie dostępu ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'moderator') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko moderator ma dostęp do tej strony.</div>");
}

$moderator_id = $_SESSION['user_id'];

// --- Walidacja parametrów ---
if (!isset($_GET['id'])) {
    header("Location: " . BASE_URL . "/moderator/comments.php");
    exit;
}

$comment_id = (int)$_GET['id'];

// --- Pobierz komentarz i grę ---
$query = "
    SELECT c.*, g.genre, g.title, g.category_id, u.id AS user_id, u.username
    FROM comments c
    JOIN games g ON c.game_id = g.id
    JOIN users u ON c.user_id = u.id
    WHERE c.id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $comment_id);
$stmt->execute();
$result = $stmt->get_result();
$comment = $result->fetch_assoc();

if (!$comment) {
    echo "<div class='container mt-5 alert alert-danger'>Komentarz nie istnieje.</div>";
    include ROOT_PATH . '/includes/footer.php';
    exit;
}

// --- Sprawdź, czy moderator ma przypisaną kategorię ---
$check = $conn->prepare("SELECT 1 FROM moderator_categories WHERE moderator_id = ? AND category_id = ?");
$check->bind_param("ii", $moderator_id, $comment['category_id']);
$check->execute();
$allowed = $check->get_result()->num_rows > 0;
$check->close();

if (!$allowed) {
    echo "<div class='container mt-5 alert alert-danger'>Nie masz uprawnień do moderacji tej kategorii.</div>";
    include ROOT_PATH . '/includes/footer.php';
    exit;
}

// --- Obsługa formularza ---
$flash_message = '';
$flash_class = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $reply = trim($_POST['reply']);

    if (!in_array($action, ['approve', 'reject'])) {
        header("Location: " . BASE_URL . "/moderator/comments.php");
        exit;
    }

    $new_status = ($action === 'approve') ? 'approved' : 'rejected';
    $update = $conn->prepare("UPDATE comments SET status = ? WHERE id = ?");
    $update->bind_param("si", $new_status, $comment_id);
    $update->execute();

    // --- Utworzenie powiadomienia o decyzji ---
    $event_type = ($action === 'approve') ? 'comment_approved' : 'comment_rejected';
    $message = ($action === 'approve')
        ? "Twój komentarz do gry '{$comment['title']}' został zatwierdzony przez moderatora."
        : "Twój komentarz do gry '{$comment['title']}' został odrzucony przez moderatora.";

    $insert_event = $conn->prepare("
        INSERT INTO events (user_id, actor_id, type, object_id, message)
        VALUES (?, ?, ?, ?, ?)
    ");
    $insert_event->bind_param("iisis", $comment['user_id'], $moderator_id, $event_type, $comment_id, $message);
    $insert_event->execute();

    // --- Odpowiedź moderatora ---
    if (!empty($reply)) {
        $reply_event = $conn->prepare("
            INSERT INTO events (user_id, actor_id, type, object_id, message)
            VALUES (?, ?, 'moderator_reply', ?, ?)
        ");
        $reply_event->bind_param("iiis", $comment['user_id'], $moderator_id, $comment_id, $reply);
        $reply_event->execute();
    }

    // --- Flash message ---
    $flash_message = "Komentarz został " . ($action === 'approve' ? 'zatwierdzony' : 'odrzucony') . ".";
    $flash_class = ($action === 'approve') ? 'alert-success' : 'alert-danger';
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moderacja komentarzy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Moderacja komentarza</h2>

    <?php if (!empty($flash_message)): ?>
    <div class="alert <?= $flash_class ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash_message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <script>
        setTimeout(function(){
            window.location.href = '<?= BASE_URL ?>/moderator/comments.php';
        }, 2000);
    </script>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5><?= htmlspecialchars($comment['title']) ?></h5>
            <p class="text-muted mb-1"><strong>Użytkownik:</strong> <?= htmlspecialchars($comment['username']) ?></p>
            <p><strong>Treść komentarza:</strong> <?= htmlspecialchars($comment['content']) ?></p>
            <hr>
            <form method="post">
                <div class="mb-3">
                    <label for="reply" class="form-label">Odpowiedź moderatora (opcjonalna):</label>
                    <textarea class="form-control" id="reply" name="reply" rows="3" placeholder="Napisz odpowiedź..."></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" name="action" value="approve" class="btn btn-success">Zatwierdź</button>
                    <button type="submit" name="action" value="reject" class="btn btn-danger">Odrzuć</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include '../includes/footer.php'; ?>

</html>
