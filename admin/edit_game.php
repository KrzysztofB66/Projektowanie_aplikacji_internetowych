<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu!</div>");
}

if (!isset($_GET['id'])) die("Brak ID gry!");
$id = (int)$_GET['id'];

$result = $conn->prepare("SELECT * FROM games WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$game = $result->get_result()->fetch_assoc();

if (!$game) die("Nie znaleziono gry!");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $developer = $_POST['developer'];
    $release_date = $_POST['release_date'];
    $description = $_POST['description'];

    $imagePath = $game['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "../uploads/";
        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        $imagePath = $targetFile;
    }

    $stmt = $conn->prepare("UPDATE games SET title=?, genre=?, developer=?, release_date=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssi", $title, $genre, $developer, $release_date, $description, $imagePath, $id);
    $stmt->execute();

    $message = "✅ Zaktualizowano dane gry!";
    $game = array_merge($game, $_POST, ['image' => $imagePath]);
}
?>

<div class="container mt-5">
    <h2 class=" mb-3">Edytuj grę</h2>
    <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" class="form-control mb-2" value="<?= htmlspecialchars($game['title']) ?>" required>
        <input type="text" name="genre" class="form-control mb-2" value="<?= htmlspecialchars($game['genre']) ?>" required>
        <input type="text" name="developer" class="form-control mb-2" value="<?= htmlspecialchars($game['developer']) ?>" required>
        <input type="date" name="release_date" class="form-control mb-2" value="<?= htmlspecialchars($game['release_date']) ?>" required>
        <textarea name="description" class="form-control mb-2" rows="4"><?= htmlspecialchars($game['description']) ?></textarea>

        <div class="mb-3">
            <label>Obecny obrazek:</label><br>
            <?php if ($game['image']): ?>
                <img src="<?= $game['image'] ?>" style="max-width: 200px; border-radius:5px;">
            <?php else: ?>
                <p>Brak obrazka.</p>
            <?php endif; ?>
        </div>

        <input type="file" name="image" class="form-control mb-3" accept="image/*">
        <button class="btn btn-primary">Zapisz zmiany</button>
        <a href="admin_panel.php" class="btn btn-secondary">Powrót</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
