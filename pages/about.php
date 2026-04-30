<?php
$pageTitle = 'Tentang Kami';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container header-section" style="padding-block: 70px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
    <h1 class="header1">Tentang Kami</h1>
</div>
<div class="container row image-section align-items-center">
    <div class="col" style="display:flex; flex-direction:column;gap: 20px;">
        <h2 class="header2">Kenal Lebih Dekat Dengan Kami</h2>
        <p class="paragraph">Menjadi toko buku online terkemuka yang menyediakan berbagai pilihan buku berkualitas untuk semua kalangan, serta memberikan pengalaman berbelanja yang mudah dan menyenangkan.</p>
    </div>
    <div class="col img-abt">
    </div>
</div>
<div class="container row image-section align-items-center">
    <div class="col img-abt-2">
    </div>
        <div class="col" style="display:flex; flex-direction:column;gap: 20px;">
            <h2 class="header2">Menyediakan yang Terbaik Untuk Anda</h2>
            <p class="paragraph">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et lectus libero. Donec ut malesuada sem. Pellentesque turpis urna, dignissim id elit vitae, viverra convallis dui. Aenean lobortis, sem eget luctus maximus, dui libero eleifend nisi, a volutpat orci nunc id lacus. Ut posuere sagittis urna, vel vestibulum ex sodales et. Sed dapibus lectus quis velit viverra porta. Nullam at tellus posuere, varius tortor eu, vestibulum ante. Aenean semper justo non euismod elementum. Integer ut justo a odio dapibus mattis.
</p>
        </div>
</div>

<div class="container header-section" style="padding-block: 70px; display: flex; flex-direction: column; align-items: center; gap: 20px; background-color: var(--color-primary);">
    <h2 class="header2" style="color: var(--color-light) !important;">Temukan Semua Buku Kesukaan Anda di sini!</h2>
    <button class="btn-custom">
        <a href="/jwd-bookstore-native/pages/books.php" style="text-decoration: none; color: var(--color-light) !important;">Lihat Katalog Buku →</a>
    </button>

</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>