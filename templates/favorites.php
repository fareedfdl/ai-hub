<div class="container mt-5">
    <h1 class="mb-4"><i class="fas fa-heart"></i> أدواتي المفضلة</h1>
    <div class="row g-4">
        <?php $favorites = getUserFavorites($pdo, $_SESSION['user_id']); ?>
        <?php if (empty($favorites)): ?>
            <div class="col-12">
                <p>لم تقم بإضافة أي أدوات إلى المفضلة بعد.</p>
                <a href="index.php" class="btn btn-primary">استكشف الأدوات</a>
            </div>
        <?php else: ?>
            <?php foreach ($favorites as $tool): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <img src="uploads/<?php echo htmlspecialchars($tool['image_path'] ?? 'placeholder.png'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($tool['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary mb-2 align-self-start"><?php echo htmlspecialchars($tool['category_name']); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($tool['name']); ?></h5>
                            <a href="tool.php?slug=<?php echo htmlspecialchars($tool['slug']); ?>" class="btn btn-primary mt-auto">عرض التفاصيل</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>