<?php
/**
 * دالة لإنشاء slug من النص
 */
function createSlug($string) {
    $slug = preg_replace('/[^\p{L}\p{N}]/u', '-', $string);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return strtolower($slug);
}

/**
 * الحصول على أداة بواسطة slug
 */
function getToolBySlug($pdo, $slug) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name, u.username as submitter 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            LEFT JOIN users u ON t.submitted_by = u.id 
            WHERE t.slug = ?
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error in getToolBySlug: " . $e->getMessage());
        return null;
    }
}

/**
 * الحصول على التقييمات لأداة محددة
 */
function getReviewsForTool($pdo, $toolId) {
    try {
        $stmt = $pdo->prepare("
            SELECT r.*, u.username 
            FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.tool_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$toolId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getReviewsForTool: " . $e->getMessage());
        return [];
    }
}

/**
 * حساب متوسط التقييم لأداة
 */
function getAverageRating($pdo, $toolId) {
    try {
        $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE tool_id = ?");
        $stmt->execute([$toolId]);
        $result = $stmt->fetch();
        return $result['avg_rating'] ? round($result['avg_rating'], 1) : 0;
    } catch (PDOException $e) {
        error_log("Error in getAverageRating: " . $e->getMessage());
        return 0;
    }
}

/**
 * التحقق إذا كانت الأداة في المفضلة
 */
function isFavorited($pdo, $userId, $toolId) {
    try {
        $stmt = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND tool_id = ?");
        $stmt->execute([$userId, $toolId]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        error_log("Error in isFavorited: " . $e->getMessage());
        return false;
    }
}

/**
 * الحصول على أدوات المستخدم المفضلة
 */
function getUserFavorites($pdo, $userId) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name 
            FROM favorites f 
            JOIN tools t ON f.tool_id = t.id 
            JOIN categories c ON t.category_id = c.id 
            WHERE f.user_id = ? 
            ORDER BY f.added_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getUserFavorites: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على الإرسالات المنتظرة للموافقة
 */
function getPendingSubmissions($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT s.*, c.name as category_name 
            FROM submissions s 
            JOIN categories c ON s.category_id = c.id 
            WHERE s.status = 'pending' 
            ORDER BY s.submitted_at DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getPendingSubmissions: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على جميع التصنيفات
 */
function getCategories($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getCategories: " . $e->getMessage());
        // بيانات افتراضية للطوارئ
        return [
            ['id' => 1, 'name' => 'مساعدات ذكية', 'slug' => 'ai-assistants', 'icon' => 'fa-robot'],
            ['id' => 2, 'name' => 'توليد الصور', 'slug' => 'image-generation', 'icon' => 'fa-image'],
            ['id' => 3, 'name' => 'كتابة وإبداع', 'slug' => 'writing-creativity', 'icon' => 'fa-pen-fancy'],
            ['id' => 4, 'name' => 'برمجة وتطوير', 'slug' => 'programming-dev', 'icon' => 'fa-code'],
            ['id' => 5, 'name' => 'صوتيات وموسيقى', 'slug' => 'audio-music', 'icon' => 'fa-music'],
            ['id' => 6, 'name' => 'فيديو وحركة', 'slug' => 'video-animation', 'icon' => 'fa-video'],
            ['id' => 7, 'name' => 'إنتاجية وأعمال', 'slug' => 'productivity-business', 'icon' => 'fa-briefcase']
        ];
    }
}

/**
 * الحصول على الأدوات مع إمكانية التصفية والبحث
 */
function getTools($pdo, $categoryId = null, $search = null) {
    try {
        $sql = "
            SELECT t.*, c.name as category_name 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            WHERE 1=1
        ";
        $params = [];
        
        if ($categoryId && $categoryId > 0) { 
            $sql .= " AND t.category_id = ?"; 
            $params[] = $categoryId; 
        }
        
        if ($search && !empty(trim($search))) { 
            $sql .= " AND (t.name LIKE ? OR t.description LIKE ? OR c.name LIKE ?)"; 
            $searchTerm = '%' . trim($search) . '%';
            $params[] = $searchTerm; 
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY t.featured DESC, t.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Database error in getTools: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على الأدوات المميزة
 */
function getFeaturedTools($pdo, $limit = 6) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            WHERE t.featured = 1 
            ORDER BY t.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getFeaturedTools: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على الأدوات الشائعة (الأكثر إعجاباً)
 */
function getPopularTools($pdo, $limit = 8) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name, COUNT(f.tool_id) as favorite_count 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            LEFT JOIN favorites f ON t.id = f.tool_id 
            GROUP BY t.id 
            ORDER BY favorite_count DESC, t.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getPopularTools: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على أحدث الأدوات
 */
function getRecentTools($pdo, $limit = 10) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            ORDER BY t.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getRecentTools: " . $e->getMessage());
        return [];
    }
}

/**
 * الحصول على عدد الأدوات في كل تصنيف
 */
function getToolsCountByCategory($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT c.id, c.name, COUNT(t.id) as tools_count 
            FROM categories c 
            LEFT JOIN tools t ON c.id = t.category_id 
            GROUP BY c.id, c.name 
            ORDER BY tools_count DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getToolsCountByCategory: " . $e->getMessage());
        return [];
    }
}

/**
 * البحث المتقدم في الأدوات
 */
function searchTools($pdo, $query, $categoryId = null, $limit = 20) {
    try {
        $sql = "
            SELECT t.*, c.name as category_name 
            FROM tools t 
            JOIN categories c ON t.category_id = c.id 
            WHERE (t.name LIKE ? OR t.description LIKE ? OR c.name LIKE ?)
        ";
        $params = ['%' . $query . '%', '%' . $query . '%', '%' . $query . '%'];
        
        if ($categoryId && $categoryId > 0) {
            $sql .= " AND t.category_id = ?";
            $params[] = $categoryId;
        }
        
        $sql .= " ORDER BY t.featured DESC, t.created_at DESC LIMIT ?";
        $params[] = $limit;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in searchTools: " . $e->getMessage());
        return [];
    }
}

/**
 * زيادة عدد مشاهدات الأداة
 */
function incrementToolViews($pdo, $toolId) {
    try {
        $stmt = $pdo->prepare("UPDATE tools SET views = COALESCE(views, 0) + 1 WHERE id = ?");
        return $stmt->execute([$toolId]);
    } catch (PDOException $e) {
        error_log("Error in incrementToolViews: " . $e->getMessage());
        return false;
    }
}

/**
 * الحصول على أيقونة التصنيف
 */
function getCategoryIcon($categoryId) {
    $icons = [
        1 => 'fa-robot',
        2 => 'fa-image', 
        3 => 'fa-pen-fancy',
        4 => 'fa-code',
        5 => 'fa-music',
        6 => 'fa-video',
        7 => 'fa-briefcase'
    ];
    
    return $icons[$categoryId] ?? 'fa-cube';
}

/**
 * التحقق من صحة الصورة
 */
function validateImage($imagePath) {
    if (empty($imagePath)) {
        return 'default-tool.jpg';
    }
    
    $fullPath = __DIR__ . '/../assets/uploads/' . $imagePath;
    if (!file_exists($fullPath)) {
        return 'default-tool.jpg';
    }
    
    return $imagePath;
}

/**
 * إنشاء صورة افتراضية (للاستخدام في المستقبل)
 */
function generateDefaultImage($toolName, $width = 400, $height = 300) {
    // يمكن تطوير هذه الدالة لإنشاء صور افتراضية ديناميكياً
    return 'default-tool.jpg';
}
?>