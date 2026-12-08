<?php
session_start();
include('../dbconnect.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE PID='$id'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $update = "UPDATE products 
               SET Title='$title',
                   Author='$author',
                   Price='$price',
                   Category='$category'
               WHERE PID='$id'";

    if(mysqli_query($con, $update))
    {
        header("Location: view_products.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        .box{
            width:500px;
            background:white;
            margin:50px auto;
            padding:30px;
            box-shadow:0 0 10px gray;
        }
        input{
            width:95%;
            padding:10px;
            margin:10px 0;
        }
        button{
            padding:10px 20px;
            background:green;
            color:white;
            border:none;
        }
    </style>
</head>
<body>

<div class="box">
<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="title" value="<?php echo $row['Title']; ?>" required>
    <input type="text" name="author" value="<?php echo $row['Author']; ?>" required>
    <input type="number" name="price" value="<?php echo $row['Price']; ?>" required>
    <input type="text" name="category" value="<?php echo $row['Category']; ?>" required>

    <button type="submit" name="update">Update Product</button>
</form>
</div>

</body>
</html>