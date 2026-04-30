<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';
require_once __DIR__ . '/functions/book.php';

$books = getLatestBooks(4);
?>

<style>
    .book-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    @media (max-width: 991px) {
        .book-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 575px) {
        .book-grid { grid-template-columns: 1fr; }
    }
</style>

<body>
    <?php include __DIR__ . '/includes/navbar.php';?>
    <div class="container">
        <img class="hero-banner" src="assets/images/lxmel70m5r.avif" alt="">
    </div>
    <div class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important;">
        <div class="row justify-content-md-between">
            <h2 class="header2 col-md-auto">Buku Terbaru</h2>
            <a class="header2 col-md-auto" href="pages/books.php" style="text-decoration:none;">
                <h2>Lihat Semua Katalog →</h2>
            </a>
        </div>
        <div class="book-grid">
                <?php foreach ($books as $book): ?>
                    <div class="loop-card">
                        <div class="card h-100">
                            <img src="<?php echo $book['cover_image']; ?>" class="card-img-top" alt="<?php echo $book['title']; ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo $book['title']; ?></h5>
                                <p class="card-text">Rp <?php echo number_format($book['price'], 0, ',', '.'); ?></p>
                                <a href="../pages/detail.php?id=<?php echo $book['id']; ?>" class="btn-custom text-center mt-auto">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
        </div>
    </div>
    
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script src="assets/js/script.js"></script>
</body>
</html>