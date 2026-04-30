<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/user.php';
require_once __DIR__ . '/../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Email already exists';
        } else {
            if (registerUser(['name' => $name, 'email' => $email, 'password' => $password])) {
                header('Location: login.php');
                exit;
            } else {
                $error = 'Registration failed';
            }
        }
    }
}
?>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    <main class="container" style="display: flex; flex-direction: column; align-items: center; padding-block: 50px !important; row-gap:30px;">
        <h1>Daftar Akun</h1>
        
        <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px; width: 400px;">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>
        
        <p>Sudah punya akun? <a href="../auth/login.php">Masuk</a></p>
    </main>
</body>
</html>