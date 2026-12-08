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
    <title>Search Results | Digital Bookstore</title>

    <!-- UI Framework Dependencies -->
    <link rel="stylesheet" href="css/w3.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/my.css" type="text/css">

    <style>
        #books .row {
            margin-top: 30px;
            font-weight: 800;
        }

        @media only screen and (max-width: 760px) {
            #books .row {
                margin-top: 10px;
            }
        }

        .book-block {
            margin-top: 20px;
            margin-bottom: 10px;
            padding: 10px 10px 10px 10px;
            border: 1px solid #DEEAEE;
            border-radius: 10px;
            height: 100%;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>
    
    

        <?php
       
        include "dbconnect.php";
        if (isset($_POST['keyword'])) {
            $keyword = mysqli_real_escape_string($con, $_POST['keyword']);

            $query = "SELECT * FROM products WHERE PID LIKE '%{$keyword}%' 
                      OR Title LIKE '%{$keyword}%' 
                      OR Author LIKE '%{$keyword}%' 
                      OR Publisher LIKE '%{$keyword}%' 
                      OR Category LIKE '%{$keyword}%'";

            $result = mysqli_query($con, $query) or die(mysqli_error($con));

            $i = 0;
            echo '<div class="container-fluid" id="books">
                    <div class="row">
                        <div class="col-xs-12 text-center" id="heading">
                            <h4 style="color:#00B9F5;text-transform:uppercase;"> Found ' . mysqli_num_rows($result) . ' Record(s) </h4>
                        </div>
                    </div>';

            /**
             * Result Presentation Engine
             * Iteratively renders search hits using a grid-based responsive layout.
             * Implements an offset-based alignment for precise visual balancing.
             */
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
$path = "img/books/" . $row['Image'];
                    $description = "description.php?ID=" . $row["PID"];

                    if ($i % 3 == 0) {
                        $offset = 0;
                    } else {
                        $offset = 1;
                    }

                    if ($i % 3 == 0) {
                        echo '<div class="row">';
                    }

                    echo '
                    <a href="' . $description . '">
                        <div class="col-sm-5 col-sm-offset-1 col-md-3 col-md-offset-' . $offset . ' col-lg-3 text-center w3-card-4 w3-dark-grey" style="margin-bottom:20px; border-radius:10px;">
                            <div class="book-block">
                                <img class="book block-center img-responsive" src="' . $path . '" style="border-radius:5px;">
                                <hr>
                                <strong>' . $row["Title"] . '</strong><br>
                                INR ' . $row["Price"] . '  &nbsp;
                                <span style="text-decoration:line-through;color:#aaa;"> ' . $row["MRP"] . ' </span>
                                <span class="label label-warning">' . $row["Discount"] . '% OFF</span>
                            </div>
                        </div>
                    </a> ';

                    $i++;
                    if ($i % 3 == 0) {
                        echo '</div>';
                    }
                }
                // Close the last row if it's not complete
                if ($i % 3 != 0) {
                    echo '</div>';
                }
            } else {
                echo '<div class="row"><div class="col-md-12 text-center"><h4>No artifacts matched your search criteria.</h4></div></div>';
            }
            echo '</div>';
        }
        ?>
        
<div class="text-center" style="margin:30px 0;">
    <a href="index.php" class="btn btn-warning btn-lg">
        ← Back to Home
    </a>
</div>';
        <?php include 'footer.php'; ?>

        <!-- Script Dependencies -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
</body>

</html>