<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "❌ لازم تسجل دخول كـ admin";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <h2>👑 لوحة تحكم الأدمن</h2>
</header>

<div style="padding:20px;">
    <h3>مرحباً بك يا Admin</h3>

    <a href="books.php" class="btn">📚 عرض الكتب</a>
</div>
<h3>➕ إضافة كتاب</h3>

<form action="add_book.php" method="POST">

    <input type="text" name="name" placeholder="اسم الكتاب" required><br><br>

    <input type="text" name="author" placeholder="المؤلف" required><br><br>

    <input type="number" name="price" placeholder="السعر" required><br><br>

    <input type="text" name="image" placeholder="اسم الصورة " required><br><br>

    <button type="submit">إضافة</button>

</form>
</body>
</html>