<?php
$pageTitle = 'Pesanan Berhasil Dibuat';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/order.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    header('Location: books.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: books.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT oi.*, b.title, b.author 
    FROM order_items oi 
    JOIN books b ON oi.book_id = b.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container" style="padding-top: 50px !important; padding-bottom: 50px !important;">
    <div style="max-width: 800px; margin: 0 auto !important;">

        <!-- Banner Sukses -->
        <div style="background: #d4edda !important; padding: 30px !important; border-radius: 8px !important; margin-bottom: 30px !important; border: 2px solid #28a745 !important; text-align: center !important;">
            <h1 style="color: #28a745 !important; margin-top: 0 !important; margin-bottom: 10px !important; font-size: 2rem !important; font-weight: 700 !important;">✓ Pesanan Berhasil Dibuat!</h1>
            <p style="font-size: 16px !important; color: #155724 !important; margin: 0 !important;">Terima kasih telah berbelanja di Toko Buku Kami</p>
        </div>

        <!-- Detail Pesanan -->
        <div style="background: var(--color-light) !important; padding: 30px !important; border-radius: 8px !important; margin-bottom: 30px !important;">
            <h2 style="margin-top: 0 !important; margin-bottom: 20px !important; text-align: center !important; color: var(--color-primary) !important; font-size: 1.5rem !important; font-weight: 700 !important;">Detail Pesanan</h2>

            <!-- Grid Info Pesanan -->
            <div style="display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 20px !important; margin-bottom: 20px !important; padding-bottom: 20px !important; border-bottom: 2px solid var(--color-primary) !important;">
                <div>
                    <p style="margin: 0 0 4px 0 !important; color: #666 !important; font-size: 13px !important;">Nomor Pesanan</p>
                    <p style="margin: 0 !important; font-size: 18px !important; font-weight: bold !important;">#<?php echo str_pad($orderId, 6, '0', STR_PAD_LEFT); ?></p>
                </div>
                <div>
                    <p style="margin: 0 0 4px 0 !important; color: #666 !important; font-size: 13px !important;">Tanggal Pesanan</p>
                    <p style="margin: 0 !important; font-size: 18px !important; font-weight: bold !important;"><?php echo date('d-m-Y H:i', strtotime($order['created_at'])); ?></p>
                </div>
                <div>
                    <p style="margin: 0 0 4px 0 !important; color: #666 !important; font-size: 13px !important;">Status Pembayaran</p>
                    <p style="margin: 0 !important;">
                        <span style="display: inline-block !important; padding: 5px 12px !important; background: #ffc107 !important; color: white !important; border-radius: 20px !important; font-weight: bold !important; font-size: 13px !important;">
                            MENUNGGU PEMBAYARAN
                        </span>
                    </p>
                </div>
                <div>
                    <p style="margin: 0 0 4px 0 !important; color: #666 !important; font-size: 13px !important;">Total Pesanan</p>
                    <p style="margin: 0 !important; font-size: 18px !important; font-weight: bold !important; color: var(--color-primary) !important;">Rp<?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                </div>
            </div>

            <!-- Tabel Daftar Barang -->
            <h3 style="margin-top: 0 !important; margin-bottom: 15px !important; font-size: 1.1rem !important; font-weight: 600 !important;">Daftar Barang</h3>
            <table style="width: 100% !important; border-collapse: collapse !important; margin-bottom: 0 !important;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--color-primary) !important;">
                        <th style="text-align: left !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important; font-weight: 600 !important;">Nama Buku</th>
                        <th style="text-align: center !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important; font-weight: 600 !important;">Jumlah</th>
                        <th style="text-align: right !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important; font-weight: 600 !important;">Harga</th>
                        <th style="text-align: right !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important; font-weight: 600 !important;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                    <tr style="border-bottom: 1px solid #ddd !important;">
                        <td style="padding: 10px 8px !important; border: none !important; vertical-align: middle !important;">
                            <strong><?php echo htmlspecialchars($item['title']); ?></strong><br>
                            <small style="color: #666 !important;">oleh <?php echo htmlspecialchars($item['author']); ?></small>
                        </td>
                        <td style="text-align: center !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;"><?php echo $item['quantity']; ?></td>
                        <td style="text-align: right !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;">Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td style="text-align: right !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;">Rp<?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right !important; margin-top: 20px !important; padding-top: 20px !important; border-top: 2px solid var(--color-primary) !important;">
                <h2 style="color: var(--color-primary) !important; margin: 0 !important; font-size: 1.5rem !important; font-weight: 700 !important;">
                    Total: Rp<?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                </h2>
            </div>
        </div>

        <!-- Langkah Selanjutnya -->
        <div style="background: #e7f3ff !important; padding: 20px !important; border-radius: 8px !important; margin-bottom: 30px !important; border-left: 4px solid #0066cc !important;">
            <h3 style="margin-top: 0 !important; margin-bottom: 12px !important; color: #0066cc !important; font-size: 1.1rem !important; font-weight: 600 !important;">📌 Langkah Selanjutnya</h3>
            <ol style="text-align: left !important; color: #0066cc !important; margin: 0 !important; padding-left: 20px !important;">
                <li style="margin-bottom: 10px !important;">
                    <strong>Lakukan Pembayaran</strong> ke nomor rekening yang sudah diberikan di halaman checkout
                </li>
                <li style="margin-bottom: 10px !important;">
                    <strong>Cantumkan Referensi:</strong> Nomor pesanan <strong>#<?php echo str_pad($orderId, 6, '0', STR_PAD_LEFT); ?></strong> di catatan transfer
                </li>
                <li style="margin-bottom: 10px !important;">
                    <strong>Tunggu Konfirmasi</strong> — Tim kami akan mengkonfirmasi pembayaran dalam 1x24 jam
                </li>
                <li style="margin-bottom: 0 !important;">
                    <strong>Pengiriman</strong> akan dilakukan setelah pembayaran dikonfirmasi
                </li>
            </ol>
        </div>

        <!-- Tips Pembayaran -->
        <div style="background: #fff3cd !important; padding: 20px !important; border-radius: 8px !important; margin-bottom: 30px !important; border-left: 4px solid #ffc107 !important;">
            <h3 style="margin-top: 0 !important; margin-bottom: 12px !important; color: #856404 !important; font-size: 1.1rem !important; font-weight: 600 !important;">💡 Tips Pembayaran</h3>
            <ul style="text-align: left !important; color: #856404 !important; margin: 0 !important; padding-left: 20px !important;">
                <li style="margin-bottom: 6px !important;">Pastikan nama pengirim sesuai dengan data akun Anda</li>
                <li style="margin-bottom: 6px !important;">Jangan lupa sertakan nomor pesanan di catatan transfer</li>
                <li style="margin-bottom: 6px !important;">Simpan bukti transfer untuk referensi</li>
                <li style="margin-bottom: 0 !important;">Hubungi customer service jika ada pertanyaan</li>
            </ul>
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex !important; gap: 10px !important; justify-content: center !important; align-items: center !important;">
            <a href="books.php" style="padding: 12px 30px !important; background: var(--color-primary) !important; color: white !important; text-decoration: none !important; border-radius: 5px !important; font-weight: bold !important; font-size: 15px !important; display: inline-block !important;">
                ← Lanjut Belanja
            </a>
            <a href="account.php" style="padding: 12px 30px !important; background: #666 !important; color: white !important; text-decoration: none !important; border-radius: 5px !important; font-weight: bold !important; font-size: 15px !important; display: inline-block !important;">
                Lihat Status Pesanan →
            </a>
        </div>

    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>