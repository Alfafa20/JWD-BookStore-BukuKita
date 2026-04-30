<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/category.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /jwd-bookstore-native/auth/login.php');
    exit;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? null);

// ADD CATEGORY
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
        $name = htmlspecialchars($_POST['name']);
        $description = htmlspecialchars($_POST['description'] ?? '');

        $stmt = $pdo->prepare("INSERT INTO categories (name, description, created_at) VALUES (?, ?, NOW())");

        if ($stmt->execute([$name, $description])) {
            $_SESSION['success'] = 'Kategori berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan kategori';
        }
    }
}

// DELETE CATEGORY
if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");

    if ($stmt->execute([$id])) {
        $_SESSION['success'] = 'Kategori berhasil dihapus';
    } else {
        $_SESSION['error'] = 'Gagal menghapus kategori';
    }
}

header('Location: /jwd-bookstore-native/admin/category.php');
exit;