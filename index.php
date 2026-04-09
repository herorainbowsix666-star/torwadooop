<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
    
<head>
<meta charset="UTF-8">
<title>مكتبة الحياة</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h2>📚 مكتبة الحياة</h2>
</header>

<div class="hero">
    <h1>مرحباً بك</h1>
    <p>اكتشف أفضل الكتب</p>
</div>

<div class="login-box">
    <form action="login.php" method="POST">

        <h3>تسجيل الدخول</h3>

        <input type="text" name="username" placeholder="اسم المستخدم" required>

        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button type="submit">تسجيل الدخول</button>

    </form>
</div>

</body>
</html>