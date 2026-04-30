<?php
require_once __DIR__ . '/../config/database.php';

// Book functions
function getAllBooks() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBookById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getBooksByCategory($categoryId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM books WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLatestBooks($limit = 4) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM books ORDER BY created_at DESC LIMIT ?");
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}