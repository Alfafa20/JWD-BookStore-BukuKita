<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/book.php';

// Check admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /jwd-bookstore-native/auth/login.php');
    exit;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? null);
$baseDir = __DIR__ . '/../assets/images/books/';

// Create directory if not exists
if (!is_dir($baseDir)) {
    mkdir($baseDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
        $title = htmlspecialchars($_POST['title']);
        $author = htmlspecialchars($_POST['author']);
        $description = htmlspecialchars($_POST['description'] ?? '');
        $price = floatval($_POST['price']);
        $category_id = intval($_POST['category_id']);
        
        $coverImage = '';
        
        // Handle image upload
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['cover_image'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $filePath = $baseDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $coverImage = 'assets/images/books/' . $filename;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO books (title, author, description, price, category_id, cover_image, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt->execute([$title, $author, $description, $price, $category_id, $coverImage])) {
            $_SESSION['success'] = 'Buku berhasil ditambahkan';
        }
        
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $title = htmlspecialchars($_POST['title']);
        $author = htmlspecialchars($_POST['author']);
        $description = htmlspecialchars($_POST['description'] ?? '');
        $price = floatval($_POST['price']);
        $category_id = intval($_POST['category_id']);
        
        // Get existing book
        $existingBook = getBookById($id);
        $coverImage = $existingBook['cover_image'];
        
        // Handle image upload
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['cover_image'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $filePath = $baseDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                // Delete old image
                if ($existingBook['cover_image'] && file_exists(__DIR__ . '/../' . $existingBook['cover_image'])) {
                    unlink(__DIR__ . '/../' . $existingBook['cover_image']);
                }
                $coverImage = '/jwd-bookstore-native/assets/images/books/' . $filename;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, description = ?, price = ?, category_id = ?, cover_image = ?, updated_at = NOW() WHERE id = ?");
        if ($stmt->execute([$title, $author, $description, $price, $category_id, $coverImage, $id])) {
            $_SESSION['success'] = 'Buku berhasil diupdate';
        }
    }
}

// Handle delete
if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $book = getBookById($id);
    
    // Delete image
    if ($book['cover_image'] && file_exists(__DIR__ . '/../' . $book['cover_image'])) {
        unlink(__DIR__ . '/../' . $book['cover_image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = 'Buku berhasil dihapus';
    }
}

header('Location: /jwd-bookstore-native/admin/books.php');
exit;