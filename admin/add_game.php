<?php 
// --- Define paths safely ---
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(__DIR__ . '/..'));
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '/Projektowanie_aplikacji_internetowych-1');
}

// --- Include header (starts session) ---
include_once ROOT_PATH . '/includes/header.php';

// --- Access control: only admin or moderator ---
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'moderator'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

// --- Include DB ---
include_once ROOT_PATH . '/db.php';

// --- Handle form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);

    if ($title && $description && $image) {
        $stmt = $conn->prepare("INSERT INTO games (title, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $image);
        $stmt->execute();
        $stmt->close();

        // Redirect using BASE_URL (web-safe)
        header("Location: " . BASE_URL . "/admin/add_game.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj grę — Portal o grach</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center mb-4">Dodaj nową grę</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success text-center">Gra została dodana pomyślnie!</div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <form method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tytuł gry</label>
                        <input type="text" name="title" id="title" class="form-control"  required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Opis</label>
                        <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">URL obrazka</label>
                        <input type="text" name="image" id="image" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Dodaj grę</button>
                </form>
            </div>
        </div>
    </div>

    <?php if (!empty($_POST['title'])): ?>
    <div class="row justify-content-center mt-4">
        <div class="col-md-4 mb-4">
            <div class="card bg-secondary text-white shadow">
                <img src="<?= htmlspecialchars($_POST['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($_POST['title']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($_POST['title']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($_POST['description']) ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include_once ROOT_PATH . '/includes/footer.php'; ?>

</body>
</html>
