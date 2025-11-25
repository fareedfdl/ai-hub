<?php
// تمكين عرض الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db.php';
require_once '../functions.php';
require_once '../auth_helper.php';

// التأكد من أن المستخدم مسجل للدخول
requireLogin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // التحقق من البيانات الأساسية
        $required_fields = ['tool_name', 'tool_url', 'category_id', 'tool_description'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("جميع الحقول مطلوبة. يرجى تعبئة " . $field);
            }
        }

        $tool_name = trim($_POST['tool_name']);
        $tool_url = trim($_POST['tool_url']);
        $category_id = intval($_POST['category_id']);
        $tool_description = trim($_POST['tool_description']);
        $featured = isset($_POST['featured']) ? 1 : 0;
        $submitted_by = $_SESSION['user_id'];

        // التحقق من صحة البيانات
        if (strlen($tool_name) < 2) {
            throw new Exception("اسم الأداة يجب أن يكون على الأقل حرفين.");
        }

        if (!filter_var($tool_url, FILTER_VALIDATE_URL)) {
            throw new Exception("الرابط غير صالح. يرجى إدخال رابط صحيح.");
        }

        if ($category_id <= 0) {
            throw new Exception("يرجى اختيار تصنيف صحيح.");
        }

        // معالجة رفع الصورة
        $image_path = null;
        if (isset($_FILES['tool_image']) && $_FILES['tool_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['tool_image'];
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileError = $file['error'];
            
            // الحصول على امتداد الملف
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // أنواع الملفات المسموحة
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($fileExt, $allowed)) {
                throw new Exception("نوع الملف غير مسموح به. يرجى رفع صورة بصيغة PNG, JPG, JPEG, GIF أو WEBP.");
            }

            if ($fileSize > 5000000) { // 5 ميجابايت
                throw new Exception("حجم الملف كبير جداً. الحد الأقصى هو 5 ميجابايت.");
            }

            // إنشاء اسم فريد للملف
            $fileNameNew = uniqid('', true) . '.' . $fileExt;
            $uploadDir = '../../assets/uploads/';
            
            // التأكد من وجود مجلد uploads
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileDestination = $uploadDir . $fileNameNew;

            if (move_uploaded_file($fileTmpName, $fileDestination)) {
                $image_path = $fileNameNew;
            } else {
                throw new Exception("حدث خطأ أثناء رفع الصورة. يرجى المحاولة مرة أخرى.");
            }
        } else {
            throw new Exception("يرجى اختيار صورة للأداة.");
        }

        // إذا كان المستخدم مسؤولاً، يضيف الأداة مباشرة
        if (isAdmin()) {
            // إنشاء slug فريد
            $slug = createSlug($tool_name);
            
            // التحقق من أن الـ slug غير مكرر
            $check_stmt = $pdo->prepare("SELECT id FROM tools WHERE slug = ?");
            $check_stmt->execute([$slug]);
            if ($check_stmt->fetch()) {
                $slug .= '-' . rand(1000, 9999);
            }

            // إدخال البيانات في جدول tools مباشرة
            $sql = "INSERT INTO tools (name, slug, description, url, image_path, category_id, featured, submitted_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $tool_name, 
                $slug, 
                $tool_description, 
                $tool_url, 
                $image_path, 
                $category_id, 
                $featured, 
                $submitted_by
            ]);

            if ($result) {
                $_SESSION['success'] = "تمت إضافة الأداة '" . htmlspecialchars($tool_name) . "' بنجاح مباشرة إلى الموقع!";
            } else {
                throw new Exception("حدث خطأ في إضافة الأداة. يرجى المحاولة مرة أخرى.");
            }
        } else {
            // إذا كان مستخدم عادي، يضيف إلى جدول submissions للمراجعة
            $sql = "INSERT INTO submissions (tool_name, tool_description, tool_url, category_id, submitted_by, image_path) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $tool_name, 
                $tool_description, 
                $tool_url, 
                $category_id, 
                $submitted_by,
                $image_path
            ]);

            if ($result) {
                $_SESSION['success'] = "تم إرسال الأداة '" . htmlspecialchars($tool_name) . "' بنجاح! ستظهر بعد موافقة الإدارة.";
            } else {
                throw new Exception("حدث خطأ في إرسال الأداة. يرجى المحاولة مرة أخرى.");
            }
        }

    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
        
        // حفظ البيانات المدخلة لإعادة تعبئتها
        $_SESSION['old_input'] = [
            'tool_name' => $_POST['tool_name'] ?? '',
            'tool_url' => $_POST['tool_url'] ?? '',
            'category_id' => $_POST['category_id'] ?? '',
            'tool_description' => $_POST['tool_description'] ?? '',
            'featured' => $_POST['featured'] ?? ''
        ];
    }

    // إعادة التوجيه إلى صفحة إضافة الأداة
    header("Location: ../../index.php?page=submit");
    exit();

} else {
    // إذا لم يكن طلب POST
    header("Location: ../../index.php?page=submit");
    exit();
}
?>