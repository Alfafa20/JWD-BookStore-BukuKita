<?php
$pageTitle = 'Akun Saya';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
redirectIfNotLoggedIn();
?>

<main class="container" style="padding-block: 50px !important;">
    <div class="header-section" style="padding-block: 70px; display: flex; flex-direction: column; align-items: center; gap: 20px;">   
        <?php if (isset($_SESSION['user_id'])) {
            echo "<h1>Hallo, " . $_SESSION['user_name'] . "!</h1>";
            echo "<p>Kamu adalah " . $_SESSION['role'] . ".</p>";
        } else {
            echo "No session data found.";
        }
        ?>
        <div style="display: flex; gap: 20px; flex-direction: column; width: 50%">
            <?php 
            if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'){ 
                echo '<button class="btn-custom">
                        <a href="/jwd-bookstore-native/admin/dashboard.php" style="text-decoration: none; color: var(--color-light) !important;">Dashboard Admin →</a>
                </button>';
            } else{
                return;
            }
            ?>
            <button class="btn-custom">
                <a href="/jwd-bookstore-native/pages/cart.php" style="text-decoration: none; color: var(--color-light) !important;">Lihat Keranjang →</a>
            </button>
            <button class="btn-custom">
                <a href="/jwd-bookstore-native/auth/logout.php" style="text-decoration: none; color: var(--color-light) !important;">Log Out →</a>
            </button>
        </div>

    </div>
    
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>