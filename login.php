<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $row = mysqli_fetch_assoc($result);

    if($row){
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] == 'admin'){
            header("Location: admin.php");
            exit();
        }else{
            header("Location: books.php");
            exit();
        }
    }else{
        echo "❌ بيانات غلط";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>تسجيل الدخول</h2>

<form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br><br>
    <input type="password" name="password" placeholder="الباسورد" required><br><br>
    <button name="login">دخول</button>
</form>

<a href="register.php">اعمل حساب</a>

</body>
</html>