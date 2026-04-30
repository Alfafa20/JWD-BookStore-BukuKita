<?php
$pageTitle = 'Detail Buku';
require_once '../includes/header.php';
include_once '../includes/navbar.php';
require_once '../functions/book.php';

$bookId = $_GET['id'] ?? null;
$book = $bookId ? getBookById($bookId) : null;
?>
<main class="container" style="display: flex;flex-direction: column; gap: 20px;">
        <a href="books.php" class="" style="text-decoration: none;color: var(--color-primary);">
            ← Kembali
        </a>
    <div class="row" style="column-gap: 50px;">
        <?php if ($book): ?>
        <img class="col-4" src="<?php echo $book['cover_image']; ?>" alt="<?php echo $book['title']; ?>" style="max-width: 200px;">
        <div class="col" style="display:flex; flex-direction: column; justify-content: space-between;">
            <div>
                <p class="text">Penulis: <?php echo $book['author']; ?></p>
                <h2><?php echo $book['title']; ?></h2>
                <p style="padding-block: 20px !important;">Deskripsi: <?php echo $book['description']; ?></p>                
            </div>
            <div>
                <h3>Harga: Rp<?php echo number_format($book['price'], 0, ',', '.'); ?></h3>

                <form action="../process/cart_process.php" method="POST" style="align-self:flex-end; margin-block: 20px !important;">
                    <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="submit" name="add_to_cart">Tambah ke Keranjang</button>
                </form>
            </div>
        </div>
    </div>

    <?php else: ?>
    <p>Book not found.</p>
    <?php endif; ?>
</main>

<?php include_once '../includes/footer.php'; ?>