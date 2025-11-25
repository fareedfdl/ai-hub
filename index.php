<?php
// تمكين عرض الأخطاء للتصحيح
error_reporting(E_ALL);
ini_set('display_errors', 1);

// بدء الجلسة إذا لم تكن بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth_helper.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';

// ========== معالجة جميع الطلبات قبل أي إخراج ==========

// معالجة حذف الأداة من المدير
if (isset($_GET['delete_tool'])) {
    // التحقق من أن المستخدم مدير
    if (!isAdmin()) {
        $_SESSION['error'] = "ليس لديك صلاحية حذف الأدوات";
        header("Location: index.php?page=login");
        exit();
    }
    
    $tool_id = intval($_GET['delete_tool']);
    try {
        $stmt = $pdo->prepare("DELETE FROM tools WHERE id = ?");
        $stmt->execute([$tool_id]);
        $_SESSION['success'] = "تم حذف الأداة بنجاح!";
    } catch (Exception $e) {
        $_SESSION['error'] = "حدث خطأ أثناء حذف الأداة: " . $e->getMessage();
    }
    header("Location: index.php?page=admin");
    exit();
}

// معالجة طلبات POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add_favorite') {
        if (!isLoggedIn()) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'يجب تسجيل الدخول أولاً']);
            exit();
        }
        
        $tool_id = $_POST['tool_id'];
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("INSERT IGNORE INTO favorites (user_id, tool_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $tool_id]);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'added']);
        exit();
    }

    if ($action === 'remove_favorite') {
        if (!isLoggedIn()) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'يجب تسجيل الدخول أولاً']);
            exit();
        }
        
        $tool_id = $_POST['tool_id'];
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND tool_id = ?");
        $stmt->execute([$user_id, $tool_id]);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'removed']);
        exit();
    }
}

// ========== التحقق من الصلاحيات قبل عرض الصفحات ==========

// الصفحات التي تتطلب تسجيل الدخول
$protected_pages = ['dashboard', 'submit', 'favorites'];
if (in_array($page, $protected_pages) && !isLoggedIn()) {
    $_SESSION['redirect_url'] = "index.php?page=$page";
    header("Location: index.php?page=login");
    exit();
}

// الصفحات التي تتطلب صلاحية مدير
$admin_pages = ['admin'];
if (in_array($page, $admin_pages) && !isAdmin()) {
    $_SESSION['error'] = "ليس لديك صلاحية الوصول إلى هذه الصفحة";
    header("Location: index.php");
    exit();
}

// ========== بدء إخراج HTML ==========
include 'templates/header.php';

// عرض الصفحات
switch ($page) {
    case 'login': 
        include 'templates/login-form.php'; 
        break;
    case 'register': 
        include 'templates/register-form.php'; 
        break;
    case 'dashboard': 
        include 'templates/dashboard.php'; 
        break;
    case 'submit': 
        include 'templates/submit-tool.php'; 
        break;
    case 'admin': 
        include 'templates/admin_dashboard.php'; 
        break;
    case 'favorites': 
        include 'templates/favorites.php'; 
        break;
    default:
        $categories = getCategories($pdo);
        $featuredTools = getFeaturedTools($pdo);
        include 'templates/homepage.php';
        break;
}

include 'templates/footer.php';
?>