<?php
include_once '../db.php';
include_once '../includes/auth.php';
requireLogin();

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    die("<div class='container mt-5 text-warning'>Brak dostępu! Tylko admin może tu wejść.</div>");
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');
}

$uploadDir = ROOT_PATH . '/uploads/gallery/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {

        $tmpName = $_FILES['image_file']['tmp_name'];
        $originalName = $_FILES['image_file']['name'];
        $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            $error = "Nieprawidłowy format pliku.";
        } else {

            $uniqueFileName = uniqid('img_', true) . '.' . $fileExtension;
            $targetPath = $uploadDir . '/' . $uniqueFileName;

            if (move_uploaded_file($tmpName, $targetPath)) {

                $imagePath = 'uploads/gallery/' . $uniqueFileName;

                $stmt = $conn->prepare("
                    INSERT INTO gallery (title, description, image_path) 
                    VALUES (?, ?, ?)
                ");
                $stmt->bind_param('sss', $title, $description, $imagePath);
                $stmt->execute();
                $stmt->close();

                $success = "Zdjęcie dodane pomyślnie!";
            } else {
                $error = "Błąd podczas przesyłania pliku.";
            }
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
    <title>Panel Moderatora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<?php include '../includes/header.php'; ?>
<body>

<div class="container mt-5">
  <h2 class=" mb-3">Dodaj zdjęcie</h2>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="card p-4">
      <label>Tytuł</label>
      <input class="form-control mb-3" name="title" required>
      <label>Opis</label>
      <textarea class="form-control mb-3" name="description"></textarea>
      <input type="file" class="form-control mb-3" name="image_file" accept="image/*" required>
      <button class="btn btn-primary">Dodaj</button>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

