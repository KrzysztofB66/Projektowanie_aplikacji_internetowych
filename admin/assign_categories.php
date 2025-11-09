<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko administrator może tu wejść.</div>");
}

// --- Pobranie wszystkich moderatorów ---
$moderators = $conn->query("SELECT id, username FROM users WHERE role='moderator' ORDER BY username ASC");

// --- Pobranie wszystkich kategorii ---
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");

// --- Obsługa formularza ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $moderator_id = (int)$_POST['moderator_id'];
    $category_ids = isset($_POST['category_ids']) ? $_POST['category_ids'] : [];

    // Usuń wszystkie przypisania moderatora
    $stmt_del = $conn->prepare("DELETE FROM moderator_categories WHERE moderator_id=?");
    $stmt_del->bind_param("i", $moderator_id);
    $stmt_del->execute();

    // Dodaj nowe przypisania
    $stmt_ins = $conn->prepare("INSERT INTO moderator_categories (moderator_id, category_id) VALUES (?, ?)");
    foreach ($category_ids as $cat_id) {
        $cat_id = (int)$cat_id;
        $stmt_ins->bind_param("ii", $moderator_id, $cat_id);
        $stmt_ins->execute();
    }

    echo "<div class='alert alert-success'>Kategorie zostały przypisane moderatorowi.</div>";
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie użytkownikami — Portal o grach</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="container mt-5">
    <h2>Przypisywanie kategorii moderatorom</h2>

    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label for="moderator" class="form-label">Wybierz moderatora:</label>
            <select name="moderator_id" id="moderator" class="form-select" required>
                <option value="">-- Wybierz moderatora --</option>
                <?php while ($mod = $moderators->fetch_assoc()): ?>
                    <option value="<?= $mod['id'] ?>"><?= htmlspecialchars($mod['username']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategorie do przypisania:</label>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="category_ids[]" value="<?= $cat['id'] ?>" id="cat_<?= $cat['id'] ?>">
                    <label class="form-check-label" for="cat_<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </label>
                </div>
            <?php endwhile; ?>
        </div>

        <button type="submit" class="btn btn-primary">Zapisz</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>
