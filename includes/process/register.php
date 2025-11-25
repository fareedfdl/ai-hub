<?php
require_once '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        session_start();
        $_SESSION['error'] = "البريد الإلكتروني مستخدم بالفعل.";
        header("Location: ../../index.php?page=register");
        exit();
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$username, $email, $password_hash])) {
        session_start();
        $_SESSION['success'] = "تم إنشاء حسابك بنجاح! يمكنك الآن تسجيل الدخول.";
        header("Location: ../../index.php?page=login");
    } else {
        session_start();
        $_SESSION['error'] = "حدث خطأ ما. يرجى المحاولة مرة أخرى.";
        header("Location: ../../index.php?page=register");
    }
    exit();
} else {
    header("Location: ../../index.php?page=register");
    exit();
}
?>