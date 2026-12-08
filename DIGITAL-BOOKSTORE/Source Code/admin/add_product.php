<?php
session_start();
include('../dbconnect.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['add']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $mrp = $_POST['mrp'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $available = $_POST['available'];
    $publisher = $_POST['publisher'];
    $edition = $_POST['edition'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $language = $_POST['language'];
    $page = $_POST['page'];
    $weight = $_POST['weight'];

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp, "../uploads/".$image);

    $query = "INSERT INTO products
    (Title, Author, MRP, Price, Discount, Available, Publisher, Edition, Category, Description, Language, page, weight, Image)
    VALUES
    ('$title','$author','$mrp','$price','$discount','$available','$publisher','$edition','$category','$description','$language','$page','$weight','$image')";

    if(mysqli_query($con, $query))
    {
        echo "<script>alert('Product Added Successfully');</script>";
    }
    else
    {
        echo mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Title" required><br><br>
<input type="text" name="author" placeholder="Author" required><br><br>
<input type="number" name="mrp" placeholder="MRP" required><br><br>
<input type="number" name="price" placeholder="Price" required><br><br>
<input type="number" name="discount" placeholder="Discount" required><br><br>
<input type="number" name="available" placeholder="Available Quantity" required><br><br>
<input type="text" name="publisher" placeholder="Publisher" required><br><br>
<input type="text" name="edition" placeholder="Edition" required><br><br>
<input type="text" name="category" placeholder="Category" required><br><br>
<textarea name="description" placeholder="Description"></textarea><br><br>
<input type="text" name="language" placeholder="Language" required><br><br>
<input type="number" name="page" placeholder="Pages" required><br><br>
<input type="text" name="weight" placeholder="Weight" required><br><br>

<label>Select Book Image:</label><br>
<input type="file" name="image" required><br><br>

<button type="submit" name="add">Add Product</button>

</form>

</body>
</html>