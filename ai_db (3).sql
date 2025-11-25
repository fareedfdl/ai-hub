-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 25 نوفمبر 2025 الساعة 20:38
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ai_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`) VALUES
(1, 'مساعدات ذكية', 'ai-assistants', 'fa-robot'),
(2, 'توليد الصور', 'image-generation', 'fa-image'),
(3, 'كتابة وإبداع', 'writing-creativity', 'fa-pen-fancy'),
(4, 'برمجة وتطوير', 'programming-dev', 'fa-code'),
(5, 'صوتيات وموسيقى', 'audio-music', 'fa-music'),
(6, 'فيديو وحركة', 'video-animation', 'fa-video'),
(7, 'إنتاجية وأعمال', 'productivity-business', 'fa-briefcase');

-- --------------------------------------------------------

--
-- بنية الجدول `favorites`
--

CREATE TABLE `favorites` (
  `user_id` int(11) NOT NULL,
  `tool_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `favorites`
--

INSERT INTO `favorites` (`user_id`, `tool_id`, `added_at`) VALUES
(1, 61, '2025-11-21 21:01:53');

-- --------------------------------------------------------

--
-- بنية الجدول `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `tool_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reviews`
--

INSERT INTO `reviews` (`id`, `tool_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 16, 4, 5, 'جيد', '2025-11-21 20:23:14'),
(2, 65, 4, 5, '', '2025-11-21 20:43:28');

-- --------------------------------------------------------

--
-- بنية الجدول `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `tool_name` varchar(255) NOT NULL,
  `tool_description` text NOT NULL,
  `tool_url` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `submitted_by` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `submissions`
--

INSERT INTO `submissions` (`id`, `tool_name`, `tool_description`, `tool_url`, `image_path`, `category_id`, `submitted_by`, `status`, `submitted_at`) VALUES
(1, 'فريد', 'سسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسسس', 'https://chat.deepseek.com/a/chat/s/cfd94202-eef2-486c-a725-d3b69ba4a331', '6920d1b512d143.63885818.jpg', 4, 4, 'approved', '2025-11-21 20:55:17'),
(2, 'فريد', 'ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss', 'https://chat.deepseek.com/a/chat/s/cfd94202-eef2-486c-a725-d3b69ba4a331', '6920db8cd55532.09990326.jpg', 7, 4, 'rejected', '2025-11-21 21:37:16');

-- --------------------------------------------------------

--
-- بنية الجدول `tools`
--

CREATE TABLE `tools` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `url` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `tools`
--

INSERT INTO `tools` (`id`, `name`, `slug`, `description`, `url`, `image_path`, `category_id`, `featured`, `submitted_by`, `created_at`) VALUES
(1, 'ChatGPT', 'chatgpt', 'نموذج لغوي متقدم من OpenAI للمحادثات والكتابة والبرمجة', 'https://chat.openai.com', 'chatgpt.jpg', 1, 1, 1, '2025-11-21 19:48:58'),
(2, 'Claude AI', 'claude-ai', 'نموذج ذكاء اصطناعي من Anthropic مع سياق طويل وأمان متقدم', 'https://claude.ai', 'claude.jpg', 1, 1, 1, '2025-11-21 19:48:58'),
(3, 'Gemini', 'gemini', 'نموذج جوجل المتقدم للذكاء الاصطناعي متعدد الوسائط', 'https://gemini.google.com', 'gemini.jpg', 1, 1, 1, '2025-11-21 19:48:58'),
(4, 'Microsoft Copilot', 'microsoft-copilot', 'مساعد ذكي من مايكروسوفت مدمج مع Windows ومتصفح Edge', 'https://copilot.microsoft.com', 'copilot.jpg', 1, 1, 1, '2025-11-21 19:48:58'),
(5, 'Meta AI', 'meta-ai', 'مساعد ذكي من ميتا متوفر في واتساب وإنستجرام وفيسبوك', 'https://about.meta.com/ai', 'metaai.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(6, 'Kimi AI', 'kimi-ai', 'مساعد ذكي صيني يدعم السياق الطويل جداً (200K tokens)', 'https://kimi.moonshot.cn', 'kimi.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(7, 'DeepSeek', 'deepseek', 'نموذج ذكاء اصطناعي مفتوح المصدر من الصين', 'https://www.deepseek.com', 'deepseek.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(8, 'Character AI', 'character-ai', 'منصة للدردشة مع شخصيات ذكاء اصطناعي مختلفة', 'https://character.ai', 'characterai.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(9, 'Pi AI', 'pi-ai', 'مساعد ذكي شخصي يركز على المحادثات الودية', 'https://pi.ai', 'pi.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(10, 'You.com', 'you-com', 'محرك بحث ذكي يعمل بالذكاء الاصطناعي', 'https://you.com', 'you.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(11, 'Perplexity AI', 'perplexity-ai', 'مساعد بحثي ذكي يقدم إجابات مع المصادر', 'https://www.perplexity.ai', 'perplexity.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(12, 'Poe', 'poe', 'منصة تجمع عدة نماذج ذكاء اصطناعي في مكان واحد', 'https://poe.com', 'poe.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(13, 'HuggingChat', 'huggingchat', 'مساعد محادثة مفتوح المصدر من Hugging Face', 'https://huggingface.co/chat', 'huggingchat.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(14, 'Groq', 'groq', 'منصة توفر نماذج ذكاء الاصطناعي بسرعة عالية', 'https://groq.com', 'groq.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(15, 'Amazon Q', 'amazon-q', 'مساعد ذكي من أمازون للأعمال والتطوير', 'https://aws.amazon.com/q', 'amazonq.jpg', 1, 0, 1, '2025-11-21 19:48:58'),
(16, 'Midjourney', 'midjourney', 'أداة متقدمة لتوليد الصور الفنية عبر Discord', 'https://www.midjourney.com', 'midjourney.jpg', 2, 1, 1, '2025-11-21 19:48:58'),
(17, 'DALL-E 3', 'dall-e-3', 'نظام توليد الصور من OpenAI مع فهم نصي متقدم', 'https://openai.com/dall-e-3', 'dalle.jpg', 2, 1, 1, '2025-11-21 19:48:58'),
(18, 'Stable Diffusion', 'stable-diffusion', 'نظام مفتوح المصدر لتوليد الصور من النصوص', 'https://stability.ai', 'stabilityai.jpg', 2, 1, 1, '2025-11-21 19:48:58'),
(19, 'Leonardo AI', 'leonardo-ai', 'منصة متقدمة لتوليد الصور والأصول البصرية', 'https://leonardo.ai', 'leonardo.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(20, 'Ideogram', 'ideogram', 'أداة توليد صور تركز على دقة النص والعنوانات', 'https://ideogram.ai', 'ideogram.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(21, 'Playground AI', 'playground-ai', 'منصة ويب لتوليد وتعديل الصور بالذكاء الاصطناعي', 'https://playground.ai', 'playground.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(22, 'NightCafe', 'nightcafe', 'منصة شاملة لتوليد الصور الفنية بأساليب مختلفة', 'https://nightcafe.studio', 'nightcafe.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(23, 'Lexica', 'lexica', 'محرك بحث وتوليد للصور الفنية بالذكاء الاصطناعي', 'https://lexica.art', 'lexica.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(24, 'GetImg AI', 'getimg-ai', 'مجموعة أدوات لتوليد وتعديل الصور بالذكاء الاصطناعي', 'https://getimg.ai', 'getimg.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(25, 'PhotoSonic', 'photosonic', 'أداة توليد صور فوتوغرافية واقعية من النصوص', 'https://photosonic.writesonic.com', 'photosonic.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(26, 'Adobe Firefly', 'adobe-firefly', 'عائلة نماذج الذكاء الاصطناعي الإبداعية من أدوبي', 'https://www.adobe.com/sensei/generative-ai/firefly.html', 'adobe.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(27, 'Canva AI', 'canva-ai', 'أدوات الذكاء الاصطناعي المدمجة في منصة Canva', 'https://www.canva.com/ai', 'canva.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(28, 'Runway ML', 'runway-ml', 'منصة شاملة لتعديل الفيديو والصور بالذكاء الاصطناعي', 'https://runwayml.com', 'runway.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(29, 'DreamStudio', 'dreamstudio', 'واجهة ويب رسمية لـ Stable Diffusion', 'https://dreamstudio.ai', 'dreamstudio.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(30, 'Craiyon', 'craiyon', 'أداة مجانية لتوليد الصور من النصوص (سابقاً DALL-E Mini)', 'https://www.craiyon.com', 'craiyon.jpg', 2, 0, 1, '2025-11-21 19:48:58'),
(31, 'Grammarly', 'grammarly', 'أداة تحرير نصوص ذكية لتحسين القواعد والأسلوب', 'https://www.grammarly.com', 'grammarly.jpg', 3, 1, 1, '2025-11-21 19:48:58'),
(32, 'Jasper AI', 'jasper-ai', 'مساعد كتابة متقدم للمحتوى التسويقي والإبداعي', 'https://www.jasper.ai', 'jasper.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(33, 'WriteSonic', 'writesonic', 'منصة كتابة ذكية للمحتوى التسويقي والويب', 'https://writesonic.com', 'writesonic.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(34, 'Copy.ai', 'copy-ai', 'أداة كتابة محتوى تسويقي وإعلاني بالذكاء الاصطناعي', 'https://www.copy.ai', 'copyai.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(35, 'Rytr', 'rytr', 'مساعد كتابة ذكي لإنشاء محتوى بسرعة وكفاءة', 'https://rytr.me', 'rytr.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(36, 'TextCortex', 'textcortex', 'منصة كتابة ذكية تدعم أكثر من 25 لغة', 'https://textcortex.com', 'textcortex.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(37, 'Simplified', 'simplified', 'منصة متكاملة للتصميم والكتابة بالذكاء الاصطناعي', 'https://simplified.com', 'simplified.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(38, 'NovelAI', 'novelai', 'أداة متخصصة في كتابة القصص والروايات', 'https://novelai.net', 'novelai.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(39, 'Sudowrite', 'sudowrite', 'مساعد كتابة إبداعي للمؤلفين والكتاب', 'https://www.sudowrite.com', 'sudowrite.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(40, 'ShortlyAI', 'shortlyai', 'أداة كتابة تركز على القصص القصيرة والمحتوى الإبداعي', 'https://www.shortlyai.com', 'shortlyai.jpg', 3, 0, 1, '2025-11-21 19:48:58'),
(41, 'GitHub Copilot', 'github-copilot', 'مساعد برمجي ذكي مدمج مع محررات الأكواد', 'https://github.com/features/copilot', 'github-copilot.jpg', 4, 1, 1, '2025-11-21 19:48:58'),
(42, 'Replit AI', 'replit-ai', 'مساعد برمجي مدمج في بيئة Replit للتطوير', 'https://replit.com/site/ai', 'replit.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(43, 'Tabnine', 'tabnine', 'مساعد أكواد ذكي يدعم أكثر من 30 لغة برمجة', 'https://www.tabnine.com', 'tabnine.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(44, 'Mintlify', 'mintlify', 'أداة إنشاء التوثيق البرمجي تلقائياً من الأكواد', 'https://mintlify.com', 'mintlify.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(45, 'Sourcegraph Cody', 'sourcegraph-cody', 'مساعد برمجي ذكي لفهم وتعديل الأكواد الكبيرة', 'https://about.sourcegraph.com/cody', 'cody.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(46, 'Amazon CodeWhisperer', 'amazon-codewhisperer', 'مساعد أكواد من أمازون للمطورين', 'https://aws.amazon.com/codewhisperer', 'amazon-codewhisperer.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(47, 'AI21 Studio', 'ai21-studio', 'منصة نماذج لغوية للتطبيقات البرمجية', 'https://www.ai21.com', 'ai21.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(48, 'Hugging Face', 'hugging-face', 'منصة مفتوحة المصدر للتعلم الآلي ونماذج الذكاء الاصطناعي', 'https://huggingface.co', 'huggingface.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(49, 'Phind', 'phind', 'محرك بحث مخصص للمبرمجين والمطورين', 'https://www.phind.com', 'phind.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(50, 'Cursor', 'cursor', 'محرر أكواد ذكي بميزات الذكاء الاصطناعي المدمجة', 'https://cursor.sh', 'cursor.jpg', 4, 0, 1, '2025-11-21 19:48:58'),
(51, 'Murf AI', 'murf-ai', 'منصة تحويل النص إلى كلام بأصوات طبيعية', 'https://murf.ai', 'murf.jpg', 5, 0, 1, '2025-11-21 19:48:58'),
(52, 'LOVO AI', 'lovo-ai', 'أداة توليد صوتي واقعي للفيديوهات والعروض', 'https://lovo.ai', 'lovo.jpg', 5, 0, 1, '2025-11-21 19:48:58'),
(53, 'ElevenLabs', 'elevenlabs', 'منصة متقدمة لتوليد الكلام من النصوص', 'https://elevenlabs.io', 'elevenlabs.jpg', 5, 0, 1, '2025-11-21 19:48:58'),
(54, 'AIVA', 'aiva', 'أداة تأليف موسيقية بالذكاء الاصطناعي', 'https://www.aiva.ai', 'aiva.jpg', 5, 0, 1, '2025-11-21 19:48:58'),
(55, 'Soundraw', 'soundraw', 'منصة إنشاء موسيقى أصلية بالذكاء الاصطناعي', 'https://soundraw.io', 'soundraw.jpg', 5, 0, 1, '2025-11-21 19:48:58'),
(56, 'Synthesia', 'synthesia', 'منصة إنشاء فيديوهات باستخدام avatars ذكية', 'https://www.synthesia.io', 'synthesia.jpg', 6, 0, 1, '2025-11-21 19:48:58'),
(57, 'HeyGen', 'heygen', 'أداة إنشاء فيديوهات متحدثة بأصوات ووجوه ذكية', 'https://www.heygen.com', 'heygen.jpg', 6, 0, 1, '2025-11-21 19:48:58'),
(58, 'Pictory', 'pictory', 'أداة تحويل النصوص إلى فيديوهات تلقائياً', 'https://pictory.ai', 'pictory.jpg', 6, 0, 1, '2025-11-21 19:48:58'),
(59, 'Runway ML', 'runway-ml-video', 'منصة متقدمة لتعديل الفيديو بالذكاء الاصطناعي', 'https://runwayml.com', 'runway-video.jpg', 6, 0, 1, '2025-11-21 19:48:58'),
(60, 'Descript', 'descript', 'أداة تحرير الفيديو والصوت باستخدام الذكاء الاصطناعي', 'https://www.descript.com', 'descript.jpg', 6, 0, 1, '2025-11-21 19:48:58'),
(61, 'Notion AI', 'notion-ai', 'ميزة الذكاء الاصطناعي المدمجة في تطبيق Notion', 'https://www.notion.so/product/ai', 'notion.jpg', 7, 0, 1, '2025-11-21 19:48:58'),
(62, 'Gamma', 'gamma', 'منصة إنشاء عروض تقديمية ومواقع ويب بالذكاء الاصطناعي', 'https://gamma.app', 'gamma.jpg', 7, 0, 1, '2025-11-21 19:48:58'),
(63, 'Tome', 'tome', 'أداة سرد القصص التفاعلية للعروض التقديمية', 'https://tome.app', 'tome.jpg', 7, 0, 1, '2025-11-21 19:48:58'),
(64, 'Beautiful.AI', 'beautiful-ai', 'أداة إنشاء عروض تقديمية ذكية تت design تلقائياً', 'https://www.beautiful.ai', 'beautifulai.jpg', 7, 0, 1, '2025-11-21 19:48:58'),
(65, 'ChatPDF', 'chatpdf', 'أداة للتفاعل مع ملفات PDF باستخدام الذكاء الاصطناعي', 'https://www.chatpdf.com', 'chatpdf.jpg', 7, 0, 1, '2025-11-21 19:48:58');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `is_admin`, `created_at`) VALUES
(1, 'admin', 'admin@aihub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, '2025-11-20 19:54:41'),
(2, 'user1', 'user1@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2025-11-20 19:54:41'),
(3, 'ahmed', 'ahmed@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0, '2025-11-20 19:54:41'),
(4, 'فريد فضل علي يحيى عبده', 'alzylyfrydfdl@gmail.com', '$2y$10$4fzHXyjzySVpvUvXhHKFsu4FR7GL2MSS52oR1XHf9ovsATwF3t2ZS', 0, '2025-11-21 19:56:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`tool_id`),
  ADD KEY `favorites_ibfk_2` (`tool_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`tool_id`,`user_id`),
  ADD KEY `reviews_ibfk_2` (`user_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `submitted_by` (`submitted_by`);

--
-- Indexes for table `tools`
--
ALTER TABLE `tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `submitted_by` (`submitted_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tools`
--
ALTER TABLE `tools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`);

--
-- قيود الجداول `tools`
--
ALTER TABLE `tools`
  ADD CONSTRAINT `tools_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tools_ibfk_2` FOREIGN KEY (`submitted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
