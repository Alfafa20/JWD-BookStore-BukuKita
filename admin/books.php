<?php
$pageTitle = 'Kelola Buku';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    die('Access denied');
}

require_once __DIR__ . '/../functions/book.php';
require_once __DIR__ . '/../functions/category.php';

$books = getAllBooks();
$categories = getAllCategories();
$editBook = null;

if (isset($_GET['edit'])) {
    $editBook = getBookById($_GET['edit']);
}
?>

<main class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important;">
    <a href="/jwd-bookstore-native/admin/dashboard.php" class="btn-custom" style="width: fit-content !important;">
        ← Kembali ke Dashboard
    </a>
    <h2>Kelola Buku</h2>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" style="padding: 10px!important;">
            <?= $_SESSION['success']; ?>
        </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" style="padding: 10px!important;">
            <?= $_SESSION['error']; ?>
        </div>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <!-- Form Tambah/Edit Buku -->
    <div style="background: #f5f5f5; padding: 20px; border-radius: 8px; padding:20px!important;">
        <h3><?php echo $editBook ? 'Edit Buku' : 'Tambah Buku Baru'; ?></h3>
        <form action="../process/book_process.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px; max-width: 600px;">
            <?php if ($editBook): ?>
            <input type="hidden" name="id" value="<?php echo $editBook['id']; ?>">
            <input type="hidden" name="action" value="edit">
            <?php else: ?>
            <input type="hidden" name="action" value="add">
            <?php endif; ?>
            
            <div>
                <label>Judul Buku *</label>
                <input type="text" name="title" value="<?php echo $editBook['title'] ?? ''; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <label>Penulis *</label>
                <input type="text" name="author" value="<?php echo $editBook['author'] ?? ''; ?>" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <label>Kategori *</label>
                <select name="category_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($editBook && $editBook['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo $cat['name']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label>Harga *</label>
                <input type="number" name="price" value="<?php echo $editBook['price'] ?? ''; ?>" step="0.01" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <label>Deskripsi Singkat</label>
                <textarea name="description" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; height: 100px;"><?php echo $editBook['description'] ?? ''; ?></textarea>
            </div>
            
            <div>
                <label>Cover Image</label>
                <input type="file" name="cover_image" accept="image/*" style="padding: 8px;">
                <?php if ($editBook && $editBook['cover_image']): ?>
                <p style="font-size: 12px; color: #666;">Current: <?php echo basename($editBook['cover_image']); ?></p>
                <?php endif; ?>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background: var(--color-primary); color: white; padding: 10px 20px !important; border: none; border-radius: 4px; cursor: pointer;">
                    <?php echo $editBook ? 'Update Buku' : 'Tambah Buku'; ?>
                </button>
                <?php if ($editBook): ?>
                <a href="books.php" style="padding: 10px 20px !important; background: var(--color-light); border-radius: 4px; text-decoration: none; color: var(--color-primary);">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- Tabel Buku -->
    <div>
        <h3>Daftar Buku</h3>
        <table style="border-collapse: collapse; width: 100%; border: 1px solid #ddd;">
            <thead>
                <tr style="background: var(--color-primary); color: white;">
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Judul</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Penulis</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Kategori</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Harga</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr style="border: 1px solid #ddd;">
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $book['id']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $book['title']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $book['author']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">
                        <?php 
                        $cat = getCategoryById($book['category_id']);
                        echo $cat ? $cat['name'] : '-';
                        ?>
                    </td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">Rp <?php echo number_format($book['price'], 0, ',', '.'); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">
                        <a href="?edit=<?php echo $book['id']; ?>" style="color: #0066cc; text-decoration: none; margin-right: 10px;">Edit</a>
                        <a href="../process/book_process.php?action=delete&id=<?php echo $book['id']; ?>" onclick="return confirm('Yakin hapus buku ini?');" style="color: #cc0000; text-decoration: none;">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>