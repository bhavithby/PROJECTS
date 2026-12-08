<?php

session_start();
if (!isset($_SESSION['user']))
    header("location: index.php?Message=Login To Continue");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Books">
    <meta name="author" content="Amey Thakur">
    <title>BOOKVERSE | Categories</title>
    <!-- Bootstrap Core Framework -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/my.css" rel="stylesheet">

    <style>
        #books {
            margin-bottom: 50px;
        }

        @media only screen and (width: 767px) {
            body {
                margin-top: 150px;
            }
        }

        #books .row {
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: 800;
        }

        @media only screen and (max-width: 760px) {
            #books .row {
                margin-top: 10px;
            }
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-default navbar-fixed-top navbar-inverse"
     style="background:#000000 !important; border:none !important; height:85px;">

    <div style="position:absolute; left:15px; top:8px; z-index:1001;">
        <img src="img/logo1.png" alt="BOOKVERSE" style="height:75px;">
    </div>

    <div class="container-fluid">

        <div class="navbar-header">

            <div style="
                position:absolute;
                left:50%;
                top:8px;
                transform:translateX(-50%);
                text-align:center;
                z-index:1000;">

                <div style="
                    color:#D67B22;
                    font-size:42px;
                    font-weight:bold;
                    line-height:40px;
                    margin-top:7px;">
                    BOOKVERSE
                </div>

                <div style="
                    color:#ffffff;
                    font-size:14px;
                    margin-top:7px;">
                    Web-based platform for browsing, purchasing and managing digital books.
                </div>

            </div>

            <button type="button" class="navbar-toggle collapsed"
                data-toggle="collapse"
                data-target="#bs-example-navbar-collapse-1">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

        </div>

        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

            <ul class="nav navbar-nav navbar-right"
                style="position:absolute; right:20px; top:0px;">

                <?php
                if (!isset($_SESSION['user'])) {
                ?>
                    <li>
                        <a href="index.php" class="btn btn-lg">Login</a>
                    </li>

                    <li>
                        <a href="index.php" class="btn btn-lg">Sign Up</a>
                    </li>

                <?php
                } else {
                ?>

                    <li>
                        <a href="#" class="btn btn-lg">
                            <span class="glyphicon glyphicon-user"></span>
                            Hello, <?php echo htmlspecialchars($_SESSION['user']); ?>
                        </a>
                    </li>

                    <li>
                        <a href="cart.php" class="btn btn-lg">
                            <span class="glyphicon glyphicon-shopping-cart"></span>
                            Cart
                        </a>
                    </li>

                    <li>
                        <a href="destroy.php" class="btn btn-lg">
                            <span class="glyphicon glyphicon-log-out"></span>
                            Logout
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>




<div id="searchbox" class="container-fluid"
     style="
     width:112%;
     margin-left:-6%;
     margin-right:-6%;
     margin-top:85px;
     background:linear-gradient(to bottom, #000000, #D67B22);">

    <form role="search" method="POST" action="Result.php">

        <input type="text"
               class="form-control"
               name="keyword"
               style="
               width:80%;
               margin:20px 10%;
               height:45px;
               border-radius:50px;
               border:2px solid #D67B22;
               padding-left:25px;
               font-size:18px;"

               placeholder="🔍 Search for a Book, Author, or Category">

    </form>

</div>





   

        <?php
        include "dbconnect.php";

        /**
         * Category Persistence
         * Synchronizes the requested category with the session state.
         */
       if (isset($_GET['value'])) {
    $_SESSION['category'] = $_GET['value'];
}

if (isset($_SESSION['category'])) {
    $category = $_SESSION['category'];
} else {
    $category = "Entrance Exam";
}
    

        /**
         * Inventory Sorting Subsystem
         * Implements dynamic SQL query construction to facilitate user-defined 
         * sorting by price metrics and discount percentages.
         */
        if (isset($_POST['sort'])) {
            if ($_POST['sort'] == "price") {
                $query = "SELECT * FROM products WHERE Category='$category' ORDER BY Price";
                $result = mysqli_query($con, $query) or die(mysqli_error($con));
                ?>
                <script type="text/javascript">
                    document.getElementById('select').Selected = $_POST['sort'];
                </script>
                <?php
            } else
                if ($_POST['sort'] == "priceh") {
                    $query = "SELECT * FROM products WHERE Category='$category' ORDER BY Price DESC";
                    $result = mysqli_query($con, $query) or die(mysqli_error($con));
                } else
                    if ($_POST['sort'] == "discount") {
                        $query = "SELECT * FROM products WHERE Category='$category' ORDER BY Discount DESC";
                        $result = mysqli_query($con, $query) or die(mysqli_error($con));
                    } else
                        if ($_POST['sort'] == "discountl") {
                            $query = "SELECT * FROM products WHERE Category='$category' ORDER BY Discount";
                            $result = mysqli_query($con, $query) or die(mysqli_error($con));
                        }
        } else {


    $query = "SELECT * FROM products WHERE Category='$category'";

    $result = mysqli_query($con, $query) or die(mysqli_error($con));

}

        $i = 0;
        echo '<div class="container-fluid" id="books">
        <div class="row">
          <div class="col-xs-12 text-center" id="heading">
                 <h2 style="color:rgb(228, 55, 25);text-transform:uppercase;margin-bottom:0px;"> ' . $category . ' STORE </h2>
           </div>
        </div>
        <div class="container fluid">
             <div class="row">
                  <div class="col-sm-5 col-sm-offset-6 col-md-5 col-md-offset-7 col-lg-4 col-lg-offset-8">
                       <form action="';
        echo $_SERVER['PHP_SELF'];
        echo '" method="post" class="pull-right">
                           <label for="sort">Sort by &nbsp: &nbsp</label>
                            <select name="sort" id="select" onchange="form.submit()">
                                <option value="default" name="default"  selected="selected">Select</option>
                                <option value="price" name="price">Low To High Price </option>
                                <option value="priceh" name="priceh">Highest To Lowest Price </option>
                                <option value="discountl" name="discountl">Low To High Discount </option>
                                <option value="discount" name="discount">Highest To Lowest Discount</option>
                            </select>
                       </form>
                  </div>
              </div>
        </div>';

        /**
         * Product Rendering Engine
         * Iterates through the sanitized result set to generate grid-based product cards.
         */
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $path = "img/books/" . $row['Image'];
                $description = "description.php?ID=" . $row["PID"];
                if ($i % 4 == 0)
                    echo '<div class="row">';
                echo '
               <a href="' . $description . '">
                <div class="col-sm-6 col-md-3 col-lg-3 text-center">
                    <div class="book-block" style="border :3px solid #DEEAEE;">
                        <img class="book block-center img-responsive" src="' . $path . '">
                        <hr>
                         ' . $row["Title"] . '<br>
                        ' . $row["Price"] . '  &nbsp
                        <span style="text-decoration:line-through;color:#828282;"> ' . $row["MRP"] . ' </span>
                        <span class="label label-warning">' . $row["Discount"] . '%</span>
                    </div>
                </div>

               </a> ';
                $i++;
                if ($i % 4 == 0)
                    echo '</div>';
            }
        }
        echo '</div>';
?>

<div class="container text-center" style="margin-top:30px; margin-bottom:20px;">
    <a href="javascript:history.back()"
       class="btn btn-lg"
       style="background:#D67B22; color:white; font-weight:bold; border:none;">
       ← Back
    </a>
</div>

<footer style="margin-left:-6%;margin-right:-6%; background:#000000; margin-top:30px;">
    <div class="container-fluid" style="background:#000000;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 text-center">

                <div class="row text-center">
                    <h2 style="color:#D67B22;">Communication Portal</h2>
                    <hr class="primary">
                    <p style="color:#D67B22;">
                        Facilitating seamless discourse and library support services.
                    </p>
                </div>

                <div class="row">
                    <div class="col-md-6 text-center">
                        <span class="glyphicon glyphicon-earphone"
                              style="color:#D67B22;"></span>
                        <p style="color:#D67B22;">+91 9739378522</p>
                    </div>

                    <div class="col-md-6 text-center">
                        <span class="glyphicon glyphicon-envelope"
                              style="color:#D67B22;"></span>
                        <p style="color:#D67B22;">bybhavith@gmail.com</p>
                    </div>
                </div>

                <hr>

                <p style="color:#D67B22;">
                    © 2026 BOOKVERSE | Developed by Bhavith B Y
                </p>

            </div>
        </div>
    </div>
</footer>
        <!-- Script Dependencies -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
</body>

</html>