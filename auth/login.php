<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/user.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Ambil user dari database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // 🔒 SECURITY (WAJIB)
        session_regenerate_id(true);

        // Simpan session utama
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
            header('Location: /jwd-bookstore-native/admin/dashboard.php');
        } else {
            header('Location: /jwd-bookstore-native/index.php');
        }
        exit;

    } else {
        $error = 'Email atau password salah';
    }
}
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container" style="display: flex; flex-direction: column; align-items: center; padding-block: 50px; row-gap:30px;">
        <h1>Masuk</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= $error; ?></p>
        <?php endif; ?>

        <form method="POST" style="display: flex; flex-direction: column; gap: 15px; width: 400px;">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>

        <p>Belum punya akun? 
            <a href="../auth/register.php">Daftar</a>
        </p>
    </main>
</body>
</html>