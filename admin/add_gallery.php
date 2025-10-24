<?php
include '../db.php';
include '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='container mt-5 text-warning'>Brak dostępu!</div>");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/gallery/';
        if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

        $tmp = $_FILES['image']['tmp_name'];
        $name = uniqid() . '.jpg';
        $path = $uploadDir . $name;

        // automatyczne skalowanie obrazu
        list($w, $h) = getimagesize($tmp);
        $maxWidth = 1200; $maxHeight = 800;
        $ratio = min($maxWidth / $w, $maxHeight / $h);

        $newW = intval($w * $ratio);
        $newH = intval($h * $ratio);

        $src = imagecreatefromstring(file_get_contents($tmp));
        $dst = imagecreatetruecolor($newW, $newH);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        imagejpeg($dst, $path, 85);
        imagedestroy($src);
        imagedestroy($dst);

        // zapis do bazy
        $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $path);
        $stmt->execute();

        $message = "✅ Zdjęcie zostało dodane!";
    } else {
        $message = "❌ Błąd przy przesyłaniu pliku.";
    }
}
?>

<div class="container mt-5">
    <h2 class="text-info mb-3">📤 Dodaj zdjęcie do galerii</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Tytuł:</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Opis:</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Wybierz zdjęcie:</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button class="btn btn-success">Dodaj zdjęcie</button>
        <a href="manage_slider.php" class="btn btn-secondary">Zarządzaj sliderem</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
