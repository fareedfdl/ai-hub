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
            // إنشاء slug
            $slug = createSlug($submission['tool_name']);
            
            // التحقق من أن الـ slug غير مكرر
            $check_stmt = $pdo->prepare("SELECT id FROM tools WHERE slug = ?");
            $check_stmt->execute([$slug]);
            if ($check_stmt->fetch()) {
                $slug .= '-' . rand(1000, 9999);
            }

            // إضافة الأداة إلى جدول tools
            $sql = "INSERT INTO tools (name, slug, description, url, image_path, category_id, submitted_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $submission['tool_name'], 
                $slug, 
                $submission['tool_description'], 
                $submission['tool_url'], 
                $submission['image_path'], 
                $submission['category_id'], 
                $submission['submitted_by']
            ]);
            
            // تحديث حالة الإرسال إلى approved
            $update_stmt = $pdo->prepare("UPDATE submissions SET status = 'approved' WHERE id = ?");
            $update_stmt->execute([$submission_id]);
            
            $_SESSION['success'] = "تمت الموافقة على الأداة '" . $submission['tool_name'] . "' بنجاح!";
        } else {
            $_SESSION['error'] = "لم يتم العثور على الإرسال المطلوب.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "حدث خطأ أثناء الموافقة على الأداة: " . $e->getMessage();
    }
    
    header("Location: ../../index.php?page=admin");
    exit();
} else {
    header("Location: ../../index.php?page=admin");
    exit();
}
?>