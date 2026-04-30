<?php
$pageTitle = 'Kelola Pesanan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    die('Access denied');
}

require_once __DIR__ . '/../config/database.php';

// Get all orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important;">
    <a href="/jwd-bookstore-native/admin/dashboard.php" class="btn-custom" style="width: fit-content !important;">
        ← Kembali ke Dashboard
    </a>
    <h2>Kelola Pesanan</h2>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" style="padding: 10px!important;">
            <?= $_SESSION['success']; ?>
        </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <!-- Tabel Pesanan -->
    <div>
        <table style="border-collapse: collapse; width: 100%; border: 1px solid #ddd;">
            <thead>
                <tr style="background: var(--color-primary); color: white;">
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">ID Pesanan</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Nama Customer</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Email</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Total (Rp)</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Tanggal Pesan</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) === 0): ?>
                <tr>
                    <td colspan="7" style="padding: 20px !important; text-align: center; border: 1px solid #ddd;">Tidak ada pesanan</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr style="border: 1px solid #ddd;">
                        <td style="padding: 12px !important; border: 1px solid #ddd;">#<?php echo $order['id']; ?></td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($order['user_name']); ?></td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($order['email']); ?></td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; <?php
                                $statusColor = [
                                    'pending' => 'background: #fff3cd; color: #856404;',
                                    'processing' => 'background: #d1ecf1; color: #0c5460;',
                                    'shipped' => 'background: #cfe2ff; color: #084298;',
                                    'delivered' => 'background: #d1e7dd; color: #0f5132;',
                                    'cancelled' => 'background: #f8d7da; color: #842029;'
                                ];
                                echo $statusColor[$order['status']] ?? '';
                            ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo date('d-m-Y H:i', strtotime($order['created_at'])); ?></td>
                        <td style="padding: 12px !important; border: 1px solid #ddd;">
                            <?php if ($order['status'] === 'pending'): ?>
                            <a href="../process/order_process.php?action=mark_paid&id=<?php echo $order['id']; ?>" style="background: #28a745; color: white; padding: 6px 12px !important; border-radius: 4px; text-decoration: none; font-size: 12px; display: inline-block; margin-right: 5px;">Bayar</a>
                            <?php endif; ?>
                            
                            <?php if ($order['status'] === 'processing'): ?>
                            <a href="../process/order_process.php?action=mark_shipped&id=<?php echo $order['id']; ?>" style="background: #17a2b8; color: white; padding: 6px 12px !important; border-radius: 4px; text-decoration: none; font-size: 12px; display: inline-block; margin-right: 5px;">Kirim</a>
                            <?php endif; ?>
                            
                            <?php if ($order['status'] === 'shipped'): ?>
                            <a href="../process/order_process.php?action=mark_delivered&id=<?php echo $order['id']; ?>" style="background: #20c997; color: white; padding: 6px 12px !important; border-radius: 4px; text-decoration: none; font-size: 12px; display: inline-block; margin-right: 5px;">Terima</a>
                            <?php endif; ?>
                            
                            <a href="../process/order_process.php?action=cancel&id=<?php echo $order['id']; ?>" onclick="return confirm('Yakin batalkan pesanan ini?');" style="background: #dc3545; color: white; padding: 6px 12px !important; border-radius: 4px; text-decoration: none; font-size: 12px; display: inline-block;">Batalkan</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>