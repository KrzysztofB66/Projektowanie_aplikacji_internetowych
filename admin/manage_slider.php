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


//Add image to slider
if (isset($_POST['add_to_slider'])) {
    $gallery_id = $_POST['gallery_id'];
    $result = $conn->query("SELECT MAX(position) AS max_pos FROM slider");
    $row = $result->fetch_assoc();
    $position = $row['max_pos'] + 1;
    $stmt = $conn->prepare("INSERT INTO slider (gallery_id, position) VALUES (?, ?)");
    $stmt->bind_param('ii', $gallery_id, $position);
    $stmt->execute();
}

// Remove image from slider
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    $conn->query("DELETE FROM slider WHERE gallery_id = $id");
}

//Change position
if (isset($_POST['update_position'])) {
    $gallery_id = $_POST['gallery_id'];
    $new_position = intval($_POST['position']);
    $stmt = $conn->prepare("UPDATE slider SET position = ? WHERE gallery_id = ?");
    $stmt->bind_param('ii', $new_position, $gallery_id);
    $stmt->execute();
}

$images = $conn->query("
    SELECT g.*, s.position 
    FROM gallery g 
    LEFT JOIN slider s ON g.id = s.gallery_id 
    ORDER BY (s.position IS NULL), s.position ASC
");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zarządzaj slajderem</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<div class="container mt-5">
  <h2 class="text-info mb-4">Zarządzanie sliderem</h2>
  <div class="row">
    <?php while ($img = $images->fetch_assoc()): ?>
      <div class="col-md-4 mb-3">
        <div class="card bg-dark text-light">
          <img src="<?= htmlspecialchars($img['image_path']) ?>" class="card-img-top" alt="">
          <div class="card-body">
            <h5><?= htmlspecialchars($img['title']) ?></h5>
            <p><?= htmlspecialchars($img['description']) ?></p>

            <?php if ($img['position'] !== null): ?>
              <form method="POST" class="mb-2">
                <input type="hidden" name="gallery_id" value="<?= $img['id'] ?>">
                <input type="number" name="position" value="<?= $img['position'] ?>" min="1" class="form-control mb-1">
                <button name="update_position" class="btn btn-primary w-100 mb-1">Zmień pozycję</button>
              </form>
              <a href="?remove=<?= $img['id'] ?>" class="btn btn-warning w-100">Usuń ze slidera</a>
            <?php else: ?>
              <form method="POST">
                <input type="hidden" name="gallery_id" value="<?= $img['id'] ?>">
                <button name="add_to_slider" class="btn btn-success w-100">Dodaj do slidera</button>
              </form>
            <?php endif; ?>

          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>
