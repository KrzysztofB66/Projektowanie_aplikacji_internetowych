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

// --- Include DB ---
include_once ROOT_PATH . '/db.php';

// --- Pobierz listę kategorii ---
$categories = [];
$result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// --- Handle form submission ---
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre = trim($_POST['genre']);
    $developer = trim($_POST['developer']);
    $release_date = trim($_POST['release_date']);
    $category_id = intval($_POST['category_id']);

    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = ROOT_PATH . "/uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $imageName = uniqid() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
        $imagePath = "uploads/" . $imageName; // ścieżka względna
    }

    if ($title && $description && $imagePath && $category_id) {
        $stmt = $conn->prepare("INSERT INTO games (title, description, genre, developer, release_date, image, category_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssssi", $title, $description, $genre, $developer, $release_date, $imagePath, $category_id);
        $stmt->execute();
        $stmt->close();

        $message = "Gra została dodana pomyślnie!";
    } else {
        $message = "Wszystkie pola są wymagane!";
    }
}
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Dodaj nową grę</h1>
    <?php if ($message): ?>
        <div class="alert alert-<?= strpos($message, 'pomyślnie') !== false ? 'success' : 'danger' ?> text-center"><?= $message ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="title" class="form-control mb-2" placeholder="Tytuł gry" required>
                    <textarea name="description" class="form-control mb-2" rows="4" placeholder="Opis gry" required></textarea>
                    <input type="text" name="genre" class="form-control mb-2" placeholder="Gatunek">
                    <input type="text" name="developer" class="form-control mb-2" placeholder="Twórca / Wydawca">
                    <input type="date" name="release_date" class="form-control mb-2">
                    <select name="category_id" class="form-select mb-2" required>
                        <option value="">-- Wybierz kategorię --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="file" name="image" class="form-control mb-3" accept="image/*" required>
                    <button type="submit" class="btn btn-primary w-100">Dodaj grę</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once ROOT_PATH . '/includes/footer.php'; ?>
