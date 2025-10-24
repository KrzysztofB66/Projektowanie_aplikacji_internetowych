<?php
include 'db.php';
include 'includes/header.php';

$sql = "SELECT g.title, g.description, g.image_path 
        FROM slider s 
        JOIN gallery g ON s.gallery_id = g.id 
        ORDER BY s.position ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Galeria – Portal o grach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        body {
            background-color: #111;
            color: #fff;
        }
        .swiper {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
        }
        .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: stretch;
        }
        .card {
            background: #222;
            border: none;
            color: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.4);
        }
        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .swiper-button-next, .swiper-button-prev {
            color: #0ff;
        }
        .swiper-pagination-bullet {
            background: #0ff;
        }
    </style>
</head>
<body>

<div class="container text-center mt-5">
    <h2 class="text-info mb-4">🎮 Galeria Gier</h2>
    <p class="text-muted">Slider wyświetlający 3 zdjęcia jednocześnie, przesuwający się o jedno zdjęcie 🔁</p>
</div>

<!-- Swiper Container -->
<div class="swiper mySwiper">
    <div class="swiper-wrapper">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="swiper-slide">
            <div class="card" style="width: 95%;">
                <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                <div class="card-body">
                    <h5 class="card-title text-info"><?= htmlspecialchars($row['title']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Nawigacja i paginacja -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Biblioteki JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
const swiper = new Swiper(".mySwiper", {
    slidesPerView: 3,           // pokazuje 3 karty naraz
    spaceBetween: 30,           // odstęp między kartami
    loop: true,                 // zapętlenie
    centeredSlides: false,
    slidesPerGroup: 1,          // przesuwa o 1 kartę
    grabCursor: true,
    autoplay: {
        delay: 3000,            // automatyczne przesuwanie co 3 sekundy
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    breakpoints: { // Responsywność
        0:   { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024:{ slidesPerView: 3 }
    }
});
</script>

</body>
</html>
