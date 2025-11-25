<?php
if (!isset($tool) || !$tool) {
    header('Location: index.php');
    exit();
}

$averageRating = getAverageRating($pdo, $tool['id']);
$reviews = getReviewsForTool($pdo, $tool['id']);
$isFavorited = isLoggedIn() ? isFavorited($pdo, $_SESSION['user_id'], $tool['id']) : false;
?>

<div class="container mt-4">
    <!-- رسائل النجاح والخطأ -->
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

    <div class="row">
        <!-- العمود الرئيسي -->
        <div class="col-lg-8">
            <!-- رأس الأداة -->
            <div class="tool-header mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="#all-tools">الأدوات</a></li>
                        <li class="breadcrumb-item"><a href="#all-tools" data-category-id="<?php echo $tool['category_id']; ?>"><?php echo htmlspecialchars($tool['category_name']); ?></a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($tool['name']); ?></li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1 class="display-5 fw-bold mb-2"><?php echo htmlspecialchars($tool['name']); ?></h1>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary fs-6 me-3">
                                <i class="fas <?php echo getCategoryIcon($tool['category_id']); ?> me-1"></i>
                                <?php echo htmlspecialchars($tool['category_name']); ?>
                            </span>
                            <div class="star-rating">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $averageRating ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                                <span class="ms-2 text-muted">(<?php echo $averageRating; ?>/5)</span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <form id="favoriteForm" action="index.php?action=<?php echo $isFavorited ? 'remove_favorite' : 'add_favorite'; ?>" method="POST" class="d-inline">
                            <input type="hidden" name="tool_id" value="<?php echo $tool['id']; ?>">
                            <button type="submit" class="btn <?php echo $isFavorited ? 'btn-danger' : 'btn-outline-danger'; ?> btn-lg">
                                <i class="fas fa-heart"></i>
                                <?php echo $isFavorited ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- صورة الأداة -->
            <div class="tool-image-container mb-4">
                <img src="assets/uploads/<?php echo htmlspecialchars($tool['image_path'] ?? 'default-tool.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($tool['name']); ?>" 
                     class="img-fluid rounded-3 shadow-sm"
                     onerror="this.src='assets/uploads/default-tool.jpg'">
            </div>

            <!-- وصف الأداة -->
            <div class="tool-description mb-5">
                <h3 class="h4 mb-3">عن الأداة</h3>
                <div class="description-content">
                    <?php echo nl2br(htmlspecialchars($tool['description'])); ?>
                </div>
            </div>

            <!-- زر تجربة الأداة -->
            <div class="tool-actions mb-5">
                <a href="<?php echo htmlspecialchars($tool['url']); ?>" target="_blank" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-external-link-alt me-2"></i> 
                    تجربـة الأداة الآن
                </a>
                <small class="text-muted d-block mt-2">سيتم فتح الموقع الرسمي للأداة في نافذة جديدة</small>
            </div>
        </div>

        <!-- العمود الجانبي -->
        <div class="col-lg-4">
            <!-- قسم التقييمات -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-star me-2"></i>
                        التقييمات والمراجعات
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (isLoggedIn()): ?>
                        <!-- نموذج إضافة تقييم -->
                        <form action="includes/process/add_review.php" method="POST" class="mb-4">
                            <input type="hidden" name="tool_id" value="<?php echo $tool['id']; ?>">
                            
                            <div class="mb-3">
                                <label for="rating" class="form-label fw-bold">تقييمك</label>
                                <select class="form-select" name="rating" required id="rating">
                                    <option value="">اختر التقييم...</option>
                                    <option value="5">⭐⭐⭐⭐⭐ - ممتاز</option>
                                    <option value="4">⭐⭐⭐⭐ - جيد جداً</option>
                                    <option value="3">⭐⭐⭐ - جيد</option>
                                    <option value="2">⭐⭐ - مقبول</option>
                                    <option value="1">⭐ - سيء</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="comment" class="form-label fw-bold">مراجعتك (اختياري)</label>
                                <textarea class="form-control" name="comment" id="comment" rows="3" 
                                          placeholder="شاركنا تجربتك مع هذه الأداة..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>
                                إرسال التقييم
                            </button>
                        </form>
                        <hr>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>
                            <a href="index.php?page=login" class="alert-link">قم بتسجيل الدخول</a> 
                            لتتمكن من إضافة تقييم
                        </div>
                        <hr>
                    <?php endif; ?>

                    <!-- قائمة التقييمات -->
                    <div class="reviews-list">
                        <h5 class="mb-3">التقييمات السابقة</h5>
                        
                        <?php if (empty($reviews)): ?>
                            <div class="text-center py-3">
                                <i class="fas fa-comments fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">لا توجد تقييمات بعد. كن أول من يقيم!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <strong class="text-primary"><?php echo htmlspecialchars($review['username']); ?></strong>
                                        <small class="text-muted">
                                            <?php echo date('Y-m-d', strtotime($review['created_at'])); ?>
                                        </small>
                                    </div>
                                    
                                    <div class="star-rating mb-2">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>" style="font-size: 0.9rem;"></i>
                                        <?php endfor; ?>
                                    </div>
                                    
                                    <?php if (!empty($review['comment'])): ?>
                                        <p class="mb-0 text-dark"><?php echo htmlspecialchars($review['comment']); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- معلومات إضافية -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات الأداة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="info-item mb-2">
                        <strong><i class="fas fa-user me-2"></i>أضيفت بواسطة:</strong>
                        <span><?php echo htmlspecialchars($tool['submitter'] ?? 'مستخدم'); ?></span>
                    </div>
                    <div class="info-item mb-2">
                        <strong><i class="fas fa-calendar me-2"></i>تاريخ الإضافة:</strong>
                        <span><?php echo date('Y-m-d', strtotime($tool['created_at'])); ?></span>
                    </div>
                    <div class="info-item">
                        <strong><i class="fas fa-chart-bar me-2"></i>متوسط التقييم:</strong>
                        <span><?php echo $averageRating; ?> / 5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript لإدارة المفضلة -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const favoriteForm = document.getElementById('favoriteForm');
    
    if (favoriteForm) {
        favoriteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = this.querySelector('button');
            const originalText = button.innerHTML;
            
            // تعطيل الزر أثناء المعالجة
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحديث...';
            
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'added' || data.status === 'removed') {
                    const isFavorited = data.status === 'added';
                    
                    // تحديث واجهة الزر
                    button.className = `btn ${isFavorited ? 'btn-danger' : 'btn-outline-danger'} btn-lg`;
                    button.innerHTML = `<i class="fas fa-heart"></i> ${isFavorited ? 'إزالة من المفضلة' : 'إضافة إلى المفضلة'}`;
                    
                    // تحديث رابط الإرسال
                    this.action = `index.php?action=${isFavorited ? 'remove_favorite' : 'add_favorite'}`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء تحديث المفضلة. يرجى المحاولة مرة أخرى.');
            })
            .finally(() => {
                button.disabled = false;
            });
        });
    }
});
</script>