<?php
include 'includes/auth.php'; 
include 'db.php';

$game_id = (int)($_GET['id'] ?? 0);
if ($game_id <= 0) {
    die("Nie podano ID gry!");
}

// Pobranie gry
$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$game) {
    die("Nie znaleziono gry o podanym ID.");
}

// Obsługa dodawania komentarza
$comment_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content']) && $user) {
    $content = trim($_POST['content']);
    $user_id = $user['id'];

    if ($content !== '') {
        $stmt = $conn->prepare("
            INSERT INTO comments (game_id, user_id, content, status, created_at) 
            VALUES (?, ?, ?, 'pending', NOW())
        ");
        $stmt->bind_param("iis", $game_id, $user_id, $content);
        $stmt->execute();
        $stmt->close();

        $comment_message = "Twój komentarz został wysłany do moderacji.";
    }
}

// Pobranie zatwierdzonych komentarzy
$sql = "
    SELECT c.content, c.created_at, u.username 
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.game_id = ? AND c.status = 'approved'
    ORDER BY c.created_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $game_id);
$stmt->execute();
$comments = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($game['title']) ?> | Portal o grach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <a href="index.php" class="btn btn-secondary mb-3">Powrót</a>

    <div class="row">
        <div class="col-md-4">
            <img src="<?= htmlspecialchars($game['image']) ?>" class="img-fluid rounded shadow" alt="<?= htmlspecialchars($game['title']) ?>">
        </div>
        <div class="col-md-8">
            <h2><?= htmlspecialchars($game['title']) ?></h2>
            <p><strong>Gatunek:</strong> <?= htmlspecialchars($game['genre']) ?></p>
            <p><strong>Producent:</strong> <?= htmlspecialchars($game['developer']) ?></p>
            <p><strong>Data wydania:</strong> <?= !empty($game['release_date']) ? date("d.m.Y", strtotime($game['release_date'])) : 'Brak daty' ?></p>
            <p><strong>Cena:</strong> <?= number_format($game['price'], 2, ',', ' ') ?> zł</p>
            <p><?= nl2br(htmlspecialchars($game['description'])) ?></p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="favorite_toggle.php" class="mt-3 mb-3">
                    <input type="hidden" name="game_id" value="<?= $game_id ?>">
                    <button type="submit" class="btn btn-primary">Dodaj / Usuń z ulubionych</button>
                </form>
                <form method="post" action="add_to_cart.php" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                    <input type="number" name="quantity" min="1" value="1" class="form-control" style="width: 80px;">
                    <button type="submit" class="btn btn-primary">Dodaj</button>
                </form>
            <?php else: ?>
                <p class="text-warning mt-3">
                    Zaloguj się, aby dodać do ulubionych.
                    <a href="login.php" class="text-info">Zaloguj się</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <hr class="border-light mt-4">

    <h4 class="mb-3">Komentarze</h4>

    <?php if ($comment_message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($comment_message) ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" class="mb-4">
            <textarea name="content" class="form-control mb-2" required></textarea>
            <button class="btn btn-primary">Dodaj komentarz</button>
        </form>
    <?php else: ?>
        <p class="text-warning">
            Tylko zalogowani użytkownicy mogą dodawać komentarze.
            <a href="login.php" class="text-info">Zaloguj się</a> lub
            <a href="register.php" class="text-info">zarejestruj</a>.
        </p>
    <?php endif; ?>

    <?php if ($comments->num_rows > 0): ?>
        <?php while ($c = $comments->fetch_assoc()): ?>
            <div class="border border-secondary rounded p-3 mb-2">
                <strong class="text-info">@<?= htmlspecialchars($c['username']) ?></strong>
                <p class="mb-1"><?= nl2br(htmlspecialchars($c['content'])) ?></p>
                <small class="text-muted"><?= date("d.m.Y H:i", strtotime($c['created_at'])) ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-muted">Brak komentarzy.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
