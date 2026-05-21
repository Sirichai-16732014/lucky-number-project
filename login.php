<?php
include 'db.php';
session_start(); // เปิดใช้งาน session เพื่อจำค่าว่าผู้ใช้ล็อกอินแล้ว
$msg = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ค้นหาชื่อผู้ใช้ในฐานข้อมูล
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // ตรวจสอบรหัสผ่านที่เข้ารหัสไว้ใน DB กับที่ผู้ใช้พิมพ์เข้ามา
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username']; // จำชื่อผู้ใช้ไว้
            header("Location: game.php"); // ส่งผู้ใช้กระโดดไปหน้าเล่นเกมทันที
            exit();
        } else {
            $msg = "<p style='color:red; font-weight:bold;'>❌ รหัสผ่านไม่ถูกต้อง!</p>";
        }
    } else {
        $msg = "<p style='color:red; font-weight:bold;'>❌ ไม่พบชื่อผู้ใช้งานนี้ในระบบ!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>🔐 เข้าสู่ระบบ</h2>
        <?php echo $msg; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="ชื่อผู้ใช้งาน" required><br><br>
            <input type="password" name="password" placeholder="รหัสผ่าน" required><br><br>
            <button type="submit" name="login">เข้าสู่ระบบ</button>
        </form>
        <p style="margin-top: 20px; font-size: 0.9rem;">ยังไม่มีบัญชี? <a href="register.php" style="color: #6c5ce7; text-decoration: none; font-weight: bold;">สมัครสมาชิกที่นี่</a></p>
    </div>
</body>
</html>