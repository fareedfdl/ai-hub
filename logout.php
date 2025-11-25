<?php
session_start();

// تدمير جميع متغيرات الجلسة
 $_SESSION = array();

// تدمير الجلسة
session_destroy();

// إعادة التوجيه إلى الصفحة الرئيسية
header("Location: index.php");
exit();
?>