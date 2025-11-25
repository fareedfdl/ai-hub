<?php
// جلب البيانات من قاعدة البيانات
$categories = getCategories($pdo);
$featuredTools = getFeaturedTools($pdo, 6);
$popularTools = getPopularTools($pdo, 8);
$toolsCountByCategory = getToolsCountByCategory($pdo);
$totalTools = count(getTools($pdo));
?>

<main class="homepage">
    <!-- Hero Section محسنة -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="badge-container mb-4">
                            <span class="badge bg-warning bg-opacity-20 text-warning border border-warning">
                                <i class="fas fa-rocket me-2"></i>منصة الذكاء الاصطناعي الرائدة
                            </span>
                        </div>
                        
                        <h1 class="hero-title">
                            اكتشف عالم
                            <span class="gradient-text">الذكاء الاصطناعي</span>
                            بلمسة واحدة
                        </h1>
                        
                        <p class="hero-description">
                            منصة شاملة تجمع أقوى أدوات الذكاء الاصطناعي لتسريع عملك، 
                            تعزيز إبداعك، وفتح آفاق جديدة للابتكار. كل ما تحتاجه في مكان واحد.
                        </p>

                        <!-- الإحصائيات -->
                        <div class="stats-grid">
                            <div class="stat-item">
                                <h3 class="stat-number">+<?php echo $totalTools; ?></h3>
                                <p class="stat-label">أداة ذكية</p>
                            </div>
                            <div class="stat-item">
                                <h3 class="stat-number">+<?php echo count($categories); ?></h3>
                                <p class="stat-label">تصنيف متخصص</p>
                            </div>
                            <div class="stat-item">
                                <h3 class="stat-number">⭐ 4.8</h3>
                                <p class="stat-label">تقييم المستخدمين</p>
                            </div>
                        </div>

                        <!-- أزرار Call-to-Action -->
                        <div class="hero-actions">
                            <a href="#all-tools" class="btn btn-primary btn-lg">
                                <i class="fas fa-rocket me-2"></i>
                                استكشف الأدوات
                            </a>
                            <a href="index.php?page=submit" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-plus me-2"></i>
                                أضف أداة
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="floating-cards">
                            <div class="card-floating card-1">
                                <i class="fab fa-react"></i>
                                <span>مساعدات ذكية</span>
                            </div>
                            <div class="card-floating card-2">
                                <i class="fas fa-palette"></i>
                                <span>توليد الصور</span>
                            </div>
                            <div class="card-floating card-3">
                                <i class="fas fa-code"></i>
                                <span>برمجة</span>
                            </div>
                            <div class="card-floating card-4">
                                <i class="fas fa-pen-nib"></i>
                                <span>كتابة</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- مؤشر التمرير -->
        <div class="scroll-indicator">
            <a href="#categories" class="scroll-link">
                <i class="fas fa-chevron-down"></i>
            </a>
        </div>
    </section>

    <!-- قسم التصنيفات -->
    <section id="categories" class="categories-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">تصنيفات الأدوات</h2>
                <p class="section-subtitle">اختر التصنيف الذي يناسب احتياجاتك</p>
            </div>
            
            <div class="row g-4">
                <?php foreach ($categories as $category): 
                    $categoryToolsCount = 0;
                    foreach ($toolsCountByCategory as $catCount) {
                        if ($catCount['id'] == $category['id']) {
                            $categoryToolsCount = $catCount['tools_count'];
                            break;
                        }
                    }
                ?>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="category-card">
                            <div class="category-icon">
                                <i class="fas <?php echo htmlspecialchars($category['icon']); ?>"></i>
                            </div>
                            <div class="category-content">
                                <h4 class="category-title"><?php echo htmlspecialchars($category['name']); ?></h4>
                                <p class="category-count"><?php echo $categoryToolsCount; ?> أداة</p>
                                <a href="#all-tools" class="category-link" data-category-id="<?php echo $category['id']; ?>">
                                    استكشف الأدوات
                                    <i class="fas fa-arrow-left"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- قسم الأدوات المميزة -->
    <section class="featured-tools-section py-5 bg-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="badge-container mb-3">
                    <span class="badge bg-primary bg-opacity-20 text-primary border border-primary">
                        <i class="fas fa-crown me-2"></i>مميز
                    </span>
                </div>
                <h2 class="section-title">الأدوات المميزة</h2>
                <p class="section-subtitle">أقوى أدوات الذكاء الاصطناعي التي نوصي بها</p>
            </div>
            
            <div class="row g-4">
                <?php if (!empty($featuredTools)): ?>
                    <?php foreach ($featuredTools as $tool): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="tool-card featured">
                                <div class="card-badge">
                                    <i class="fas fa-star"></i>
                                    مميز
                                </div>
                                <div class="tool-image">
                                    <img src="assets/uploads/<?php echo htmlspecialchars($tool['image_path'] ?? 'default-tool.jpg'); ?>" 
                                         alt="<?php echo htmlspecialchars($tool['name']); ?>"
                                         onerror="this.src='assets/uploads/default-tool.jpg'">
                                    <div class="tool-overlay">
                                        <a href="tool.php?slug=<?php echo htmlspecialchars($tool['slug']); ?>" class="btn btn-light btn-sm">
                                            <i class="fas fa-eye me-1"></i>عرض التفاصيل
                                        </a>
                                    </div>
                                </div>
                                <div class="tool-content">
                                    <div class="tool-category">
                                        <i class="fas <?php echo getCategoryIcon($tool['category_id']); ?> me-1"></i>
                                        <?php echo htmlspecialchars($tool['category_name']); ?>
                                    </div>
                                    <h3 class="tool-title"><?php echo htmlspecialchars($tool['name']); ?></h3>
                                    <p class="tool-description">
                                        <?php 
                                        $description = $tool['description'] ?? '';
                                        echo htmlspecialchars(mb_substr($description, 0, 80, 'UTF-8') . (strlen($description) > 80 ? '...' : ''));
                                        ?>
                                    </p>
                                    <div class="tool-meta">
                                        <span class="meta-item">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo date('Y-m-d', strtotime($tool['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-star fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">لا توجد أدوات مميزة حالياً</h4>
                            <p class="text-muted">كن أول من يضيف أداة ذكاء اصطناعي مميزة</p>
                            <a href="index.php?page=submit" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>أضف أداة جديدة
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- قسم الأدوات الشائعة -->
    <section class="popular-tools-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="badge-container mb-3">
                    <span class="badge bg-danger bg-opacity-20 text-danger border border-danger">
                        <i class="fas fa-fire me-2"></i>شائع
                    </span>
                </div>
                <h2 class="section-title">الأدوات الشائعة</h2>
                <p class="section-subtitle">الأدوات الأكثر طلباً بين المستخدمين</p>
            </div>
            
            <div class="row g-3">
                <?php if (!empty($popularTools)): ?>
                    <?php foreach ($popularTools as $tool): ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="popular-tool-card">
                                <div class="popular-tool-image">
                                    <img src="assets/uploads/<?php echo htmlspecialchars($tool['image_path'] ?? 'default-tool.jpg'); ?>" 
                                         alt="<?php echo htmlspecialchars($tool['name']); ?>"
                                         onerror="this.src='assets/uploads/default-tool.jpg'">
                                </div>
                                <div class="popular-tool-content">
                                    <h5 class="popular-tool-title"><?php echo htmlspecialchars($tool['name']); ?></h5>
                                    <span class="popular-tool-category"><?php echo htmlspecialchars($tool['category_name']); ?></span>
                                    <a href="tool.php?slug=<?php echo htmlspecialchars($tool['slug']); ?>" class="popular-tool-link">
                                        <i class="fas fa-arrow-left"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- قسم جميع الأدوات مع البحث -->
    <section id="all-tools" class="all-tools-section py-5 bg-dark text-white">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title text-white">جميع أدوات الذكاء الاصطناعي</h2>
                <p class="section-subtitle text-light">استكشف <?php echo $totalTools; ?> أداة ذكية في مختلف المجالات</p>
            </div>

            <!-- شريط البحث المتقدم -->
            <div class="search-section mb-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="search-container">
                            <div class="search-input-group">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" 
                                       id="globalSearch" 
                                       class="search-input" 
                                       placeholder="ابحث عن أداة ذكاء اصطناعي...">
                                <button id="searchBtn" class="search-btn">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- أزرار التصنيف السريعة -->
            <div class="quick-filters mb-4">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-category-id="">
                        <i class="fas fa-th-large me-2"></i>الكل
                    </button>
                    <?php foreach ($categories as $category): ?>
                        <button class="filter-btn" data-category-id="<?php echo $category['id']; ?>">
                            <i class="fas <?php echo htmlspecialchars($category['icon']); ?> me-2"></i>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- نتائج البحث -->
            <div class="tools-results">
                <div class="results-header mb-4">
                    <h4 id="resultsTitle" class="text-white">جميع الأدوات</h4>
                    <span id="resultsCount" class="badge bg-primary"><?php echo $totalTools; ?> أداة</span>
                </div>

                <!-- حاوية الأدوات -->
                <div id="toolsContainer" class="row g-4">
                    <!-- سيتم تحميل الأدوات هنا -->
                </div>

                <!-- حالات التحميل والرسائل -->
                <div id="loadingState" class="text-center py-5" style="display: none;">
                    <div class="loading-spinner">
                        <div class="spinner"></div>
                        <p class="mt-3 text-light">جاري تحميل الأدوات...</p>
                    </div>
                </div>

                <div id="emptyState" class="text-center py-5" style="display: none;">
                    <div class="empty-results">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">لم نعثر على أدوات</h4>
                        <p class="text-muted">جرب البحث بكلمات أخرى أو استعرض جميع التصنيفات</p>
                        <button onclick="resetFilters()" class="btn btn-primary mt-3">
                            <i class="fas fa-redo me-1"></i>عرض جميع الأدوات
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الدعوة للعمل -->
    <section class="cta-section py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="cta-title mb-3">هل لديك أداة ذكاء اصطناعي رائعة؟</h3>
                    <p class="cta-description mb-0">شاركها مع المجتمع وساعد الآخرين في اكتشافها</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="index.php?page=submit" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i>أضف أداة جديدة
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- الأنيميشن CSS -->
<style>
.homepage {
    font-family: 'Cairo', sans-serif;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 900;
    line-height: 1.2;
    margin-bottom: 1.5rem;
}

.gradient-text {
    background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-description {
    font-size: 1.25rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    opacity: 0.9;
}

/* الإحصائيات */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
    margin: 2rem 0;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #ffd89b;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
}

/* Hero Actions */
.hero-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

/* التصميم البصري لل Hero */
.hero-visual {
    position: relative;
    height: 500px;
}

.floating-cards {
    position: relative;
    height: 100%;
}

.card-floating {
    position: absolute;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    text-align: center;
    color: white;
    animation: float 6s ease-in-out infinite;
}

.card-floating i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    display: block;
}

.card-1 { top: 10%; left: 10%; animation-delay: 0s; }
.card-2 { top: 20%; right: 10%; animation-delay: 1.5s; }
.card-3 { bottom: 30%; left: 20%; animation-delay: 3s; }
.card-4 { bottom: 10%; right: 20%; animation-delay: 4.5s; }

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

/* تصنيفات الأدوات */
.categories-section {
    background: #f8f9fa;
}

.category-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.category-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.category-icon i {
    font-size: 2rem;
    color: white;
}

.category-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.category-count {
    color: #6c757d;
    margin-bottom: 1rem;
}

.category-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.category-link:hover {
    color: #764ba2;
}

/* بطاقات الأدوات */
.tool-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
}

.tool-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.tool-card.featured {
    border: 2px solid #ffc107;
}

.card-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #ffc107;
    color: #000;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
}

.tool-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.tool-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.tool-card:hover .tool-image img {
    transform: scale(1.1);
}

.tool-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.tool-card:hover .tool-overlay {
    opacity: 1;
}

.tool-content {
    padding: 1.5rem;
}

.tool-category {
    color: #667eea;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.tool-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.tool-description {
    color: #6c757d;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.tool-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    color: #6c757d;
}

/* الأدوات الشائعة */
.popular-tool-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    padding: 1rem;
}

.popular-tool-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.popular-tool-image {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    overflow: hidden;
    margin-left: 1rem;
    flex-shrink: 0;
}

.popular-tool-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-tool-content {
    flex: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.popular-tool-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.popular-tool-category {
    font-size: 0.8rem;
    color: #6c757d;
}

.popular-tool-link {
    color: #667eea;
    text-decoration: none;
    font-size: 1.2rem;
    transition: color 0.3s ease;
}

.popular-tool-link:hover {
    color: #764ba2;
}

/* شريط البحث */
.search-container {
    position: relative;
}

.search-input-group {
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.1);
    border-radius: 50px;
    padding: 0.5rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}

.search-icon {
    color: rgba(255,255,255,0.7);
    margin: 0 1rem;
    font-size: 1.2rem;
}

.search-input {
    flex: 1;
    background: transparent;
    border: none;
    color: white;
    font-size: 1.1rem;
    padding: 0.75rem 0;
}

.search-input::placeholder {
    color: rgba(255,255,255,0.7);
}

.search-input:focus {
    outline: none;
}

.search-btn {
    background: #ffd89b;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #19547b;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: #ffc107;
    transform: scale(1.05);
}

/* أزرار التصنيف */
.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}

.filter-btn {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.filter-btn:hover,
.filter-btn.active {
    background: #667eea;
    border-color: #667eea;
    transform: translateY(-2px);
}

/* القسم الدعوي */
.cta-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.cta-title {
    font-size: 2rem;
    font-weight: 700;
}

.cta-description {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* التجاوب مع الشاشات الصغيرة */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .hero-actions {
        flex-direction: column;
    }
    
    .hero-actions .btn {
        width: 100%;
        text-align: center;
    }
    
    .filter-buttons {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 1rem;
    }
}

/* مؤشر التمرير */
.scroll-indicator {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
}

.scroll-link {
    color: white;
    font-size: 2rem;
    animation: bounce 2s infinite;
    display: block;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

/* حالات التحميل */
.loading-spinner {
    text-align: center;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 4px solid rgba(255,255,255,0.3);
    border-left: 4px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Badge Container */
.badge-container {
    display: inline-block;
}

/* Section Headers */
.section-header {
    position: relative;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
}

/* Empty States */
.empty-state,
.empty-results {
    padding: 3rem 1rem;
}

.empty-state i,
.empty-results i {
    opacity: 0.5;
}
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeHomepage();
});

function initializeHomepage() {
    // تحميل الأدوات الأولية
    loadTools();
    
    // إعداد مستمعات الأحداث
    setupEventListeners();
    
    // إعداد روابط التصنيفات
    setupCategoryLinks();
}

function setupEventListeners() {
    // البحث
    const searchInput = document.getElementById('globalSearch');
    const searchBtn = document.getElementById('searchBtn');
    
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function(e) {
            loadTools();
        }, 500));
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loadTools();
            }
        });
    }
    
    if (searchBtn) {
        searchBtn.addEventListener('click', loadTools);
    }
    
    // الفلترة حسب التصنيف
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            loadTools();
        });
    });
}

function setupCategoryLinks() {
    // روابط التصنيفات في قسم التصنيفات
    document.querySelectorAll('.category-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.dataset.categoryId;
            
            // تفعيل الزر المناسب في الفلترة
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.categoryId === categoryId) {
                    btn.classList.add('active');
                }
            });
            
            // التمرير إلى قسم الأدوات
            document.getElementById('all-tools').scrollIntoView({ 
                behavior: 'smooth' 
            });
            
            // تحميل الأدوات بعد تأخير بسيط
            setTimeout(() => {
                loadTools();
            }, 500);
        });
    });
}

function loadTools() {
    showLoading();
    
    const activeFilter = document.querySelector('.filter-btn.active');
    const categoryId = activeFilter ? activeFilter.dataset.categoryId : '';
    const searchTerm = document.getElementById('globalSearch') ? document.getElementById('globalSearch').value.trim() : '';
    
    const url = `fetch_tools.php?category_id=${categoryId}&search=${encodeURIComponent(searchTerm)}`;
    
    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            hideLoading();
            
            if (data.success && data.data && data.data.length > 0) {
                displayTools(data.data);
                updateResultsInfo(data.data.length, searchTerm, categoryId);
                hideEmptyState();
            } else {
                showEmptyState();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            hideLoading();
            showEmptyState();
        });
}

function displayTools(tools) {
    const container = document.getElementById('toolsContainer');
    
    container.innerHTML = tools.map(tool => `
        <div class="col-md-6 col-lg-4">
            <div class="tool-card">
                ${tool.featured ? `
                <div class="card-badge">
                    <i class="fas fa-star"></i>
                    مميز
                </div>
                ` : ''}
                <div class="tool-image">
                    <img src="assets/uploads/${tool.image_path || 'default-tool.jpg'}" 
                         alt="${escapeHtml(tool.name)}"
                         onerror="this.src='assets/uploads/default-tool.jpg'">
                    <div class="tool-overlay">
                        <a href="tool.php?slug=${escapeHtml(tool.slug)}" class="btn btn-light btn-sm">
                            <i class="fas fa-eye me-1"></i>عرض التفاصيل
                        </a>
                    </div>
                </div>
                <div class="tool-content">
                    <div class="tool-category">
                        <i class="fas ${getCategoryIcon(tool.category_id)} me-1"></i>
                        ${escapeHtml(tool.category_name)}
                    </div>
                    <h3 class="tool-title">${escapeHtml(tool.name)}</h3>
                    <p class="tool-description">
                        ${escapeHtml(tool.description)}
                    </p>
                    <div class="tool-meta">
                        <span class="meta-item">
                            <i class="fas fa-clock me-1"></i>
                            ${formatDate(tool.created_at)}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function updateResultsInfo(count, searchTerm, categoryId) {
    const title = document.getElementById('resultsTitle');
    const counter = document.getElementById('resultsCount');
    
    let titleText = 'جميع الأدوات';
    
    if (searchTerm) {
        titleText = `نتائج البحث عن "${searchTerm}"`;
    } else if (categoryId) {
        const activeFilter = document.querySelector('.filter-btn.active');
        titleText = activeFilter ? activeFilter.textContent.trim() : 'الأدوات';
    }
    
    if (title) title.textContent = titleText;
    if (counter) counter.textContent = `${count} أداة`;
}

function showLoading() {
    document.getElementById('loadingState').style.display = 'block';
    document.getElementById('toolsContainer').style.display = 'none';
    document.getElementById('emptyState').style.display = 'none';
}

function hideLoading() {
    document.getElementById('loadingState').style.display = 'none';
    document.getElementById('toolsContainer').style.display = 'flex';
}

function showEmptyState() {
    document.getElementById('emptyState').style.display = 'block';
    document.getElementById('toolsContainer').style.display = 'none';
}

function hideEmptyState() {
    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('toolsContainer').style.display = 'flex';
}

function resetFilters() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.categoryId === '') {
            btn.classList.add('active');
        }
    });
    
    const searchInput = document.getElementById('globalSearch');
    if (searchInput) searchInput.value = '';
    
    loadTools();
}

// Utility functions
function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function formatDate(dateString) {
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString('ar-EG');
    } catch (e) {
        return dateString;
    }
}

function getCategoryIcon(categoryId) {
    const icons = {
        1: 'fa-robot',
        2: 'fa-image',
        3: 'fa-pen-fancy',
        4: 'fa-code',
        5: 'fa-music',
        6: 'fa-video',
        7: 'fa-briefcase'
    };
    return icons[categoryId] || 'fa-cube';
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>