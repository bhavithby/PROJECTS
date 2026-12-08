<?php
session_start();
include('../dbconnect.php');

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) > 0)
    {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    }
    else
    {
        echo "<script>alert('Invalid Admin Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
        }
        .login-box{
            width: 350px;
            background: white;
            padding: 30px;
            margin: 100px auto;
            box-shadow: 0px 0px 10px gray;
            text-align: center;
        }
        input{
            width: 90%;
            padding: 10px;
            margin: 10px;
        }
        button{
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>