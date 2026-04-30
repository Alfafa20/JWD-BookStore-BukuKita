<?php
$pageTitle = 'Katalog Buku';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../functions/book.php';
require_once __DIR__ . '/../functions/category.php';

$categories = getAllCategories();

$selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'all';

if ($selectedCategory === 'all') {
    $books = getAllBooks();
} else {
    $books = getBooksByCategory((int)$selectedCategory);
}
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


    display: flex;
    align-items: center;
    gap: 12px;
}

.filters label {
    font-weight: 600;
    font-size: 0.95rem;
    color: #1a1a2e;
    white-space: nowrap;
}

.filters select {
    appearance: none;
    -webkit-appearance: none;
    background-color: #fff;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231a1a2e' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    border: 2px solid #1a1a2e;
    border-radius: 8px;
    padding: 8px 40px 8px 14px !important;
    font-size: 0.9rem;
    font-weight: 500;
    color: #1a1a2e;
    cursor: pointer;
    min-width: 180px;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.filters select:hover,
.filters select:focus {
    border-color: #4a4a8a;
    box-shadow: 0 0 0 3px rgba(74, 74, 138, 0.15);
    outline: none;
}
</style>

<main>
    <div class="container header-section" style="padding-block: 70px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
        <h1 class="header1">Katalog Kami</h1>
    </div>

    <div class="container" style="display: flex; row-gap: 50px !important; flex-direction: column !important;">
        <div class="filters">
            <label for="category-filter">Filter Genre:</label>
            <select id="category-filter" onchange="location = this.value;">
                <option value="?category=all" <?php echo $selectedCategory === 'all' ? 'selected' : ''; ?>>Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                <option value="?category=<?php echo (int)$cat['id']; ?>" <?php echo (string)$selectedCategory === (string)$cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="book-grid">
            <?php if (empty($books)): ?>
                <p class="text-muted">Tidak ada buku dalam kategori ini.</p>
            <?php else: ?>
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
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>