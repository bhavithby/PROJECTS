<?php
session_start();
include('../dbconnect.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM users";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }
        table{
            width:70%;
            margin:30px auto;
            border-collapse: collapse;
            background:white;
        }
        th, td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }
        th{
            background:#007bff;
            color:white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Registered Users</h2>

<table>
<tr>
    <th>Username</th>
    <th>Password</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['UserName']; ?></td>
    <td><?php echo $row['Password']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>