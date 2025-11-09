<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko administrator może tu wejść.</div>");
}

$result = $conn->query("SELECT * FROM games ORDER BY id DESC");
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
    <h2 class="mb-4 text-center">Panel Administratora</h2>

    <!-- Nawigacja administratora -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="add_game.php" class="btn btn-info">Dodaj nową grę</a>
        <a href="add_image.php" class="btn btn-info">Dodaj zdjęcie do galerii</a>
        <a href="manage_slider.php" class="btn btn-info">Zarządzaj sliderem</a>
        <a href="manage_users.php" class="btn btn-info">Zarządzaj użytkownikami</a>
        <a href="assign_categories.php" class="btn btn-info">Ustal kategorię dla moderatora</a>
    </div>

    <!-- Sekcja gier -->
    <h4 class="mb-3">Lista gier</h4>

    <?php if ($result->num_rows === 0): ?>
        <p class="text-muted">Brak dodanych gier.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tytuł</th>
                        <th>Gatunek</th>
                        <th>Producent</th>
                        <th>Data wydania</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($g = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $g['id'] ?></td>
                            <td><?= htmlspecialchars($g['title']) ?></td>
                            <td><?= htmlspecialchars($g['genre']) ?></td>
                            <td><?= htmlspecialchars($g['developer']) ?></td>
                            <td><?= htmlspecialchars($g['release_date']) ?></td>
                            <td>
                                <a href="edit_game.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-primary">Edytuj</a>
                                <a href="delete_game.php?id=<?= $g['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Na pewno usunąć tę grę?')">Usuń</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

