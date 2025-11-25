document.addEventListener('DOMContentLoaded', function() {
    // ========== Dark Mode Toggle ==========
    const darkModeToggle = document.getElementById('darkModeToggle');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    document.documentElement.setAttribute('data-theme', currentTheme);
    if (currentTheme === 'dark') darkModeToggle.checked = true;

    darkModeToggle.addEventListener('change', function() {
        const theme = this.checked ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    });

    // ========== Navbar Scroll Effect ==========
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // ========== Smart Image Loading ==========
    window.handleImageError = function(img) {
        const toolName = img.alt || 'AI Tool';
        const firstLetter = toolName.charAt(0).toUpperCase();
        
        // إنشاء صورة بديلة بتدرج لوني
        const canvas = document.createElement('canvas');
        canvas.width = 400;
        canvas.height = 300;
        const ctx = canvas.getContext('2d');
        
        // خلفية متدرجة
        const gradient = ctx.createLinearGradient(0, 0, 400, 300);
        gradient.addColorStop(0, '#667eea');
        gradient.addColorStop(1, '#764ba2');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, 400, 300);
        
        // نص الحرف الأول
        ctx.fillStyle = 'white';
        ctx.font = 'bold 80px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(firstLetter, 200, 150);
        
        // تعيين الصورة البديلة
        img.src = canvas.toDataURL();
        img.style.objectFit = 'cover';
        img.onerror = null; // منع تكرار الخطأ
    };

    // ========== Search and Filter System ==========
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const toolsContainer = document.getElementById('toolsContainer');
    const loadingSpinner = document.getElementById('loadingSpinner');

    function fetchAndDisplayTools(categoryId = '', search = '') {
        if (loadingSpinner) loadingSpinner.style.display = 'block';
        if (toolsContainer) toolsContainer.innerHTML = '';

        const url = `fetch_tools.php?category_id=${categoryId}&search=${encodeURIComponent(search)}`;

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (loadingSpinner) loadingSpinner.style.display = 'none';
                
                if (data.success && data.data && data.data.length > 0) {
                    displayTools(data.data);
                } else {
                    showNoToolsMessage();
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                if (loadingSpinner) loadingSpinner.style.display = 'none';
                showErrorMessage();
            });
    }

    function displayTools(tools) {
        toolsContainer.innerHTML = tools.map((tool, index) => {
            const imageUrl = `assets/uploads/${tool.image_path || 'default-tool.jpg'}`;
            const categoryIcon = getCategoryIcon(tool.category_id);
            
            return `
            <div class="col-md-6 col-lg-4 tool-item" style="animation-delay: ${index * 0.1}s">
                <div class="card h-100 shadow-sm">
                    <div class="card-img-container position-relative">
                        <img src="${imageUrl}" 
                             class="card-img-top" 
                             alt="${tool.name}"
                             style="height: 200px; object-fit: cover;"
                             onerror="handleImageError(this)">
                        <span class="position-absolute top-0 start-0 m-2 badge bg-primary">
                            <i class="fas ${categoryIcon} me-1"></i>
                            ${tool.category_name}
                        </span>
                        ${tool.featured ? `
                        <span class="position-absolute top-0 end-0 m-2 badge bg-warning">
                            <i class="fas fa-star me-1"></i> مميز
                        </span>` : ''}
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${tool.name}</h5>
                        <p class="card-text flex-grow-1 text-muted">
                            ${tool.description}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <a href="tool.php?slug=${tool.slug}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i> عرض التفاصيل
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i> 
                                ${new Date(tool.created_at).toLocaleDateString('ar-EG')}
                            </small>
                        </div>
                    </div>
                </div>
            </div>`;
        }).join('');

        // إضافة مستمعات الأخطاء للصور
        document.querySelectorAll('.card-img-top').forEach(img => {
            img.addEventListener('error', function() {
                handleImageError(this);
            });
        });
    }

    function showNoToolsMessage() {
        toolsContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">لم نعثر على أدوات</h4>
                <p class="text-muted">جرب البحث بكلمات أخرى أو استعرض جميع التصنيفات</p>
                <button onclick="fetchAndDisplayTools()" class="btn btn-primary mt-3">
                    <i class="fas fa-redo me-1"></i> عرض جميع الأدوات
                </button>
            </div>
        `;
    }

    function showErrorMessage() {
        toolsContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                <h4 class="text-danger">حدث خطأ في التحميل</h4>
                <p class="text-muted">يرجى التحقق من اتصال الإنترنت وتحديث الصفحة</p>
                <button onclick="window.location.reload()" class="btn btn-primary mt-3">
                    <i class="fas fa-redo me-1"></i> إعادة تحميل الصفحة
                </button>
            </div>
        `;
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

    // ========== Event Listeners ==========
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const search = searchInput.value.trim();
            fetchAndDisplayTools('', search);
        });
    }

    if (filterButtons.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const categoryId = this.dataset.categoryId || '';
                const search = searchInput ? searchInput.value.trim() : '';
                fetchAndDisplayTools(categoryId, search);
            });
        });
    }

    // ========== Initialize Tools ==========
    if (toolsContainer) {
        fetchAndDisplayTools();
    }

    // ========== Back to Top Button ==========
    const backToTopButton = document.getElementById('backToTop');
    if (backToTopButton) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // جعل الدوال متاحة globally
    window.fetchAndDisplayTools = fetchAndDisplayTools;
});

// تهيئة الصفحة عند التحميل
window.addEventListener('load', function() {
    console.log('AI Hub loaded successfully!');
});