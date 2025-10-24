<?php 
define('ROOT_PATH', realpath(__DIR__ . '/..'));
include ROOT_PATH . '/includes/header.php';
include ROOT_PATH . '/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image = $_POST['image']; // for simplicity, assuming URL input

    $stmt = $conn->prepare("INSERT INTO games (title, description, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $image);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}
?>

<div class="container mt-5">
    <h1 class="text-center mb-4">Dodaj nową grę</h1>
    
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tytuł gry</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Wpisz tytuł gry" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Opis</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Wpisz opis gry" rows="5" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">URL obrazka</label>
                        <input type="text" name="image" id="image" class="form-control" placeholder="Wklej URL obrazka" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Dodaj grę</button>
                </form>
            </div>
        </div>
    </div>
    <?php if (!empty($_POST['title'])): ?>
    <div class="row justify-content-center mt-4">
        <div class="col-md-4 mb-4">
            <div class="card bg-secondary">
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

<?php include ROOT_PATH . '/includes/footer.php'; ?>
