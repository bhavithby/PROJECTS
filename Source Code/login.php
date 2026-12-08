<?php

include "dbconnect.php";


if (isset($_POST['submit'])) {
  if ($_POST['submit'] == "login") {

    $username = mysqli_real_escape_string($con, $_POST['login_username']);
    $password = mysqli_real_escape_string($con, $_POST['login_password']);

    $query = "SELECT * FROM users WHERE UserName = '$username' AND Password = '$password'";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));

    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      session_start();
      $_SESSION['user'] = $row['UserName'];
      header("Location: index.php?Message=" . urlencode("Successfully Logged In. Access Granted."));
    } else {
      header("Location: index.php?Message=" . urlencode("Authentication Failure: Incorrect Credentials."));
    }
  }
}
?>