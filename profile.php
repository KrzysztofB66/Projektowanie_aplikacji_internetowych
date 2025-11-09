<?php
include 'includes/header.php';
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Pobierz motyw użytkownika
$sql = "SELECT color_preset FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$colorPreset = $user['color_preset'] ?? 'default';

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
    <link rel="stylesheet" href="css/style.css"> 
</head>

<body class="theme-<?= htmlspecialchars($colorPreset) ?>">
<div class="container mt-5">
    <h2 class="mb-4">Witaj, <?= htmlspecialchars($username) ?>!</h2>

    <h4>Twoje ulubione gry:</h4>
    <div class="row">
        <?php if ($favorites->num_rows === 0): ?>
            <p class="text-warning">Nie masz jeszcze ulubionych gier.</p>
        <?php else: ?>
            <?php while ($game = $favorites->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card bg-secondary">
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

    <hr>
    <h4>Ustawienia profilu</h4>
    <form method="post" action="update_color.php" class="mt-3">
        <div class="mb-3">
            <label for="color_preset" class="form-label">Wybierz kolor motywu:</label>
            <select name="color_preset" id="color_preset" class="form-select" style="max-width: 300px;">
                <option value="default" <?= $colorPreset === 'default' ? 'selected' : '' ?>>Domyślny (fioletowy)</option>
                <option value="red" <?= $colorPreset === 'red' ? 'selected' : '' ?>>Czerwony</option>
                <option value="green" <?= $colorPreset === 'green' ? 'selected' : '' ?>>Zielony</option>
                <option value="blue" <?= $colorPreset === 'blue' ? 'selected' : '' ?>>Niebieski</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Zapisz</button>
    </form>

</div>
</body>
</html>

<?php include 'includes/footer.php'; ?>
