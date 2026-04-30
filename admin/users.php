<?php
$pageTitle = 'Kelola User';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    die('Access denied');
}

require_once __DIR__ . '/../functions/user.php';

// Get all users
$pdo = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
$stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id asc");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container" style="display: flex;row-gap: 50px !important; flex-direction: column !important;">
    <a href="/jwd-bookstore-native/admin/dashboard.php" class="btn-custom" style="width: fit-content !important;">
        ← Kembali ke Dashboard
    </a>
    <h2>Kelola User</h2>
    <p style="color: #666; font-size: 14px;">Mode Read-Only - Anda hanya dapat melihat data user</p>
    
    <!-- Tabel User -->
    <div>
        <table style="border-collapse: collapse; width: 100%; border: 1px solid #ddd;">
            <thead>
                <tr style="background: var(--color-primary); color: white;">
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Nama</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Email</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Role</th>
                    <th style="padding: 12px !important; text-align: left; border: 1px solid #ddd;">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr style="border: 1px solid #ddd;">
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo $user['id']; ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['name']); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td style="padding: 12px !important; border: 1px solid #ddd;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; <?php echo $user['role'] === 'admin' ? 'background: #ffebee; color: #c62828;' : 'background: #e8f5e9; color: #2e7d32;'; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </td>
                    <td style="padding: 12px; border: 1px solid #ddd;"><?php echo date('d-m-Y H:i', strtotime($user['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>