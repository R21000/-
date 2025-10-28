<?php
require_once 'config.php';

// تدمير الجلسة
session_start();
session_unset();
session_destroy();

// إعادة توجيه المستخدم لصفحة تسجيل الدخول
header('Location: login.php');
exit;
?>
