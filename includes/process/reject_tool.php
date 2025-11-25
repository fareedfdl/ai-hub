<?php
// تأكد من عدم وجود أي مسافات أو إخراج قبل هذا السطر
require_once '../db.php';
require_once '../auth_helper.php';
require_once '../functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = $_POST['submission_id'];
    
    try {
        // جلب بيانات الإرسال
        $stmt = $pdo->prepare("SELECT * FROM submissions WHERE id = ?");
        $stmt->execute([$submission_id]);
        $submission = $stmt->fetch();

        if ($submission) {
            // تحديث حالة الإرسال إلى rejected
            $update_stmt = $pdo->prepare("UPDATE submissions SET status = 'rejected' WHERE id = ?");
            $update_stmt->execute([$submission_id]);
            
            $_SESSION['success'] = "تم رفض الأداة '" . $submission['tool_name'] . "' بنجاح!";
        } else {
            $_SESSION['error'] = "لم يتم العثور على الإرسال المطلوب.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "حدث خطأ أثناء رفض الأداة: " . $e->getMessage();
    }
    
    header("Location: ../../index.php?page=admin");
    exit();
} else {
    header("Location: ../../index.php?page=admin");
    exit();
}
?>