<?php
require_once '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin'];

        header("Location: ../../index.php?page=dashboard");
        exit();
    } else {
        session_start();
        $_SESSION['error'] = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
        header("Location: ../../index.php?page=login");
        exit();
    }
} else {
    header("Location: ../../index.php?page=login");
    exit();
}
?>