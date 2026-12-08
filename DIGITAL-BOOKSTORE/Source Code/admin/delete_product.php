<?php
session_start();
include('../dbconnect.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$query = "DELETE FROM products WHERE PID='$id'";

if(mysqli_query($con, $query))
{
    header("Location: view_products.php");
}
?>