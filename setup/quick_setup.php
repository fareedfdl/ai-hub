<?php
// إعداد سريع لقاعدة البيانات
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ai_db';

try {
    // الاتصال بدون تحديد قاعدة بيانات
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // إنشاء قاعدة البيانات إذا لم تكن موجودة
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");

    echo "✅ تم إنشاء/الاتصال بقاعدة البيانات<br>";

    // إنشاء الجداول
    $tables = [
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            slug VARCHAR(100) NOT NULL UNIQUE,
            icon VARCHAR(50)
        )",
        
        "CREATE TABLE IF NOT EXISTS tools (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            description TEXT NOT NULL,
            url VARCHAR(255) NOT NULL,
            image_path VARCHAR(255),
            category_id INT NOT NULL,
            featured TINYINT DEFAULT 0,
            submitted_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    ];

    foreach ($tables as $table) {
        $pdo->exec($table);
    }

    echo "✅ تم إنشاء الجداول<br>";

    // إدخال البيانات الأساسية
    $categories = [
        "INSERT IGNORE INTO categories (name, slug, icon) VALUES 
        ('مساعدات ذكية', 'ai-assistants', 'fa-robot'),
        ('توليد الصور', 'image-generation', 'fa-image'),
        ('كتابة وإبداع', 'writing-creativity', 'fa-pen-fancy'),
        ('برمجة وتطوير', 'programming-dev', 'fa-code'),
        ('صوتيات وموسيقى', 'audio-music', 'fa-music'),
        ('فيديو وحركة', 'video-animation', 'fa-video'),
        ('إنتاجية وأعمال', 'productivity-business', 'fa-briefcase')"
    ];

    $tools = [
        "INSERT IGNORE INTO tools (name, slug, description, url, image_path, category_id, featured) VALUES
        ('ChatGPT', 'chatgpt', 'نموذج لغوي متقدم من OpenAI', 'https://chat.openai.com', 'chatgpt.jpg', 1, 1),
        ('Midjourney', 'midjourney', 'أداة توليد الصور الفنية', 'https://midjourney.com', 'midjourney.jpg', 2, 1),
        ('GitHub Copilot', 'github-copilot', 'مساعد برمجي ذكي', 'https://github.com/features/copilot', 'copilot.jpg', 4, 1),
        ('Claude AI', 'claude-ai', 'نموذج ذكاء اصطناعي من Anthropic', 'https://claude.ai', 'claude.jpg', 1, 0),
        ('DALL-E 3', 'dall-e-3', 'نظام توليد الصور من OpenAI', 'https://openai.com/dall-e-3', 'dalle.jpg', 2, 0)"
    ];

    foreach ($categories as $query) {
        $pdo->exec($query);
    }
    
    foreach ($tools as $query) {
        $pdo->exec($query);
    }

    echo "✅ تم إدخال البيانات الأساسية<br>";
    echo "🎉 تم الإعداد بنجاح! يمكنك الآن استخدام الموقع.<br>";

} catch (PDOException $e) {
    echo "❌ خطأ: " . $e->getMessage();
}
?>