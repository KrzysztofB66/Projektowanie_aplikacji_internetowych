<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');
}

include '../db.php';
include '../includes/auth.php'; 

requireLogin();       
if ($user['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko admin może tu wejść.</div>");
}

// pobranie kategorii
$categories = [];
$result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre = trim($_POST['genre']);
    $developer = trim($_POST['developer']);
    $release_date = trim($_POST['release_date']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);

    // upload zdjęcia
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $targetDir = ROOT_PATH . "/uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = "uploads/" . $imageName;
        }
    }

    // walidacja
    if ($title && $description && $imagePath && $category_id && $price >= 0) {

        $stmt = $conn->prepare("
            INSERT INTO games (title, description, genre, developer, release_date, image, price, category_id, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->bind_param(
            "ssssssdi",
            $title, $description, $genre, $developer, $release_date, $imagePath, $price, $category_id
        );

        $stmt->execute();
        $stmt->close();

        $message = "Gra została dodana pomyślnie!";

    } else {
        $message = "Wszystkie pola są wymagane!";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel Moderatora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="text-center mb-4">Dodaj nową grę</h1>
    <?php if ($message): ?>
        <div class="alert alert-<?= strpos($message, 'pomyślnie') !== false ? 'success' : 'danger' ?> text-center"><?= $message ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-2">
                        <label for="title" class="form-label">Tytuł gry</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label for="description" class="form-label">Opis gry</label>
                        <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="genre" class="form-label">Gatunek</label>
                        <input type="text" name="genre" id="genre" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label for="developer" class="form-label">Twórca / Wydawca</label>
                        <input type="text" name="developer" id="developer" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label for="release_date" class="form-label">Data wydania</label>
                        <input type="date" name="release_date" id="release_date" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label for="category_id" class="form-label">Kategoria</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <option value="">-- Wybierz kategorię --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="price" class="form-label">Cena (PLN)</label>
                        <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Zdjęcie gry</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Dodaj grę</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

