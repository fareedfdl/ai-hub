<?php
// تمكين عرض الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../db.php';
require_once '../auth_helper.php';
require_once '../functions.php';

// بدء الجلسة إذا لم تكن بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من أن المستخدم مسجل دخوله
requireLogin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // التحقق من البيانات المطلوبة
        if (!isset($_POST['tool_id']) || !isset($_POST['rating'])) {
            throw new Exception("بيانات ناقصة: يرجى تعبئة جميع الحقول المطلوبة.");
        }

        $tool_id = intval($_POST['tool_id']);
        $user_id = $_SESSION['user_id'];
        $rating = intval($_POST['rating']);
        $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

        // التحقق من صحة التقييم
        if ($rating < 1 || $rating > 5) {
            throw new Exception("التقييم يجب أن يكون بين 1 و 5.");
        }

        // التحقق من وجود الأداة
        $stmt = $pdo->prepare("SELECT id, slug FROM tools WHERE id = ?");
        $stmt->execute([$tool_id]);
        $tool = $stmt->fetch();

        if (!$tool) {
            throw new Exception("الأداة غير موجودة.");
        }

        // التحقق من أن المستخدم لم يقيم الأداة من قبل
        $check_stmt = $pdo->prepare("SELECT id FROM reviews WHERE tool_id = ? AND user_id = ?");
        $check_stmt->execute([$tool_id, $user_id]);
        $existing_review = $check_stmt->fetch();

        if ($existing_review) {
            // المستخدم قيم من قبل، تحديث التقييم
            $sql = "UPDATE reviews SET rating = ?, comment = ?, created_at = NOW() WHERE tool_id = ? AND user_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$rating, $comment, $tool_id, $user_id]);
            $action = 'updated';
        } else {
            // إضافة تقييم جديد
            $sql = "INSERT INTO reviews (tool_id, user_id, rating, comment) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tool_id, $user_id, $rating, $comment]);
            $action = 'added';
        }

        // إعادة التوجيه إلى صفحة الأداة مع رسالة نجاح
        $_SESSION['success'] = "تم " . ($action == 'added' ? 'إضافة' : 'تحديث') . " التقييم بنجاح!";
        header("Location: ../../tool.php?slug=" . urlencode($tool['slug']));
        exit();

    } catch (Exception $e) {
        // في حالة حدوث خطأ
        $_SESSION['error'] = $e->getMessage();
        
        // إعادة التوجيه إلى صفحة الأداة إذا كان tool_id موجوداً
        if (isset($tool_id) && isset($tool['slug'])) {
            header("Location: ../../tool.php?slug=" . urlencode($tool['slug']));
        } else {
            header("Location: ../../index.php");
        }
        exit();
    }
} else {
    // إذا لم يكن طلب POST
    header("Location: ../../index.php");
    exit();
}
?>