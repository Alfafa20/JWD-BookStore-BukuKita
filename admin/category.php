<?php
$pageTitle = 'Kelola Kategori';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    die('Access denied');
}

require_once __DIR__ . '/../functions/category.php';
$categories = getAllCategories();
?>

<main class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important;">
    <a href="/jwd-bookstore-native/admin/dashboard.php" class="btn-custom" style="width: fit-content !important;">
        ← Kembali ke Dashboard
    </a>
    <h2>Kelola Kategori</h2>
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
    
    <!-- Form Tambah Kategori -->
    <div style="background: #f5f5f5; padding: 20px !important; border-radius: 8px;">
        <h3>Tambah Kategori Baru</h3>
        <form action="../process/category_process.php" method="POST" style="display: flex; flex-direction: column; gap: 15px; max-width: 400px;">
            <input type="hidden" name="action" value="add">
            
            <div>
                <label>Nama Kategori *</label>
                <input type="text" name="name" placeholder="Contoh: Fiction, Science, History" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div>
                <label>Deskripsi (Opsional)</label>
                <textarea name="description" placeholder="Deskripsi singkat tentang kategori ini" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; height: 80px;"></textarea>
            </div>
            
            <button type="submit" style="background: var(--color-primary); color: white; padding: 10px 20px !important; border: none; border-radius: 4px; cursor: pointer; align-self: flex-start;">
                Tambah Kategori
            </button>
        </form>
    </div>
    
    <!-- Tabel Kategori -->
    <div>
        <h3>Daftar Kategori</h3>
        <table style="border-collapse: collapse; width: 100%; border: 1px solid #ddd;">
            <thead>
                <tr style="background: var(--color-primary); color: white;">
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Nama Kategori</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Deskripsi</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr style="border: 1px solid #ddd;">
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $cat['id']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($cat['description'] ?? '-'); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">
                        <a href="../process/category_process.php?action=delete&id=<?php echo $cat['id']; ?>" onclick="return confirm('Yakin hapus kategori ini?');" style="color: #cc0000; text-decoration: none;">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>