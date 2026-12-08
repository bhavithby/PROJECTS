<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            text-align: center;
        }
        .box{
            width: 500px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            box-shadow: 0px 0px 10px gray;
        }
        a{
            display: block;
            margin: 15px;
            padding: 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Admin Dashboard</h1>
    <h3>Welcome <?php echo $_SESSION['admin']; ?></h3>

    <a href="add_product.php">Add Product</a>
    <a href="view_products.php">View Products</a>
    <a href="view_users.php">View Users</a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>