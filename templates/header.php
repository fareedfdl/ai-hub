<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Hub - المنصة العربية الشاملة للذكاء الاصطناعي</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="اكتشف أقوى أدوات الذكاء الاصطناعي في مكان واحد. منصة AI Hub تجمع أفضل التطبيقات والأدوات الذكية لتعزيز إنتاجيتك وإبداعك.">
    <meta name="keywords" content="ذكاء اصطناعي, AI, أدوات ذكية, ChatGPT, Midjourney, برمجة, تصميم, كتابة">
    <meta name="author" content="AI Hub">
    
    <!-- Open Graph -->
    <meta property="og:title" content="AI Hub - المنصة العربية للذكاء الاصطناعي">
    <meta property="og:description" content="اكتشف أقوى أدوات الذكاء الاصطناعي في مختلف المجالات">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo isset($_SERVER['HTTPS']) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts (Cairo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* تحسينات الهيدر */
        .navbar-main {
            background: linear-gradient(135deg, rgba(52, 58, 64, 0.98) 0%, rgba(33, 37, 41, 0.98) 100%);
            backdrop-filter: blur(15px);
            padding: 1rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .navbar-main.scrolled {
            padding: 0.7rem 0;
            background: rgba(33, 37, 41, 0.95);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            font-weight: 600;
            padding: 0.5rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            right: 1rem;
            left: 1rem;
            height: 2px;
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .nav-link:hover::before,
        .nav-link.active::before {
            transform: scaleX(1);
        }
        
        .nav-link:hover {
            color: #fff !important;
            background: rgba(111, 66, 193, 0.1);
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }
        
        .dropdown-menu {
            background: rgba(33, 37, 41, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .dropdown-item {
            color: rgba(255, 255, 255, 0.9);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border-radius: 6px;
            margin: 0.1rem 0.5rem;
            width: auto;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #6f42c1, #8b5cf6);
            color: white;
            transform: translateX(-5px);
        }
        
        .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* تحسين زر الوضع الليلي */
        .dark-mode-toggle {
            width: 50px;
            height: 26px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .dark-mode-toggle.active {
            background: #6f42c1;
        }
        
        .toggle-slider {
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translateX(0);
        }
        
        .dark-mode-toggle.active .toggle-slider {
            transform: translateX(24px);
        }
        
        /* تحسين الشريط العلوي للمسؤول */
        .admin-badge {
            background: linear-gradient(135deg, #ffd700, #ffa500);
            color: #000;
            font-weight: 700;
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
        }
        
        /* تحسينات للجوال */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(33, 37, 41, 0.98);
                backdrop-filter: blur(15px);
                border-radius: 12px;
                margin-top: 1rem;
                padding: 1rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .nav-link {
                margin: 0.2rem 0;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-main fixed-top" id="mainNavbar">
        <div class="container">
            <!-- الشعار -->
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-brain me-2"></i>
                AI Hub
            </a>
            
            <!-- زر القائمة في الجوال -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                    aria-controls="navbarContent" aria-expanded="false" aria-label="تبديل التنقل">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- محتوى القائمة -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- القائمة الرئيسية -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] === 'home') ? 'active' : ''; ?>" 
                           href="index.php">
                            <i class="fas fa-home me-1"></i>
                            الرئيسية
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'submit') ? 'active' : ''; ?>" 
                           href="index.php?page=submit">
                            <i class="fas fa-plus-circle me-1"></i>
                            أضف أداة
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#all-tools">
                            <i class="fas fa-th-large me-1"></i>
                            جميع الأدوات
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#categories">
                            <i class="fas fa-tags me-1"></i>
                            التصنيفات
                        </a>
                    </li>
                </ul>
                
                <!-- العناصر الجانبية -->
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <!-- زر البحث (يمكن تفعيله لاحقاً) -->
                    <li class="nav-item me-2">
                        <a class="nav-link search-trigger" href="#" title="بحث">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                    
                    <!-- زر الوضع الليلي -->
                    <li class="nav-item me-3">
                        <div class="dark-mode-toggle" id="darkModeToggle">
                            <div class="toggle-slider">
                                <i class="fas fa-moon" style="font-size: 0.7rem; color: #666;"></i>
                            </div>
                        </div>
                    </li>
                    
                    <!-- قائمة المستخدم -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" 
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar me-2">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="user-info">
                                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                    <?php if (isAdmin()): ?>
                                        <span class="admin-badge d-block">مدير</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <!-- معلومات المستخدم -->
                                <li class="dropdown-header">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                                            <div class="text-muted small">عضو منذ <?php 
                                                // يمكن إضافة تاريخ التسجيل هنا لاحقاً
                                                echo '2024';
                                            ?></div>
                                        </div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                
                                <!-- روابط المستخدم -->
                                <li>
                                    <a class="dropdown-item" href="index.php?page=dashboard">
                                        <i class="fas fa-tachometer-alt me-2"></i>
                                        لوحة التحكم
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?page=favorites">
                                        <i class="fas fa-heart me-2"></i>
                                        المفضلة
                                        <?php
                                        $favorites_count = 0;
                                        if (isset($_SESSION['user_id'])) {
                                            $favorites_count = count(getUserFavorites($pdo, $_SESSION['user_id']));
                                        }
                                        if ($favorites_count > 0): ?>
                                            <span class="badge bg-primary float-start"><?php echo $favorites_count; ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-history me-2"></i>
                                        سجل النشاط
                                    </a>
                                </li>
                                
                                <!-- قسم المدير -->
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header text-warning">
                                        <i class="fas fa-crown me-2"></i>
                                        أدوات المدير
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-warning" href="index.php?page=admin">
                                            <i class="fas fa-cogs me-2"></i>
                                            إدارة الموقع
                                            <span class="badge-notification">!</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-warning" href="#">
                                            <i class="fas fa-chart-bar me-2"></i>
                                            الإحصائيات
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <!-- إعدادات وتسجيل الخروج -->
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-cog me-2"></i>
                                        الإعدادات
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="logout.php">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        تسجيل الخروج
                                    </a>
                                </li>
                            </ul>
                        </li>
                    
                    <?php else: ?>
                        <!-- روابط الزوار -->
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm me-2" href="index.php?page=login">
                                <i class="fas fa-sign-in-alt me-1"></i>
                                دخول
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="index.php?page=register">
                                <i class="fas fa-user-plus me-1"></i>
                                إنشاء حساب
                            </a>
                        </li>
                    <?php endif; ?>
                    
                </ul>
            </div>
        </div>
    </nav>

    <!-- مساحة للهيدر الثابت -->
    <div style="height: 80px;" id="headerSpacer"></div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript المخصص -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // تأثير التمرير على الهيدر
        const navbar = document.getElementById('mainNavbar');
        const headerSpacer = document.getElementById('headerSpacer');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // تفعيل الوضع الليلي
        const darkModeToggle = document.getElementById('darkModeToggle');
        const currentTheme = localStorage.getItem('theme') || 'light';
        
        // تعيين الوضع الحالي
        document.documentElement.setAttribute('data-theme', currentTheme);
        if (currentTheme === 'dark') {
            darkModeToggle.classList.add('active');
        }
        
        darkModeToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            const theme = this.classList.contains('active') ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        });
        
        // تنشيط الروابط النشطة
        function setActiveNavLink() {
            const currentPage = window.location.href;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.href === currentPage) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        }
        
        setActiveNavLink();
        
        // تحسين التنقل السلس
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const target = document.getElementById(targetId);
                if (target) {
                    const headerHeight = document.getElementById('mainNavbar').offsetHeight;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // إضافة تأثيرات عند التمرير
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, observerOptions);
        
        // مراقبة العناصر لإضافة تأثيرات
        document.querySelectorAll('.nav-link, .dropdown-item').forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(10px)";
            el.style.transition = "opacity 0.3s ease, transform 0.3s ease";
            observer.observe(el);
        });
    });
    
    // وظيفة للبحث (يمكن تطويرها لاحقاً)
    function toggleSearch() {
        // يمكن إضافة شريط بحث منبثق هنا
        alert('سيتم تفعيل نظام البحث المتقدم قريباً!');
    }
    </script>
</body>
</html>