<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$sql = "SELECT username, email, street, house_number, city, postal_code, phone, color_preset, created_at 
        FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$colorPreset = $user['color_preset'] ?? 'default';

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
    <title><?= htmlspecialchars($game['title']) ?> | Portal o grach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>
<?php include 'includes/header.php'; ?>

<body class="theme-<?= htmlspecialchars($colorPreset) ?>">
<div class="container mt-5">

    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Dane profilu zostały pomyślnie zaktualizowane.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zamknij"></button>
        </div>
    <?php endif; ?>

    <h2 class="mb-4">Witaj, <?= htmlspecialchars($user['username']) ?>!</h2>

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

    <hr class="my-5">

    <h4>Dane profilu</h4>
    <form method="post" action="update_profile.php" class="mt-3" style="max-width: 600px;">
        <div class="mb-3">
            <label class="form-label">Nazwa użytkownika:</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ulica:</label>
            <input type="text" name="street" class="form-control" value="<?= htmlspecialchars($user['street'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Numer domu:</label>
            <input type="text" name="house_number" class="form-control" value="<?= htmlspecialchars($user['house_number'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Miasto:</label>
            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Kod pocztowy:</label>
            <input type="text" name="postal_code" class="form-control" value="<?= htmlspecialchars($user['postal_code'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Telefon:</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Nowe hasło (pozostaw puste, aby nie zmieniać):</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
    </form>

    <p class="text-muted mt-3 small">Konto utworzono: <?= htmlspecialchars($user['created_at']) ?></p>

    <hr class="my-5">

    <h4>Ustawienia motywu</h4>
    <form method="post" action="update_color.php" class="mt-3" style="max-width: 400px;">
        <div class="mb-3">
            <label for="color_preset" class="form-label">Wybierz kolor motywu:</label>
            <select name="color_preset" id="color_preset" class="form-select">
                <option value="default" <?= $colorPreset === 'default' ? 'selected' : '' ?>>Domyślny (fioletowy)</option>
                <option value="red" <?= $colorPreset === 'red' ? 'selected' : '' ?>>Czerwony</option>
                <option value="green" <?= $colorPreset === 'green' ? 'selected' : '' ?>>Zielony</option>
                <option value="blue" <?= $colorPreset === 'blue' ? 'selected' : '' ?>>Niebieski</option>
            </select>
        </div>
        <button type="submit" class="btn btn-info">Zapisz motyw</button>
    </form>

</div>
</body>
<?php include 'includes/footer.php'; ?>
</html>