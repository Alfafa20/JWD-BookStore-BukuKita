<?php
session_start();
$pageTitle = 'Keranjang';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../functions/cart.php';

$cartItems = getCartItems();
$cartTotal = getCartTotal();
?>

<main class="container" style="padding-block: 50px !important;">
    <div class="header-section" style="padding-block: 70px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
        <h1 class="header1">Keranjang Anda</h1>
        <?php if (empty($cartItems)): ?>
        <p>Keranjang Anda kosong, Yuk Belanja!.</p>
        <button class="btn-custom">
            <a href="books.php" style="text-decoration: none; color: var(--color-light) !important;">Lihat Katalog Buku →</a>
        </button>
    </div>



    <?php else: ?>
    <div>
        <table style="border-collapse: collapse; width: 100%; border: 1px solid #ddd;">
            <thead>
                <tr style="background: var(--color-primary); color: white;">
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Buku</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Harga</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Jumlah</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Subtotal</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                <tr style="border: 1px solid #ddd;">
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($item['title']); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $item['quantity']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">Rp<?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">
                        <a href="../process/cart_process.php?remove=<?php echo $item['id']; ?>"
                           onclick="return confirm('Hapus buku ini dari keranjang?');"
                           style="background: #dc3545; color: white; padding: 6px 12px !important; border-radius: 4px; text-decoration: none; font-size: 12px; display: inline-block;">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px !important;">
        <h3>Total: Rp<?php echo number_format($cartTotal, 0, ',', '.'); ?></h3>
        <a href="checkout.php" class="btn-custom" style="text-decoration: none; color: var(--color-light) !important;">
            Lanjut Checkout →
        </a>
    </div>

    <?php endif; ?>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>