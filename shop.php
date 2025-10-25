<?php
include 'db.php';
$images = $conn->query("
    SELECT g.id, g.title, g.description, g.image_path
    FROM slider s
    INNER JOIN gallery g ON s.gallery_id = g.id
    ORDER BY s.position ASC
");
$slides = $images->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sklep — Portal o grach</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Nowości i promocje</h2>

    <!-- CUSTOM SLIDER -->
    <div class="slider-container position-relative">
        <button id="prevBtn" class="slider-btn">❮</button>
        <div class="slider-viewport overflow-hidden">
            <div class="slider-track d-flex">
                <?php foreach ($slides as $img): ?>
                <div class="slide p-2 text-center">
                    <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="<?= htmlspecialchars($img['title']) ?>" class="img-fluid rounded">
                    <h5 class="mt-2"><?= htmlspecialchars($img['title']) ?></h5>
                    <p><?= htmlspecialchars($img['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <button id="nextBtn" class="slider-btn">❯</button>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
const slides = document.querySelectorAll('.slide');
const track = document.querySelector('.slider-track');
let index = 0;
const maxVisible = Math.min(4, slides.length);
const totalSlides = slides.length;
const maxIndex = Math.max(0, totalSlides - maxVisible);

// set width dynamically
slides.forEach(slide => {
    slide.style.flex = `0 0 ${100 / maxVisible}%`;
});

document.getElementById('nextBtn').addEventListener('click', () => {
    index = Math.min(index + 1, maxIndex);
    updateSlider();
});

document.getElementById('prevBtn').addEventListener('click', () => {
    index = Math.max(index - 1, 0);
    updateSlider();
});

function updateSlider() {
    const shift = index * (100 / maxVisible);
    track.style.transform = `translateX(-${shift}%)`;
}

// auto slide
setInterval(() => {
    if (index < maxIndex) index++;
    else index = 0;
    updateSlider();
}, 3000);

updateSlider();

</script>

</body>
</html>
