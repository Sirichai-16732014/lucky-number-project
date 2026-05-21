<?php
include 'db.php';
$msg = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_sql = "SELECT id FROM users WHERE username = '$username'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $msg = "<p style='color:orange; font-weight:bold;'>⚠️ ชื่อผู้ใช้นี้ถูกใช้งานแล้ว กรุณาใช้ชื่ออื่นครับ</p>";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($conn->query($sql) === TRUE) {
            $msg = "<p style='color:green; font-weight:bold;'>🎉 สมัครสมาชิกสำเร็จ! <a href='login.php'>คลิกที่นี่เพื่อไปล็อกอิน</a></p>";
        } else {
            $msg = "<p style='color:red;'>เกิดข้อผิดพลาดในระบบ: " . $conn->error . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิกเข้าเล่นเกม</title> n
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📝 สมัครสมาชิก</h2>
        <?php echo $msg; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="ตั้งชื่อผู้ใช้งาน" required><br><br>
            <input type="password" name="password" placeholder="ตั้งรหัสผ่าน" required><br><br>
            <button type="submit" name="register">สมัครสมาชิก</button>
        </form>
        <p style="margin-top: 20px; font-size: 0.9rem;">มีบัญชีอยู่แล้ว? <a href="login.php" style="color: #6c5ce7; text-decoration: none; font-weight: bold;">เข้าสู่ระบบที่นี่</a></p>
    </div>
</body>
</html>