<?php include 'includes/header.php'; ?>
<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Pobierz ulubione gry użytkownika
$sql = "SELECT g.id, g.title, g.image, g.genre 
        FROM favorites f 
        JOIN games g ON f.game_id = g.id 
        WHERE f.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$favorites = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Profil użytkownika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container mt-5">
    <h2 class="text-info mb-4">👤 Witaj, <?= htmlspecialchars($username) ?>!</h2>

    <h4>Twoje ulubione gry:</h4>
    <div class="row">
        <?php if ($favorites->num_rows === 0): ?>
            <p class="text-warning">Nie masz jeszcze ulubionych gier.</p>
        <?php else: ?>
            <?php while ($game = $favorites->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card bg-secondary text-light">
                        <img src="<?= htmlspecialchars($game['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($game['title']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($game['title']) ?></h5>
                            <p class="card-text small"><?= htmlspecialchars($game['genre']) ?></p>
                            <a href="game.php?id=<?= $game['id'] ?>" class="btn btn-info btn-sm">Zobacz</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <a href="index.php" class="btn btn-secondary mt-3">← Powrót</a>
</div>
</body>
</html>

<?php include 'includes/footer.php'; ?>