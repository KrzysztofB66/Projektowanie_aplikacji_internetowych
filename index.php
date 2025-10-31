<<<<<<< HEAD
<?php include 'db.php'; 

$sql = "
  SELECT g.title, g.description, g.image_path
  FROM slider s
  JOIN gallery g ON s.gallery_id = g.id
  ORDER BY s.position ASC
";

$result = $conn->query($sql);
$images = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $images[] = $row;
    }
}
?>
=======
<?php include 'db.php'; ?>
>>>>>>> 874223675e8d3439e23150bde07e9d290b7213f0
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Portal o grach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
<?php include 'includes/header.php'; ?>
<<<<<<< HEAD

<div class="slider-container">
  <div class="slider-track">
    <?php foreach ($images as $img): ?>
      <div class="slide">
        <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="<?= htmlspecialchars($img['title']) ?>">
        <h3><?= htmlspecialchars($img['title']) ?></h3>
        <p><?= htmlspecialchars($img['description']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <button class="slider-btn prev">&#10094;</button>
  <button class="slider-btn next">&#10095;</button>
</div>



<script src="js/slider.js"></script>


=======
>>>>>>> 874223675e8d3439e23150bde07e9d290b7213f0
<div class="container mt-5">
    <h1 class="text-center mb-4">Portal o grach</h1>
    <div class="row">
        <?php
        $sql = "SELECT * FROM games";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='col-md-4 mb-4'>
                <div class='card bg-secondary'>
                    <img src='{$row['image']}' class='card-img-top' alt='{$row['title']}'>
                    <div class='card-body'>
                        <h5 class='card-title'>{$row['title']}</h5>
                        <p class='card-text'>".substr($row['description'], 0, 100)."...</p>
                        <a href='game.php?id={$row['id']}' class='btn btn-primary'>Zobacz więcej</a>
                    </div>
                </div>
            </div>
            ";
        }
        ?>
    </div>
</div>

<<<<<<< HEAD

=======
>>>>>>> 874223675e8d3439e23150bde07e9d290b7213f0
</body>
</html>
<?php include 'includes/footer.php'; ?>
