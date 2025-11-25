<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">إنشاء حساب جديد</h3>
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?php 
                            echo $_SESSION['error']; 
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success">
                            <?php 
                            echo $_SESSION['success']; 
                            unset($_SESSION['success']);
                            ?>
                        </div>
                    <?php endif; ?>
                    <!-- تم إصلاح المسار هنا -->
                    <form action="includes/process/register.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">اسم المستخدم</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                            <div class="form-text">يجب أن تكون 6 أحرف على الأقل.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">إنشاء الحساب</button>
                    </form>
                    <hr>
                    <p class="text-center mb-0">لديك حساب بالفعل؟ <a href="index.php?page=login">تسجيل الدخول</a></p>
                </div>
            </div>
        </div>
    </div>
</div>