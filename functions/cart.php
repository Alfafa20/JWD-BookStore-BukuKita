<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/book.php';

// Cart functions
function addToCart($bookId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$bookId])) {
        $_SESSION['cart'][$bookId] += $quantity;
    } else {
        $_SESSION['cart'][$bookId] = $quantity;
    }
}

function removeFromCart($bookId) {
    unset($_SESSION['cart'][$bookId]);
}

function getCartItems() {
    global $pdo;
    $cart = $_SESSION['cart'] ?? [];
    $items = [];
    
    foreach ($cart as $bookId => $quantity) {
        $book = getBookById($bookId);
        if ($book) {
            $book['quantity'] = $quantity;
            $items[] = $book;
        }
    }
    
    return $items;
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    return $total;
}