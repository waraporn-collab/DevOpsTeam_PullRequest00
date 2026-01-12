<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login Form</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <form class="login-form">
            <h2>ยินดีต้อนรับ</h2>
            <p>กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>

            <div class="input-group">
                <input type="text" required>
                <label>ชื่อผู้ใช้งาน</label>
            </div>

            <div class="input-group">
                <input type="password" required>
                <label>รหัสผ่าน</label>
            </div>

            <div class="options">
                <label><input type="checkbox"> จดจำฉันไว้</label>
                <a href="#">ลืมรหัสผ่าน?</a>
            </div>

            <button type="submit" class="login-btn">เข้าสู่ระบบ</button>

            <div class="register-link">
                ยังไม่มีบัญชี? <a href="#">สมัครสมาชิก</a>
            </div>
        </form>
    </div>

</body>
</html>