<?php
include "db.php";
session_start();

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "INSERT INTO users (username, password, role)
    VALUES ('$username', '$password', 'user')");

    $_SESSION['username'] = $username;
    $_SESSION['role'] = 'user';

    header("Location: books.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل حساب جديد</title>

<!-- ربط الـ CSS -->
<link rel="stylesheet" href="style.css">

</head>

<body>

<h2>تسجيل حساب جديد</h2>

<form method="POST">

    <input type="text" name="username" placeholder="اسم المستخدم" required>

    <input type="password" name="password" placeholder="الباسورد" required>

    <button name="register">تسجيل</button>

</form>

<br>

<a href="login.php">عندي حساب</a>

</body>
</html>