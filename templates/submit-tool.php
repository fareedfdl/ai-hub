<?php
// التأكد من أن المستخدم مسجل للدخول
//require_once 'includes/auth_helper.php';
//requireLogin();

require_once 'includes/db.php';
require_once 'includes/functions.php';

// جلب التصنيفات
$categories = getCategories($pdo);

// جلب البيانات القديمة إذا كانت موجودة (في حالة خطأ)
$old_input = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-plus-circle fa-2x me-3"></i>
                        <div>
                            <h3 class="mb-1">إضافة أداة جديدة</h3>
                            <p class="mb-0 opacity-75">ساهم في بناء مجتمعنا بإضافة أداة ذكاء اصطناعي مفيدة</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- عرض رسائل النجاح أو الخطأ -->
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

                    <!-- نموذج إرسال الأداة -->
                    <form action="includes/process/submit_tool_process.php" method="POST" enctype="multipart/form-data" id="toolForm">
                        <div class="row">
                            <!-- اسم الأداة -->
                            <div class="col-md-6 mb-3">
                                <label for="toolName" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2 text-primary"></i>اسم الأداة
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="toolName" 
                                       name="tool_name" 
                                       value="<?php echo htmlspecialchars($old_input['tool_name'] ?? ''); ?>"
                                       placeholder="أدخل اسم الأداة باللغة العربية أو الإنجليزية"
                                       required
                                       minlength="2">
                                <div class="form-text">يجب أن يكون اسم الأداة واضحاً ومعبراً</div>
                            </div>

                            <!-- رابط الأداة -->
                            <div class="col-md-6 mb-3">
                                <label for="toolUrl" class="form-label fw-bold">
                                    <i class="fas fa-link me-2 text-primary"></i>رابط الأداة
                                </label>
                                <input type="url" 
                                       class="form-control form-control-lg" 
                                       id="toolUrl" 
                                       name="tool_url" 
                                       value="<?php echo htmlspecialchars($old_input['tool_url'] ?? ''); ?>"
                                       placeholder="https://example.com"
                                       required>
                                <div class="form-text">الرابط الرسمي للأداة</div>
                            </div>
                        </div>

                        <!-- التصنيف -->
                        <div class="mb-3">
                            <label for="toolCategory" class="form-label fw-bold">
                                <i class="fas fa-folder me-2 text-primary"></i>التصنيف
                            </label>
                            <select class="form-select form-select-lg" id="toolCategory" name="category_id" required>
                                <option value="">اختر تصنيف الأداة...</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                        <?php echo (isset($old_input['category_id']) && $old_input['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <i class="fas <?php echo $category['icon']; ?> me-2"></i>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">اختر التصنيف الذي يناسب الأداة</div>
                        </div>

                        <!-- صورة الأداة -->
                        <div class="mb-4">
                            <label for="toolImage" class="form-label fw-bold">
                                <i class="fas fa-image me-2 text-primary"></i>صورة الأداة
                            </label>
                            <input class="form-control form-control-lg" 
                                   type="file" 
                                   id="toolImage" 
                                   name="tool_image" 
                                   accept="image/png, image/jpeg, image/jpg, image/gif, image/webp"
                                   required>
                            <div class="form-text">
                                الصيغ المسموحة: PNG, JPG, JPEG, GIF, WEBP. الحد الأقصى للحجم: 5 ميجابايت.
                            </div>
                            <!-- معاينة الصورة -->
                            <div class="mt-2" id="imagePreview" style="display: none;">
                                <img id="preview" class="img-thumbnail mt-2" style="max-height: 200px;">
                            </div>
                        </div>

                        <!-- وصف الأداة -->
                        <div class="mb-4">
                            <label for="toolDescription" class="form-label fw-bold">
                                <i class="fas fa-file-alt me-2 text-primary"></i>وصف الأداة
                            </label>
                            <textarea class="form-control form-control-lg" 
                                      id="toolDescription" 
                                      name="tool_description" 
                                      rows="6" 
                                      placeholder="اكتب وصفاً مفصلاً للأداة، ميزاتها، طريقة استخدامها، ومجالات تطبيقها..."
                                      required><?php echo htmlspecialchars($old_input['tool_description'] ?? ''); ?></textarea>
                            <div class="form-text">
                                اشرح بوضوح ما تفعله الأداة ولماذا تعتبر مفيدة (200-500 حرف)
                            </div>
                            <div class="mt-1">
                                <small class="text-muted" id="charCount">0 حرف</small>
                            </div>
                        </div>

                        <!-- خيار متقدم -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       value="1" 
                                       id="toolFeatured" 
                                       name="featured"
                                       <?php echo (isset($old_input['featured']) && $old_input['featured']) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="toolFeatured">
                                    <i class="fas fa-star me-2 text-warning"></i>
                                    علامة كأداة مميزة
                                </label>
                            </div>
                            <div class="form-text text-warning">
                                هذا الخيار للإدارة فقط. سيتم مراجعة الطلب قبل الموافقة عليه.
                            </div>
                        </div>

                        <!-- أزرار الإرسال -->
                        <div class="d-flex gap-3 flex-wrap">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-paper-plane me-2"></i>
                                إرسال الأداة
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-redo me-2"></i>
                                مسح النموذج
                            </button>
                            <a href="index.php" class="btn btn-outline-dark btn-lg">
                                <i class="fas fa-arrow-right me-2"></i>
                                العودة للرئيسية
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript للتحقق والمعاينة -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('toolForm');
    const imageInput = document.getElementById('toolImage');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('preview');
    const descriptionTextarea = document.getElementById('toolDescription');
    const charCount = document.getElementById('charCount');

    // معاينة الصورة
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });

    // عداد الأحرف للوصف
    descriptionTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length + ' حرف';
        
        if (length < 200) {
            charCount.className = 'text-danger';
        } else if (length > 500) {
            charCount.className = 'text-warning';
        } else {
            charCount.className = 'text-success';
        }
    });

    // التحقق من النموذج قبل الإرسال
    form.addEventListener('submit', function(e) {
        const toolName = document.getElementById('toolName').value.trim();
        const toolDescription = document.getElementById('toolDescription').value.trim();
        
        if (toolName.length < 2) {
            e.preventDefault();
            alert('اسم الأداة يجب أن يكون على الأقل حرفين');
            return;
        }
        
        if (toolDescription.length < 50) {
            e.preventDefault();
            alert('الوصف يجب أن يكون على الأقل 50 حرفاً');
            return;
        }
        
        if (toolDescription.length > 1000) {
            e.preventDefault();
            alert('الوصف يجب أن لا يتجاوز 1000 حرف');
            return;
        }
        
        // إظهار رسالة تحميل
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> جاري الإرسال...';
        submitBtn.disabled = true;
    });

    // مسح معاينة الصورة عند reset
    form.addEventListener('reset', function() {
        imagePreview.style.display = 'none';
        charCount.textContent = '0 حرف';
        charCount.className = 'text-muted';
    });
});
</script>