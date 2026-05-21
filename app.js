document.getElementById('spin-btn').addEventListener('click', function() {
    // สุ่มเลข 00 - 99
    let randomNumber = Math.floor(Math.random() * 100);
    
    // จัดฟอร์แมตให้มีเลข 0 นำหน้าถ้าต่ำกว่า 10 (เช่น 05)
    let formattedNumber = randomNumber.toString().padStart(2, '0');
    
    // แสดงผลบนหน้าเว็บ
    document.getElementById('number-display').innerText = formattedNumber;
});