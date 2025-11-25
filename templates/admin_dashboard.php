<?php
// يجب أن يكون هذا في أعلى الملف قبل أي إخراج
require_once 'includes/auth_helper.php';
requireAdmin();

require_once 'includes/db.php';
require_once 'includes/functions.php';

// معالجة حذف الأداة - يجب أن تكون قبل أي إخراج HTML
if (isset($_GET['delete_tool'])) {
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

// جلب الإرسالات المنتظرة
$pendingSubmissions = getPendingSubmissions($pdo);
?>

<!-- الآن يبدأ HTML -->
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <!-- رأس لوحة التحكم -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="fas fa-cogs text-warning me-2"></i>
                        لوحة تحكم المدير
                    </h1>
                    <p class="text-muted mb-0">إدارة محتوى الموقع والتحكم في الإرسالات</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary fs-6">
                        <i class="fas fa-user-shield me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
                </div>
            </div>

            <!-- عرض رسائل النجاح والخطأ -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- إحصائيات سريعة -->
            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">
                                        <?php 
                                        $totalTools = $pdo->query("SELECT COUNT(*) FROM tools")->fetchColumn();
                                        echo $totalTools;
                                        ?>
                                    </h4>
                                    <p class="mb-0">أداة في الموقع</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-cube fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?php echo count($pendingSubmissions); ?></h4>
                                    <p class="mb-0">في انتظار المراجعة</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">
                                        <?php 
                                        $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
                                        echo $totalUsers;
                                        ?>
                                    </h4>
                                    <p class="mb-0">مستخدم مسجل</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">
                                        <?php 
                                        $totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
                                        echo $totalCategories;
                                        ?>
                                    </h4>
                                    <p class="mb-0">تصنيف</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tags fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الإرسالات المنتظرة -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        الأدوات المرسلة (بانتظار الموافقة)
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (empty($pendingSubmissions)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h4 class="text-success">لا توجد إرسالات تنتظر الموافقة</h4>
                            <p class="text-muted">جميع الإرسالات تمت مراجعتها</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>اسم الأداة</th>
                                        <th>الرابط</th>
                                        <th>التصنيف</th>
                                        <th>المرسل</th>
                                        <th>تاريخ الإرسال</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingSubmissions as $submission): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($submission['tool_name']); ?></strong>
                                                <?php if ($submission['image_path']): ?>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-image me-1"></i>
                                                        صورة مرفوعة
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($submission['tool_url']); ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-external-link-alt me-1"></i>
                                                    زيارة الموقع
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?php echo htmlspecialchars($submission['category_name']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                // جلب اسم المستخدم المرسل
                                                $user_stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
                                                $user_stmt->execute([$submission['submitted_by']]);
                                                $user = $user_stmt->fetch();
                                                echo $user ? htmlspecialchars($user['username']) : 'مستخدم محذوف';
                                                ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?php echo date('Y-m-d H:i', strtotime($submission['submitted_at'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <!-- زر الموافقة -->
                                                    <form action="includes/process/approve_tool.php" method="POST" class="d-inline">
                                                        <input type="hidden" name="submission_id" value="<?php echo $submission['id']; ?>">
                                                        <button type="submit" class="btn btn-success" 
                                                                onclick="return confirm('هل أنت متأكد من الموافقة على هذه الأداة؟')">
                                                            <i class="fas fa-check me-1"></i> موافقة
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- زر الرفض -->
                                                    <form action="includes/process/reject_tool.php" method="POST" class="d-inline">
                                                        <input type="hidden" name="submission_id" value="<?php echo $submission['id']; ?>">
                                                        <button type="submit" class="btn btn-danger" 
                                                                onclick="return confirm('هل أنت متأكد من رفض هذه الأداة؟')">
                                                            <i class="fas fa-times me-1"></i> رفض
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- زر المعاينة -->
                                                    <button type="button" class="btn btn-info" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#previewModal<?php echo $submission['id']; ?>">
                                                        <i class="fas fa-eye me-1"></i> معاينة
                                                    </button>
                                                </div>

                                                <!-- Modal للمعاينة -->
                                                <div class="modal fade" id="previewModal<?php echo $submission['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">معاينة الأداة: <?php echo htmlspecialchars($submission['tool_name']); ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <?php if ($submission['image_path']): ?>
                                                                    <div class="text-center mb-3">
                                                                        <img src="assets/uploads/<?php echo htmlspecialchars($submission['image_path']); ?>" 
                                                                             class="img-fluid rounded" 
                                                                             style="max-height: 300px;"
                                                                             alt="<?php echo htmlspecialchars($submission['tool_name']); ?>"
                                                                             onerror="this.src='assets/uploads/default-tool.jpg'">
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <div class="mb-3">
                                                                    <strong>الوصف:</strong>
                                                                    <p class="mt-2"><?php echo nl2br(htmlspecialchars($submission['tool_description'])); ?></p>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <strong>الرابط:</strong>
                                                                    <p class="mt-2">
                                                                        <a href="<?php echo htmlspecialchars($submission['tool_url']); ?>" target="_blank">
                                                                            <?php echo htmlspecialchars($submission['tool_url']); ?>
                                                                        </a>
                                                                    </p>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <strong>التصنيف:</strong>
                                                                    <p class="mt-2"><?php echo htmlspecialchars($submission['category_name']); ?></p>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- إدارة الأدوات الحالية -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-tools me-2"></i>
                        إدارة الأدوات الحالية
                    </h4>
                </div>
                <div class="card-body">
                    <?php
                    $currentTools = $pdo->query("
                        SELECT t.*, c.name as category_name, u.username 
                        FROM tools t 
                        JOIN categories c ON t.category_id = c.id 
                        LEFT JOIN users u ON t.submitted_by = u.id 
                        ORDER BY t.created_at DESC
                    ")->fetchAll();
                    ?>
                    
                    <?php if (empty($currentTools)): ?>
                        <div class="text-center py-3">
                            <p class="text-muted">لا توجد أدوات في الموقع</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>اسم الأداة</th>
                                        <th>التصنيف</th>
                                        <th>المرسل</th>
                                        <th>تاريخ الإضافة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentTools as $tool): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($tool['name']); ?></strong>
                                                <?php if ($tool['featured']): ?>
                                                    <span class="badge bg-warning ms-2">مميز</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?php echo htmlspecialchars($tool['category_name']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($tool['username'] ?? 'غير معروف'); ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?php echo date('Y-m-d H:i', strtotime($tool['created_at'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="tool.php?slug=<?php echo htmlspecialchars($tool['slug']); ?>" 
                                                       class="btn btn-outline-primary" target="_blank">
                                                        <i class="fas fa-eye me-1"></i> عرض
                                                    </a>
                                                    <a href="index.php?page=admin&delete_tool=<?php echo $tool['id']; ?>" 
                                                       class="btn btn-outline-danger"
                                                       onclick="return confirm('هل أنت متأكد من حذف هذه الأداة؟')">
                                                        <i class="fas fa-trash me-1"></i> حذف
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- أدوات إضافية للمدير -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-tools me-2"></i>أدوات سريعة</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="index.php?page=submit" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>إضافة أداة جديدة
                                </a>
                                <button class="btn btn-outline-secondary" onclick="clearCache()">
                                    <i class="fas fa-broom me-2"></i>مسح الذاكرة المؤقتة
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>إحصائيات سريعة</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    الأدوات المميزة
                                    <span class="badge bg-primary rounded-pill">
                                        <?php echo $pdo->query("SELECT COUNT(*) FROM tools WHERE featured = 1")->fetchColumn(); ?>
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    التقييمات
                                    <span class="badge bg-success rounded-pill">
                                        <?php echo $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(); ?>
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    المفضلة
                                    <span class="badge bg-warning rounded-pill">
                                        <?php echo $pdo->query("SELECT COUNT(*) FROM favorites")->fetchColumn(); ?>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearCache() {
    if (confirm('هل تريد مسح الذاكرة المؤقتة؟')) {
        fetch('includes/process/clear_cache.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم مسح الذاكرة المؤقتة بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء مسح الذاكرة المؤقتة');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في الاتصال');
            });
    }
}
</script>