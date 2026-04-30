<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    die('Access denied');
}

require_once __DIR__ . '/../config/database.php';

// Get statistics
$statsBooks = $pdo->query("SELECT COUNT(*) as total FROM books")->fetch(PDO::FETCH_ASSOC);
$statsOrders = $pdo->query("SELECT COUNT(*) as total FROM orders")->fetch(PDO::FETCH_ASSOC);
$statsUsers = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch(PDO::FETCH_ASSOC);
$statsRevenue = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status IN ('processing', 'shipped', 'delivered')")->fetch(PDO::FETCH_ASSOC);
?>

<main class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important; padding-block: 50px;">
    <div style="text-align: center;">
        <h1 class="header1">Dashboard Admin</h1>
        <p style="color: #666; margin-top: 10px;">Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
    </div>
    
    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <!-- Total Books -->
        <div style="background: var(--color-primary); color: white; padding: 25px !Important; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 14px; opacity: 0.9; color: var(--color-light)!important;">Total Buku</h3>
            <p style="margin: 15px 0 0 0; font-size: 36px; font-weight: bold;"><?php echo $statsBooks['total']; ?></p>
            <a href="books.php" style="color: white; text-decoration: none; font-size: 12px; margin-top: 10px; display: inline-block;">Kelola Buku →</a>
        </div>
        
        <!-- Total Orders -->
        <div style="background: var(--color-primary); color: white; padding: 25px !Important; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 14px; opacity: 0.9; color: var(--color-light)!important;">Total Pesanan</h3>
            <p style="margin: 15px 0 0 0; font-size: 36px; font-weight: bold;"><?php echo $statsOrders['total']; ?></p>
            <a href="orders.php" style="color: white; text-decoration: none; font-size: 12px; margin-top: 10px; display: inline-block;">Lihat Pesanan →</a>
        </div>
        
        <!-- Total Users -->
        <div style="background: var(--color-primary); color: white; padding: 25px !Important; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 14px; opacity: 0.9; color: var(--color-light)!important;">Total User</h3>
            <p style="margin: 15px 0 0 0; font-size: 36px; font-weight: bold;"><?php echo $statsUsers['total']; ?></p>
            <a href="users.php" style="color: white; text-decoration: none; font-size: 12px; margin-top: 10px; display: inline-block;">Lihat User →</a>
        </div>
        
        <!-- Total Revenue -->
        <div style="background: var(--color-primary); color: white; padding: 25px !Important; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin: 0; font-size: 14px; opacity: 0.9; color: var(--color-light)!important;">Total Pendapatan</h3>
            <p style="margin: 15px 0 0 0; font-size: 24px; font-weight: bold;">Rp <?php echo number_format($statsRevenue['total'] ?? 0, 0, ',', '.'); ?></p>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div style="background: #f5f5f5; padding: 25px !important; border-radius: 8px;">
        <h2 style="margin-top: 0;">Menu Cepat</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px!important;">
            <a href="books.php" style="display: flex; align-items: center; gap: 12px; padding: 15px !important; background: white; border-radius: 6px; text-decoration: none; color: #252525; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s;">
                <div style="font-size: 24px;">📚</div>
                <div>
                    <p style="margin: 0; font-weight: bold;">Kelola Buku</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">Tambah, edit, hapus buku</p>
                </div>
            </a>
            
            <a href="category.php" style="display: flex; align-items: center; gap: 12px; padding: 15px !important; background: white; border-radius: 6px; text-decoration: none; color: #252525; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s;">
                <div style="font-size: 24px;">🏷️</div>
                <div>
                    <p style="margin: 0; font-weight: bold;">Kelola Kategori</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">Tambah, hapus kategori</p>
                </div>
            </a>
            
            <a href="orders.php" style="display: flex; align-items: center; gap: 12px; padding: 15px !important; background: white; border-radius: 6px; text-decoration: none; color: #252525; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s;">
                <div style="font-size: 24px;">📦</div>
                <div>
                    <p style="margin: 0; font-weight: bold;">Kelola Pesanan</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">Update status pesanan</p>
                </div>
            </a>
            
            <a href="users.php" style="display: flex; align-items: center; gap: 12px; padding: 15px !important; background: white; border-radius: 6px; text-decoration: none; color: #252525; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s;">
                <div style="font-size: 24px;">👥</div>
                <div>
                    <p style="margin: 0; font-weight: bold;">Kelola User</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">Lihat data user</p>
                </div>
            </a>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
</body>