<?php
session_start();
header('Content-Type: application/json');

// مسح بعض البيانات المؤقتة إذا كانت موجودة
if (isset($_SESSION['cache_data'])) {
    unset($_SESSION['cache_data']);
}

echo json_encode(['success' => true, 'message' => 'تم مسح الذاكرة المؤقتة']);
?>