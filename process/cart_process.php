<?php
session_start();
require_once '../config/database.php';
require_once '../functions/cart.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $bookId = $_POST['book_id'];
    $quantity = $_POST['quantity'] ?? 1;
    
    addToCart($bookId, $quantity);
    
    header('Location: ../pages/cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $bookId = $_GET['remove'];
    removeFromCart($bookId);
    
    header('Location: ../pages/cart.php');
    exit;
}

header('Location: ../pages/books.php');
exit;