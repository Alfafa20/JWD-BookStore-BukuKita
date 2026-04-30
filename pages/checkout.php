<?php
$pageTitle = 'Checkout';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../functions/cart.php';
require_once __DIR__ . '/../functions/order.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$cartItems = getCartItems();
$cartTotal = getCartTotal();

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = createOrder($_SESSION['user_id'], $cartItems, $cartTotal);
    unset($_SESSION['cart']);
    header('Location: order_success.php?id=' . $orderId);
    exit;
}
?>

<main class="container" style="padding-top: 50px !important; padding-bottom: 50px !important;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="margin-bottom: 30px !important; font-size: 2rem !important; font-weight: 700 !important;">Ringkasan Pesanan</h1>

        <!-- Tabel Detail Pesanan -->
        <div style="background: var(--color-light); padding: 20px !important; border-radius: 8px !important; margin-bottom: 30px !important;">
            <h3 style="margin-bottom: 20px !important; font-size: 1.25rem !important; font-weight: 600 !important;">Detail Barang Pesanan</h3>

            <table style="width: 100% !important; border-collapse: collapse !important; margin-bottom: 0 !important;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--color-primary) !important;">
                        <th style="text-align: left !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important;">Nama Buku</th>
                        <th style="text-align: center !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important;">Jumlah</th>
                        <th style="text-align: right !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important;">Harga</th>
                        <th style="text-align: right !important; padding: 10px 8px !important; background: transparent !important; border: none !important; color: inherit !important;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                    <tr style="border-bottom: 1px solid #ddd !important;">
                        <td style="padding: 10px 8px !important; border: none !important; vertical-align: middle !important;"><?php echo htmlspecialchars($item['title']); ?></td>
                        <td style="text-align: center !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;"><?php echo $item['quantity']; ?></td>
                        <td style="text-align: right !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;">Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                        <td style="text-align: right !important; padding: 10px 8px !important; border: none !important; vertical-align: middle !important;">Rp<?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right !important; margin-top: 20px !important; padding-top: 20px !important; border-top: 2px solid var(--color-primary) !important;">
                <h2 style="color: var(--color-primary) !important; font-size: 1.5rem !important; font-weight: 700 !important; margin: 0 !important;">
                    Total: Rp<?php echo number_format($cartTotal, 0, ',', '.'); ?>
                </h2>
            </div>
        </div>

        <!-- Instruksi Pembayaran -->
        <div style="background: #fff3cd !important; padding: 20px !important; border-radius: 8px !important; margin-bottom: 30px !important; border-left: 4px solid #ffc107 !important;">
            <h3 style="margin-top: 0 !important; margin-bottom: 12px !important; color: #856404 !important; font-size: 1.15rem !important; font-weight: 600 !important;">📋 Instruksi Pembayaran</h3>
            <p style="margin-bottom: 15px !important; color: #856404 !important; font-size: 14px !important;">Silakan transfer total pesanan ke salah satu rekening berikut:</p>

            <div style="background: white !important; padding: 15px !important; border-radius: 5px !important; margin-bottom: 12px !important;">
                <h4 style="margin-top: 0 !important; margin-bottom: 8px !important; font-size: 1rem !important; font-weight: 600 !important;">Bank BCA</h4>
                <p style="margin: 5px 0 !important; font-size: 14px !important;"><strong>No. Rekening: 1234567890</strong></p>
                <p style="margin: 5px 0 !important; font-size: 13px !important; color: #666 !important;">Atas Nama: Toko Buku Kami</p>
            </div>

            <div style="background: white !important; padding: 15px !important; border-radius: 5px !important; margin-bottom: 12px !important;">
                <h4 style="margin-top: 0 !important; margin-bottom: 8px !important; font-size: 1rem !important; font-weight: 600 !important;">Bank Mandiri</h4>
                <p style="margin: 5px 0 !important; font-size: 14px !important;"><strong>No. Rekening: 0987654321</strong></p>
                <p style="margin: 5px 0 !important; font-size: 13px !important; color: #666 !important;">Atas Nama: Toko Buku Kami</p>
            </div>

            <p style="font-size: 13px !important; color: #856404 !important; margin-top: 15px !important; margin-bottom: 0 !important; line-height: 1.8 !important;">
                ✓ Pesanan akan dikonfirmasi setelah pembayaran diterima<br>
                ✓ Mohon cantumkan nama & nomor pesanan di catatan transfer
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex !important; gap: 10px !important; justify-content: space-between !important; align-items: center !important;">
            <a href="cart.php" style="text-decoration: none !important; color: var(--color-primary) !important; font-size: 15px !important; align-self: center !important;">
                ← Kembali ke Keranjang
            </a>
            <form method="POST" style="margin: 0 !important;">
                <button type="submit" style="padding: 12px 30px !important; background: var(--color-primary) !important; color: white !important; border: none !important; border-radius: 5px !important; cursor: pointer !important; font-size: 16px !important; font-weight: bold !important; line-height: normal !important;">
                    ✓ Konfirmasi Pesanan
                </button>
            </form>
        </div>

    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>