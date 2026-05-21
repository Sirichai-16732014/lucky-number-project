<?php
session_start();
// ถ้าแอบเข้ามาหน้าเกมโดยที่ยังไม่ได้ล็อกอิน ให้เด้งกลับไปหน้าล็อกอินก่อน
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เกมทายตัวเลขนำโชค</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h3>👋 สวัสดีคุณ, <span style="color: #6c5ce7;"><?php echo $_SESSION['username']; ?></span></h3>
        <h2>🎮 เกมเสี่ยงทายตัวเลข (0-9)</h2>
        <p>ลองทายซิว่าเลขรอบนี้จะเป็นเลขอะไร?</p>
        
        <input type="number" id="guest-input" min="0" max="9" placeholder="ใส่เลข 0-9">
        <br><br>
        <button id="play-btn">ส่งคำตอบ</button>

        <div id="result-display" style="margin-top: 20px; font-weight: bold; font-size: 1.2rem;"></div>
        
        <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">
        <a href="logout.php" style="color: #ff4757; text-decoration: none; font-size: 0.9rem; font-weight: bold;">ออกจากระบบ</a>
    </div>

    <script>
        document.getElementById('play-btn').addEventListener('click', function() {
            let userGuess = document.getElementById('guest-input').value;
            if(userGuess === "") {
                alert("กรุณาใส่ตัวเลขก่อนครับ");
                return;
            }

            let systemNumber = Math.floor(Math.random() * 10);
            let resultBox = document.getElementById('result-display');

            if (parseInt(userGuess) === systemNumber) {
                resultBox.innerHTML = `<span style="color:green;">🎉 ยินดีด้วยคุณทายถูก! เลขคือ ${systemNumber}</span>`;
            } else {
                resultBox.innerHTML = `<span style="color:red;">❌ เสียใจด้วยคุณทายผิด! เลขที่ออกคือ ${systemNumber}</span>`;
            }
        });
    </script>
</body>
</html>