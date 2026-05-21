<?php
session_start();
session_destroy(); // ทำลาย session ทั้งหมด
header("Location: login.php"); // ส่งกลับไปหน้าล็อกอิน
exit();
?>