<?php include 'db.php'; ?>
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

</body>
</html>
<?php include 'includes/footer.php'; ?>
