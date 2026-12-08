<?php
session_start();
include('../dbconnect.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM products";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        table{
            width:95%;
            margin:30px auto;
            border-collapse: collapse;
            background:white;
        }
        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }
        th{
            background:#007bff;
            color:white;
        }
        a{
            background:red;
            color:white;
            padding:8px 12px;
            text-decoration:none;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">View Products</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Price</th>
        <th>Category</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['PID']; ?></td>
    <td><?php echo $row['Title']; ?></td>
    <td><?php echo $row['Author']; ?></td>
    <td><?php echo $row['Price']; ?></td>
    <td><?php echo $row['Category']; ?></td>

<td>
    <img src="../uploads/<?php echo $row['Image']; ?>" width="80">
</td>

<td>
    <td>
      
        <a href="edit_product.php?id=<?php echo $row['PID']; ?>">Edit</a>
        <a href="delete_product.php?id=<?php echo $row['PID']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>