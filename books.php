<?php
include "db.php";
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// عدد المنتجات في السلة
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// عرض الكتب
$result = mysqli_query($conn, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الكتب</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>📚 الكتب</h2>

<a href="logout.php">🚪 تسجيل خروج</a> |
<a href="cart.php">🛒 السلة (<?php echo $cart_count; ?>)</a>

<br><br>

<!-- رسالة الإضافة -->
<?php if(isset($_SESSION['message'])){ ?>
    <div style="background:green; color:white; padding:10px; margin:10px; border-radius:10px; width:300px;">
        <?php 
        echo $_SESSION['message']; 
        unset($_SESSION['message']);
        ?>
    </div>
<?php } ?>

<!-- زرار إضافة كتاب للأدمن -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>
    <a href="add_book.php" style="background:#059669;color:white;padding:10px;border-radius:10px;text-decoration:none;">
        ➕ إضافة كتاب
    </a>
<?php } ?>

<div class="books">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="book-card">

    <img src="images/<?php echo $row['image']; ?>">

    <h3><?php echo $row['name']; ?></h3>
    <p><?php echo $row['author']; ?></p>
    <span><?php echo $row['price']; ?> جنيه</span>

    <br><br>

    <!-- زرار أضف للسلة -->
    <form method="POST" action="cart.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
        <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
        <button type="submit" name="add">🛒 أضف للسلة</button>
    </form>

    <br>

    <!-- حذف للأدمن -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>
        <a href="delete_book.php?id=<?php echo $row['id']; ?>" style="color:red;">❌ حذف</a>
    <?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>