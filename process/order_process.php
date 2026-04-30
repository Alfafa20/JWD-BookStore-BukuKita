<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions/order.php';
require_once __DIR__ . '/../functions/cart.php';

// Handle admin order status update
if (isset($_GET['action']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $action = $_GET['action'];
    $orderId = intval($_GET['id']);
    
    $statusMap = [
        'mark_paid' => 'processing',
        'mark_shipped' => 'shipped',
        'mark_delivered' => 'delivered',
        'cancel' => 'cancelled'
    ];
    
    if (isset($statusMap[$action])) {
        $newStatus = $statusMap[$action];
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
        if ($stmt->execute([$newStatus, $orderId])) {
            $_SESSION['success'] = 'Status pesanan berhasil diupdate';
        }
    }
    
    header('Location: /jwd-bookstore-native/admin/orders.php');
    exit;
}

// Handle customer checkout
if (!isLoggedIn()) {
    header('Location: /jwd-bookstore-native/auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartItems = getCartItems();
    $cartTotal = getCartTotal();
    
    if (empty($cartItems)) {
        die('Cart is empty');
    }
    
    $orderId = createOrder($_SESSION['user_id'], $cartItems, $cartTotal);
    unset($_SESSION['cart']);
    
    header('Location: /jwd-bookstore-native/pages/order_success.php?id=' . $orderId);
    exit;
}

header('Location: /jwd-bookstore-native/pages/checkout.php');
exit;