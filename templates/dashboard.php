<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>مرحباً بك، <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <a href="logout.php" class="btn btn-outline-danger">تسجيل الخروج</a>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h4>لوحة التحكم</h4>
                </div>
                <div class="card-body">
                    <p>من هنا يمكنك إدارة أدواتك المفضلة ومراجعة مساهماتك.</p>
                    <a href="index.php" class="btn btn-primary">العودة إلى الرئيسية</a>
                </div>
            </div>
            <!-- يمكن إضافة المزيد من الأقسام هنا مثل "الأدوات التي أضفتها" أو "المفضلة" -->
        </div>
    </div>
</div>