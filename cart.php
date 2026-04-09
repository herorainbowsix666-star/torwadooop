<?php
session_start();

// إنشاء السلة 
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// ✅ إضافة منتج للسلة
if(isset($_POST['add'])){
    $item = [
        "id" => $_POST['id'],
        "name" => $_POST['name'],
        "price" => $_POST['price']
    ];

    $_SESSION['cart'][] = $item;

    // رسالة نجاح
    $_SESSION['message'] = "✅ تمت إضافة المنتج للسلة";

    // رجوع للكتب
    header("Location: books.php");
    exit();
}

// ❌ حذف منتج من السلة
if(isset($_GET['remove'])){
    unset($_SESSION['cart'][$_GET['remove']]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>السلة</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>🛒 سلة المشتريات</h2>

<a href="books.php">⬅️ رجوع للكتب</a>

<hr>

<?php
$total = 0;

if(empty($_SESSION['cart'])){
    echo "<p>السلة فاضية </p>";
}else{
    foreach($_SESSION['cart'] as $index => $item){
        echo "<div style='margin:10px; padding:10px; border:1px solid #ccc;'>";
        echo $item['name'] . " - " . $item['price'] . " جنيه ";
        echo "<a href='cart.php?remove=$index' style='color:red;'>❌ حذف</a>";
        echo "</div>";

        $total += $item['price'];
    }

    echo "<hr>";
    echo "<h3>الإجمالي: $total جنيه</h3>";
}
?>

</body>
</html>