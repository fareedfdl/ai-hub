-- تحديث قاعدة البيانات بإضافة حقل المشاهدات
ALTER TABLE tools ADD COLUMN IF NOT EXISTS views INT DEFAULT 0;

-- تحديث بعض البيانات التجريبية
UPDATE tools SET views = FLOOR(RAND() * 1000) WHERE views = 0;

-- إضافة بعض التقييمات التجريبية
INSERT IGNORE INTO reviews (tool_id, user_id, rating, comment) VALUES
(1, 1, 5, 'أداة رائعة ومفيدة جداً!'),
(1, 2, 4, 'جيدة ولكن تحتوي على بعض القيود'),
(2, 1, 5, 'مذهلة في توليد الصور الفنية'),
(3, 2, 5, 'مساعد لا غنى عنه للمبرمجين');

-- إضافة بعض المفضلات التجريبية
INSERT IGNORE INTO favorites (user_id, tool_id) VALUES
(1, 1), (1, 2), (1, 3),
(2, 1), (2, 4);