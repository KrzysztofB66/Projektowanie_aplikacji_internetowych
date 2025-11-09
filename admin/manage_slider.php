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

// --- Add image to slider ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_slider'])) {
    $gallery_id = (int)$_POST['gallery_id'];

    $result = $conn->query("SELECT MAX(position) AS max_pos FROM slider");
    $row = $result ? $result->fetch_assoc() : null;
    $position = isset($row['max_pos']) && $row['max_pos'] !== null ? (int)$row['max_pos'] + 1 : 1;

    $stmt = $conn->prepare("INSERT INTO slider (gallery_id, position) VALUES (?, ?)");
    $stmt->bind_param('ii', $gallery_id, $position);
    $stmt->execute();
    $stmt->close();
}

// --- Remove image from slider ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_slider'])) {
    $gallery_id = (int)$_POST['gallery_id'];
    $stmt = $conn->prepare("DELETE FROM slider WHERE gallery_id = ?");
    $stmt->bind_param('i', $gallery_id);
    $stmt->execute();
    $stmt->close();

    // 🔄 Reorder positions after removal
    $result = $conn->query("SELECT id FROM slider ORDER BY position ASC");
    $new_pos = 1;
    while ($row = $result->fetch_assoc()) {
        $conn->query("UPDATE slider SET position = $new_pos WHERE id = {$row['id']}");
        $new_pos++;
    }
}

// --- Update position manually ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_position'])) {
    $gallery_id = (int)$_POST['gallery_id'];
    $new_position = (int)$_POST['position'];
    if ($new_position < 1) $new_position = 1;

    $stmt = $conn->prepare("UPDATE slider SET position = ? WHERE gallery_id = ?");
    $stmt->bind_param('ii', $new_position, $gallery_id);
    $stmt->execute();
    $stmt->close();
}

// --- Move up / down using POST (swap with neighbor) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['move_direction']) && isset($_POST['gallery_id'])) {
    $gallery_id = (int)$_POST['gallery_id'];
    $direction = $_POST['move_direction']; // 'up' or 'down'

    // get current position
    $stmt = $conn->prepare("SELECT position FROM slider WHERE gallery_id = ?");
    $stmt->bind_param('i', $gallery_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $current = (int)$row['position'];

        if ($direction === 'up') {
            $neighborRes = $conn->query("SELECT gallery_id, position FROM slider WHERE position < $current ORDER BY position DESC LIMIT 1");
        } else {
            $neighborRes = $conn->query("SELECT gallery_id, position FROM slider WHERE position > $current ORDER BY position ASC LIMIT 1");
        }

        if ($neighborRes && $neighborRes->num_rows > 0) {
            $neighbor = $neighborRes->fetch_assoc();
            $neighborId = (int)$neighbor['gallery_id'];
            $neighborPos = (int)$neighbor['position'];

            // swap positions in a safe way
            $stmt1 = $conn->prepare("UPDATE slider SET position = ? WHERE gallery_id = ?");
            $stmt1->bind_param('ii', $neighborPos, $gallery_id);
            $stmt1->execute();
            $stmt1->close();

            $stmt2 = $conn->prepare("UPDATE slider SET position = ? WHERE gallery_id = ?");
            $stmt2->bind_param('ii', $current, $neighborId);
            $stmt2->execute();
            $stmt2->close();
        }
    }
    $stmt->close();
}

// --- Fetch images with slider position ---
$images = $conn->query("
    SELECT g.*, s.position 
    FROM gallery g 
    LEFT JOIN slider s ON g.id = s.gallery_id 
    ORDER BY (s.position IS NULL), s.position ASC, g.id ASC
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
        <div class="card bg-dark text-light h-100">
          <img src="<?= BASE_URL . '/' . htmlspecialchars($img['image_path']) ?>" class="card-img-top" alt="<?= htmlspecialchars($img['title']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($img['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($img['description']) ?></p>

            <?php if ($img['position'] !== null): ?>
              <div class="mb-2 d-flex gap-2 align-items-center">
                <form method="post" class="d-inline">
                  <input type="hidden" name="gallery_id" value="<?= (int)$img['id'] ?>">
                  <input type="hidden" name="move_direction" value="up">
                  <button type="submit" class="btn btn-sm btn-outline-light">⬆️</button>
                </form>

                <form method="post" class="d-inline">
                  <input type="hidden" name="gallery_id" value="<?= (int)$img['id'] ?>">
                  <input type="hidden" name="move_direction" value="down">
                  <button type="submit" class="btn btn-sm btn-outline-light">⬇️</button>
                </form>

                <form method="post" class="ms-auto">
                  <input type="hidden" name="gallery_id" value="<?= (int)$img['id'] ?>">
                  <button type="submit" name="remove_from_slider" class="btn btn-sm btn-warning">Usuń</button>
                </form>
              </div>

              <div class="text-muted mt-auto text-center">Pozycja: <?= (int)$img['position'] ?></div>

            <?php else: ?>
              <form method="post" class="mt-auto">
                <input type="hidden" name="gallery_id" value="<?= (int)$img['id'] ?>">
                <button type="submit" name="add_to_slider" class="btn btn-success w-100">Dodaj do slidera</button>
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
