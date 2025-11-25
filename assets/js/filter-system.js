/**
 * نظام متكامل للبحث والتصفية في الأدوات
 */

class AIToolsFilter {
    constructor() {
        this.currentCategory = '';
        this.currentSearch = '';
        this.isLoading = false;
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadInitialTools();
    }

    bindEvents() {
        // أحداث أزرار التصنيف
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.handleCategoryFilter(e.target);
            });
        });

        // حدث البحث
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleSearch();
            });
        }

        // بحث فوري أثناء الكتابة
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.handleRealTimeSearch(e.target.value);
            });
        }
    }

    handleCategoryFilter(button) {
        // تحديث الحالة النشطة
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        button.classList.add('active');

        // تحديث التصنيف الحالي
        this.currentCategory = button.dataset.categoryId || '';
        
        // إعادة تحميل الأدوات
        this.loadTools();
    }

    handleSearch() {
        const searchInput = document.getElementById('searchInput');
        this.currentSearch = searchInput ? searchInput.value.trim() : '';
        this.loadTools();
    }

    handleRealTimeSearch(query) {
        this.currentSearch = query.trim();
        
        // إلغاء البحث السابق إذا كان موجوداً
        if (this.searchTimeout) {
            clearTimeout(this.searchTimeout);
        }
        
        // تأخير البحث لتحسين الأداء
        this.searchTimeout = setTimeout(() => {
            this.loadTools();
        }, 500);
    }

    async loadTools() {
        if (this.isLoading) return;
        
        this.showLoading();
        this.isLoading = true;

        try {
            const url = this.buildToolsUrl();
            const response = await fetch(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            this.handleToolsResponse(data);
            
        } catch (error) {
            console.error('Error loading tools:', error);
            this.showError('حدث خطأ في تحميل الأدوات. يرجى المحاولة مرة أخرى.');
        } finally {
            this.hideLoading();
            this.isLoading = false;
        }
    }

    buildToolsUrl() {
        const params = new URLSearchParams();
        
        if (this.currentCategory) {
            params.append('category_id', this.currentCategory);
        }
        
        if (this.currentSearch) {
            params.append('search', this.currentSearch);
        }
        
        // إضافة timestamp لمنع التخزين المؤقت
        params.append('_t', Date.now());
        
        return `fetch_tools.php?${params.toString()}`;
    }

    handleToolsResponse(data) {
        const container = document.getElementById('toolsContainer');
        const noResults = document.getElementById('noResults');
        
        if (!data.success || !data.data || data.data.length === 0) {
            this.showNoResults();
            return;
        }

        this.hideNoResults();
        this.renderTools(data.data);
        
        // تحديث عداد النتائج
        this.updateResultsCount(data.data.length);
    }

    renderTools(tools) {
        const container = document.getElementById('toolsContainer');
        
        container.innerHTML = tools.map((tool, index) => `
            <div class="col-md-6 col-lg-4 tool-item" style="animation-delay: ${index * 0.1}s">
                <div class="card h-100 shadow-sm tool-card">
                    <div class="card-img-container position-relative">
                        <img src="assets/uploads/${tool.image_path || 'default-tool.jpg'}" 
                             class="card-img-top" 
                             alt="${this.escapeHtml(tool.name)}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='assets/uploads/default-tool.jpg'">
                        <span class="position-absolute top-0 start-0 m-2 badge bg-primary">
                            <i class="fas ${this.getCategoryIcon(tool.category_id)} me-1"></i>
                            ${this.escapeHtml(tool.category_name)}
                        </span>
                        ${tool.featured ? 
                            '<span class="position-absolute top-0 end-0 m-2 badge bg-warning">' +
                            '<i class="fas fa-star me-1"></i> مميز</span>' : ''}
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${this.escapeHtml(tool.name)}</h5>
                        <p class="card-text flex-grow-1 text-muted">
                            ${this.escapeHtml(tool.description)}
                        </p>
                        <div class="tool-stats d-flex justify-content-between text-muted small mb-2">
                            <span><i class="fas fa-eye me-1"></i> ${tool.views || 0}</span>
                            <span><i class="fas fa-star me-1"></i> ${tool.rating || '--'}</span>
                            <span><i class="fas fa-heart me-1"></i> ${tool.favorite_count || 0}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <a href="tool.php?slug=${this.escapeHtml(tool.slug)}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i> عرض التفاصيل
                            </a>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i> 
                                ${this.formatDate(tool.created_at)}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    getCategoryIcon(categoryId) {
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

    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('ar-EG');
    }

    escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    showLoading() {
        const spinner = document.getElementById('loadingSpinner');
        const container = document.getElementById('toolsContainer');
        
        if (spinner) spinner.style.display = 'block';
        if (container) container.style.display = 'none';
    }

    hideLoading() {
        const spinner = document.getElementById('loadingSpinner');
        if (spinner) spinner.style.display = 'none';
    }

    showNoResults() {
        const container = document.getElementById('toolsContainer');
        const noResults = document.getElementById('noResults');
        
        if (container) container.style.display = 'none';
        if (noResults) noResults.style.display = 'block';
    }

    hideNoResults() {
        const container = document.getElementById('toolsContainer');
        const noResults = document.getElementById('noResults');
        
        if (container) container.style.display = 'flex';
        if (noResults) noResults.style.display = 'none';
    }

    showError(message) {
        const container = document.getElementById('toolsContainer');
        if (container) {
            container.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <h4 class="text-danger">خطأ في التحميل</h4>
                    <p class="text-muted">${message}</p>
                    <button onclick="window.location.reload()" class="btn btn-primary mt-3">
                        <i class="fas fa-redo me-1"></i> إعادة تحميل الصفحة
                    </button>
                </div>
            `;
        }
    }

    updateResultsCount(count) {
        // يمكن إضافة عداد النتائج إذا كان موجوداً في الواجهة
        const counter = document.getElementById('resultsCounter');
        if (counter) {
            counter.textContent = `(${count} نتيجة)`;
        }
    }

    loadInitialTools() {
        this.loadTools();
    }
}

// تهيئة النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    window.toolsFilter = new AIToolsFilter();
});