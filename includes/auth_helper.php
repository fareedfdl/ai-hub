<?php
// بدء الجلسة إذا لم تكن بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        
        // استخدام JavaScript للتحويل بدلاً من header()
        echo '<script>window.location.href = "index.php?page=login";</script>';
        exit();
    }
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function requireAdmin() {
    if (!isAdmin()) {
        // استخدام JavaScript للتحويل بدلاً من header()
        echo '<script>alert("ليس لديك صلاحية الوصول إلى هذه الصفحة"); window.location.href = "index.php";</script>';
        exit();
    }
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}
?>