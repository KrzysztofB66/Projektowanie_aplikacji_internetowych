<?php
include '../db.php';
include '../includes/auth.php';
requireLogin();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu!</div>");
}

if (!isset($_GET['id'])) die("Brak ID gry!");
$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$game) die("Nie znaleziono gry!");

$categories = [];
$result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
while ($row = $result->fetch_assoc()) $categories[] = $row;

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre = trim($_POST['genre']);
    $developer = trim($_POST['developer']);
    $release_date = !empty($_POST['release_date']) ? $_POST['release_date'] : null; 
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);

    $imagePath = $game['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = "uploads/" . $imageName;
        }
    }

    $stmt = $conn->prepare("
        UPDATE games 
        SET title=?, description=?, genre=?, developer=?, release_date=?, price=?, category_id=?, image=? 
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssssdssi", 
        $title,
        $description,
        $genre,
        $developer,
        $release_date, 
        $price,        
        $category_id,  
        $imagePath,    
        $id            
    );

    $stmt->execute();
    $stmt->close();

    $message = "Zaktualizowano dane gry!";
    $game = array_merge($game, $_POST, ['image' => $imagePath, 'category_id' => $category_id, 'price' => $price, 'release_date' => $release_date]);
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
    <h2 class="mb-3">Edytuj grę</h2>
    <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-2">
            <label for="title" class="form-label">Tytuł gry</label>
            <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($game['title']) ?>" required>
        </div>

        <div class="mb-2">
            <label for="description" class="form-label">Opis gry</label>
            <textarea name="description" id="description" class="form-control" rows="4" required><?= htmlspecialchars($game['description']) ?></textarea>
        </div>

        <div class="mb-2">
            <label for="genre" class="form-label">Gatunek</label>
            <input type="text" name="genre" id="genre" class="form-control" value="<?= htmlspecialchars($game['genre']) ?>">
        </div>

        <div class="mb-2">
            <label for="developer" class="form-label">Twórca / Wydawca</label>
            <input type="text" name="developer" id="developer" class="form-control" value="<?= htmlspecialchars($game['developer']) ?>">
        </div>

        <div class="mb-2">
            <label for="release_date" class="form-label">Data wydania</label>
            <input type="date" name="release_date" id="release_date" class="form-control" value="<?= htmlspecialchars($game['release_date'] ?: '') ?>">
        </div>

        <div class="mb-2">
            <label for="category_id" class="form-label">Kategoria</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $game['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2">
            <label for="price" class="form-label">Cena (PLN)</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($game['price']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Obecny obrazek</label><br>
            <?php if ($game['image']): ?>
                <img src="<?= $game['image'] ?>" style="max-width: 200px; border-radius:5px;">
            <?php else: ?>
                <p>Brak obrazka.</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Zmień obrazek (opcjonalnie)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-primary">Zapisz zmiany</button>
        <a href="admin_panel.php" class="btn btn-secondary">Powrót</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
