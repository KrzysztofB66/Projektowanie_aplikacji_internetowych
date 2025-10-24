<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu!</div>");
}

$message = '';

if (isset($_POST['add_to_slider'])) {
    $gallery_id = (int)$_POST['gallery_id'];
    $position = (int)$_POST['position'];
    $stmt = $conn->prepare("INSERT INTO slider (gallery_id, position) VALUES (?, ?)");
    $stmt->bind_param("ii", $gallery_id, $position);
    $stmt->execute();
    $message = "✅ Dodano zdjęcie do slidera.";
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM slider WHERE id = $id");
    $message = "🗑️ Usunięto zdjęcie ze slidera.";
}

$result = $conn->query("SELECT g.id, g.title, g.image_path FROM gallery g");
$slider = $conn->query("SELECT s.id, s.position, g.title, g.image_path 
                        FROM slider s 
                        JOIN gallery g ON s.gallery_id = g.id 
                        ORDER BY s.position ASC");
?>

<div class="container mt-5">
    <h2 class="text-info mb-3">⚙️ Zarządzanie sliderem</h2>
    <?php if ($message): ?><div class="alert alert-info"><?= $message ?></div><?php endif; ?>

    <h4 class="mt-4">Dodaj zdjęcie do slidera:</h4>
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-6">
            <select name="gallery_id" class="form-select" required>
                <option value="">Wybierz zdjęcie</option>
                <?php while ($g = $result->fetch_assoc()): ?>
                    <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['title']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" name="position" class="form-control" placeholder="Kolejność" required>
        </div>
        <div class="col-md-3">
            <button class="btn btn-success w-100" name="add_to_slider">Dodaj</button>
        </div>
    </form>

    <h4 class="mt-5 mb-3">Aktualny slider:</h4>
    <div class="row g-3">
        <?php while ($s = $slider->fetch_assoc()): ?>
            <div class="col-md-3">
                <div class="card bg-secondary text-light">
                    <img src="<?= $s['image_path'] ?>" class="card-img-top" style="height:150px;object-fit:cover;">
                    <div class="card-body text-center">
                        <strong><?= htmlspecialchars($s['title']) ?></strong><br>
                        <small>Pozycja: <?= $s['position'] ?></small><br>
                        <a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm mt-2">Usuń</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
