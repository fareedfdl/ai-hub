<?php
// ملف اختبار قاعدة البيانات
require_once 'includes/db.php';

echo "<h3>اختبار اتصال قاعدة البيانات</h3>";

try {
    // اختبار جدول categories
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $result = $stmt->fetch();
    echo "✅ عدد التصنيفات: " . $result['count'] . "<br>";

    // اختبار جدول tools
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM tools");
    $result = $stmt->fetch();
    echo "✅ عدد الأدوات: " . $result['count'] . "<br>";

    // اختبار استعلام الأدوات
    $stmt = $pdo->query("SELECT t.*, c.name as category_name FROM tools t JOIN categories c ON t.category_id = c.id LIMIT 5");
    $tools = $stmt->fetchAll();
    
    echo "✅ عدد الأدوات المسترجعة: " . count($tools) . "<br>";
    
    if (count($tools) > 0) {
        echo "<h4>عينة من الأدوات:</h4>";
        foreach ($tools as $tool) {
            echo "- " . $tool['name'] . " (" . $tool['category_name'] . ")<br>";
        }
    }

} catch (PDOException $e) {
    echo "❌ خطأ في قاعدة البيانات: " . $e->getMessage() . "<br>";
    echo "❌ كود الخطأ: " . $e->getCode() . "<br>";
}
?>