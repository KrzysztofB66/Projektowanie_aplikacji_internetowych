<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');
}

include_once ROOT_PATH . '/includes/header.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

include_once ROOT_PATH . '/db.php';


// Folder where images will be stored
$uploadDir = '../uploads/gallery/';

// Make sure folder exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image_file']['tmp_name'];
        $fileName = basename($_FILES['image_file']['name']);
        $targetPath = $uploadDir . $fileName;

        // Move uploaded file to the uploads/gallery folder
        if (move_uploaded_file($tmpName, $targetPath)) {
            // Store relative path in DB
            $imagePath = 'uploads/gallery/' . $fileName;

            $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $title, $description, $imagePath);
            $stmt->execute();
            $stmt->close();

            $success = "Zdjęcie dodane pomyślnie!";
        } else {
            $error = "Błąd podczas przesyłania pliku.";
        }
    } else {
        $error = "Nie wybrano pliku lub wystąpił błąd.";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj zdjęcie do slajdera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<div class="container mt-5">
  <h2 class="text-info mb-3">Dodaj zdjęcie</h2>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="card p-4 bg-dark text-light">
      <input class="form-control mb-3" name="title" placeholder="Tytuł" required>
      <textarea class="form-control mb-3" name="description" placeholder="Opis"></textarea>
      <input type="file" class="form-control mb-3" name="image_file" accept="image/*" required>
      <button class="btn btn-primary">Dodaj</button>
  </form>
</div>
</body>
</html>
<?php include '../includes/footer.php'; ?>

