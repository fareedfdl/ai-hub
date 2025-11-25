<?php
// تمكين عرض الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// تسجيل للتصحيح
error_log("=== fetch_tools.php called ===");

try {
    // الحصول على المعاملات
    $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? intval($_GET['category_id']) : null;
    $search = isset($_GET['search']) ? trim($_GET['search']) : null;

    error_log("Params - Category: " . ($categoryId ?? 'null') . ", Search: " . ($search ?? 'null'));

    // الحصول على الأدوات
    $tools = getTools($pdo, $categoryId, $search);
    
    error_log("Retrieved " . count($tools) . " tools from database");

    // إذا لم توجد أدوات، حاول الحصول على بعض البيانات الأساسية
    if (empty($tools)) {
        error_log("No tools found, trying to get basic data...");
        
        // محاولة الحصول على أي أدوات موجودة
        $stmt = $pdo->query("SELECT t.*, c.name as category_name FROM tools t 
                            JOIN categories c ON t.category_id = c.id 
                            LIMIT 20");
        $tools = $stmt->fetchAll();
        error_log("Found " . count($tools) . " tools in basic query");
    }

    // معالجة الصور
    foreach ($tools as &$tool) {
        if (empty($tool['image_path'])) {
            $tool['image_path'] = 'default-tool.jpg';
        }
        
        $imagePath = __DIR__ . '/assets/uploads/' . $tool['image_path'];
        if (!file_exists($imagePath)) {
            $tool['image_path'] = 'default-tool.jpg';
        }
        
        if (isset($tool['description']) && strlen($tool['description']) > 120) {
            $tool['description'] = substr($tool['description'], 0, 120) . '...';
        }
    }

    error_log("Sending response with " . count($tools) . " tools");
    
    echo json_encode([
        'success' => true,
        'data' => $tools,
        'count' => count($tools),
        'message' => 'تم جلب البيانات بنجاح',
        'debug' => [
            'category_id' => $categoryId,
            'search' => $search,
            'tools_count' => count($tools)
        ]
    ]);

} catch (Exception $e) {
    error_log("ERROR in fetch_tools: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'data' => [],
        'count' => 0,
        'message' => 'حدث خطأ في جلب البيانات'
    ]);
}
?>