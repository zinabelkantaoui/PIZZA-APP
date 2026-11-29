<?php
session_start();
session_destroy(); // كيمسح السيسيو باش يخرج المستخدم
header("Location: login.php"); // كيرجعو لصفحة الدخول
exit();
?>