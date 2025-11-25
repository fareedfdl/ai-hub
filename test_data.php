<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

echo "<h3>اختبار بيانات الأدوات</h3>";

try {
    // اختبار عدد الأدوات
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM tools");
    $result = $stmt->fetch();
    echo "<p>عدد الأدوات في قاعدة البيانات: <strong>" . $result['count'] . "</strong></p>";
    
    // اختبار الأدوات حسب التصنيف
    $stmt = $pdo->query("SELECT c.name as category_name, COUNT(t.id) as tools_count 
                        FROM categories c 
                        LEFT JOIN tools t ON c.id = t.category_id 
                        GROUP BY c.id, c.name 
                        ORDER BY c.name");
    $categories = $stmt->fetchAll();
    
    echo "<h4>توزيع الأدوات حسب التصنيف:</h4>";
    echo "<ul>";
    foreach ($categories as $cat) {
        echo "<li>" . $cat['category_name'] . ": " . $cat['tools_count'] . " أداة</li>";
    }
    echo "</ul>";
    
    // عرض عينة من الأدوات
    $stmt = $pdo->query("SELECT t.name, c.name as category_name FROM tools t 
                        JOIN categories c ON t.category_id = c.id 
                        ORDER BY t.id LIMIT 10");
    $tools = $stmt->fetchAll();
    
    echo "<h4>عينة من الأدوات:</h4>";
    echo "<ul>";
    foreach ($tools as $tool) {
        echo "<li>" . $tool['name'] . " (" . $tool['category_name'] . ")</li>";
    }
    echo "</ul>";
    
    echo "<p style='color: green;'>✅ اختبار قاعدة البيانات ناجح!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ خطأ في قاعدة البيانات: " . $e->getMessage() . "</p>";
}
?>