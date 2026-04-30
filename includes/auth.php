<?php
session_start();

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Check if admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if regular user
 */
function isUser() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

/**
 * Get role
 */
function getUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get user name
 */
function getUserName() {
    return $_SESSION['user_name'] ?? null;
}

/**
 * Get user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Redirect if not logged in
 */
function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: /jwd-bookstore-native/auth/login.php');
        exit;
    }
}

/**
 * Redirect if not admin
 */
function redirectIfNotAdmin() {
    if (!isAdmin()) {
        header('Location: /jwd-bookstore-native/index.php');
        exit;
    }
}

/**
 * Redirect based on role
 */
function redirectByRole() {
    if (isAdmin()) {
        header('Location: /jwd-bookstore-native/admin/dashboard.php');
    } else {
        header('Location: /jwd-bookstore-native/index.php');
    }
    exit;
}