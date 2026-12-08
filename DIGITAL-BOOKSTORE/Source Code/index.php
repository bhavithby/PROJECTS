<?php


session_start();
require_once('dbconnect.php');


/**
 * Message Dispatcher
 * Renders modal-style alerts for transactional feedback (Success/Failure).
 */
if (isset($_GET['Message'])) {
    print '<script type="text/javascript">
               alert("' . mysqli_real_escape_string($con, $_GET['Message']) . '");
           </script>';
}

if (isset($_GET['response'])) {
    print '<script type="text/javascript">
               alert("' . mysqli_real_escape_string($con, $_GET['response']) . '");
           </script>';
}

/**

 */
if (isset($_POST['submit'])) {
    if ($_POST['submit'] == "login") {
        /**
    
         */
        $username = mysqli_real_escape_string($con, $_POST['login_username']);
        $password = mysqli_real_escape_string($con, $_POST['login_password']);
        $query = "SELECT * FROM users WHERE UserName ='$username' AND Password='$password'";
        $result = mysqli_query($con, $query) or die(mysqli_error($con));

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['user'] = $row['UserName'];
            print '<script type="text/javascript">alert("Authentication Successful. Welcome back!");</script>';
        } else {
            print '<script type="text/javascript">alert("Invalid Credentials. Please verify your identity.");</script>';
        }
    } else if ($_POST['submit'] == "register") {
        /**
         * Identity Provisioning Layer
         * Facilitates unique identifier allocation and credential persistence.
         */
        $username = mysqli_real_escape_string($con, $_POST['register_username']);
        $password = mysqli_real_escape_string($con, $_POST['register_password']);
        $check_query = "SELECT * FROM users WHERE UserName = '$username'";
        $check_result = mysqli_query($con, $check_query) or die(mysqli_error($con));

        if (mysqli_num_rows($check_result) > 0) {
            print '<script type="text/javascript">alert("Identification Conflict: Username already exists in the repository.");</script>';
        } else {
            $insert_query = "INSERT INTO users (UserName, Password) VALUES ('$username', '$password')";
            mysqli_query($con, $insert_query) or die(mysqli_error($con));
            print '<script type="text/javascript">alert("Registration successful. You may now initiate terminal access.");</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BOOKVERSE">
    <meta name="author" content="BHAVITH B Y">
    <title>BOOKVERSE | Home</title>

    <!-- UI Framework Dependencies -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/my.css" rel="stylesheet">

    <style>
        .modal-header {
            background: #D67B22;
            color: #fff;
            font-weight: 800;
        }

        .modal-body {
            font-weight: 800;
        }

        .modal-body ul {
            list-style: none;
        }

        .modal .btn {
            background: #D67B22;
            color: #fff;
        }

        .modal a {
            color: #D67B22;
        }

        .modal-backdrop {
            position: inherit !important;
        }

        #login_button,
        #register_button {
            background: none;
            color: #D67B22 !important;
        }

        #query_button {
            position: fixed;
            right: 0px;
            bottom: 0px;
            padding: 10px 80px;
            background-color: #D67B22;
            color: #fff;
            border-color: #f05f40;
            border-radius: 2px;
            z-index: 1000;
        }

        @media(max-width:767px) {
            #query_button {
                padding: 5px 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-default navbar-fixed-top navbar-inverse"
     style="background:#000000 !important; border:none !important; height:85px;">

    <div style="position:absolute; left:15px; top:8px; z-index:1001;">
        <img src="img/logo1.png" alt="BOOKVERSE" style="height:70px;">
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
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                    data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                
            </div>

            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
<ul class="nav navbar-nav navbar-right"
    style="position:absolute; right:20px; top:10px;">
                        <?php
                    /**
                     * UI Orchestration
                     * Conditional rendering based on authentication state.
                     */
                    if (!isset($_SESSION['user'])) {
                        echo '
            <li>
                <button type="button" id="login_button" class="btn btn-lg" data-toggle="modal" data-target="#login">Login</button>
                <div id="login" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title text-center">Identity Verification</h4>
                            </div>
                            <div class="modal-body">
                                <form class="form" role="form" method="post" action="index.php" accept-charset="UTF-8">
                                    <div class="form-group">
                                        <label class="sr-only" for="username">Username</label>
                                        <input type="text" name="login_username" class="form-control" placeholder="Username" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only" for="password">Password</label>
                                        <input type="password" name="login_password" class="form-control" placeholder="Password" required>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" name="submit" value="login" class="btn btn-block">Sign in</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <button type="button" id="register_button" class="btn btn-lg" data-toggle="modal" data-target="#register">Sign Up</button>
                <div id="register" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title text-center">New Member Enrollment</h4>
                            </div>
                            <div class="modal-body">
                                <form class="form" role="form" method="post" action="index.php" accept-charset="UTF-8">
                                    <div class="form-group">
                                        <label class="sr-only" for="username">Username</label>
                                        <input type="text" name="register_username" class="form-control" placeholder="Username" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="sr-only" for="password">Password</label>
                                        <input type="password" name="register_password" class="form-control" placeholder="Password" required>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" name="submit" value="register" class="btn btn-block">Sign Up</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </li>';
                    } else {
                        echo ' <li> <a href="#" class="btn btn-lg"> <span class="glyphicon glyphicon-user"></span> Hello, ' . htmlspecialchars($_SESSION['user']) . ' </a></li>
                    <li> <a href="cart.php" class="btn btn-lg"> <span class="glyphicon glyphicon-shopping-cart"></span> Cart </a> </li>
                    <li> <a href="destroy.php" class="btn btn-lg"> <span class="glyphicon glyphicon-log-out"></span> Logout </a> </li>';
                    }
                    ?>
                </ul>
            </div><!-- /.navbar-collapse -->
        </div><!-- /.container-fluid -->
    </nav>

    <!-- Search Box Layer -->
    <div id="top">
<div id="searchbox" class="container-fluid"
     style="
     width:112%;
     margin-left:-6%;
     margin-right:-6%;
     margin-top:30px;
     background:linear-gradient(to bottom, #000000, #D67B22);
     ">            <div>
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
       font-size:18px;
       box-shadow:0 3px 10px rgba(0,0,0,0.15);"
       placeholder="🔍 Search for a Book, Author, or Category">
                </form>
            </div>
        </div>

        <div class="container-fluid" id="header">
            <div class="row">
                <!-- Taxonomy Navigation -->
                <div class="col-md-3 col-lg-3" id="category">
<div style="background:#D67B22;color:#fff;font-weight:800;border:none;padding:15px;font-family:Palatino Linotype,serif;font-size:28px;">
    Book Categories
</div>                    <ul>
                        <li><a href="Product.php?value=entrance%20exam" style="color:#D67B22; font-weight:bold;">Entrance Exam</a></li>

                       
<li><a href="Product.php?value=Literature%20and%20Fiction" style="color:#D67B22; font-weight:bold;">Literature & Fiction</a></li>

<li><a href="Product.php?value=Academic%20and%20Professional" style="color:#D67B22; font-weight:bold;">Academic & Professional</a></li>

<li><a href="Product.php?value=Biographies" style="color:#D67B22; font-weight:bold;">Biographies</a></li>
<li><a href="Product.php?value=Children%20and%20Teens" style="color:#D67B22; font-weight:bold;">Children & Teens</a></li>

<li><a href="Product.php?value=Regional%20Books" style="color:#D67B22; font-weight:bold;">Regional Books</a></li>

<li><a href="Product.php?value=Business%20and%20Management" style="color:#D67B22; font-weight:bold;">Business & Management</a></li>

<li><a href="Product.php?value=Health%20and%20Cooking" style="color:#D67B22; font-weight:bold;">Health and Cooking</a></li>
                    </ul>
                </div>

                <!-- Featured Slider -->
                <div class="col-md-6 col-lg-6">
                    <div id="myCarousel" class="carousel slide carousel-fade" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#myCarousel" data-slide-to="1"></li>
                            <li data-target="#myCarousel" data-slide-to="2"></li>
                            <li data-target="#myCarousel" data-slide-to="3"></li>
                            <li data-target="#myCarousel" data-slide-to="4"></li>
                            <li data-target="#myCarousel" data-slide-to="5"></li>
                        </ol>

                        <div class="carousel-inner" role="listbox">
                            <div class="item active"><img class="img-responsive" src="img/carousel/1.jpg"></div>
                            <div class="item"><img class="img-responsive" src="img/carousel/2.jpg"></div>
                            <div class="item"><img class="img-responsive" src="img/carousel/3.jpg"></div>
                            <div class="item"><img class="img-responsive" src="img/carousel/4.jpg"></div>
                            <div class="item"><img class="img-responsive" src="img/carousel/5.jpg"></div>
                            <div class="item"><img class="img-responsive" src="img/carousel/6.jpg"></div>
                        </div>
                    </div>
                </div>

                <!-- Asset Promotionals -->
                <div class="col-md-3 col-lg-3" id="offer">
                    <a href="Product.php?value=Regional%20Books"> <img class="img-responsive center-block"
                            src="img/offers/1.png"></a>
                    <a href="Product.php?value=Health%20and%20Cooking"> <img class="img-responsive center-block"
                            src="img/offers/2.png"></a>
                    <a href="Product.php?value=Academic%20and%20Professional"> <img class="img-responsive center-block"
                            src="img/offers/3.png"></a>
                </div>
            </div>
        </div>
    </div>
    <?php
$query = "SELECT * FROM products ORDER BY PID DESC LIMIT 8";
$result = mysqli_query($con, $query);
?>

<div class="container-fluid text-center" id="new">
    <h3 style="color:#D67B22; margin-bottom:20px;"> NEW ARRIVALS </h3>
    <div class="row">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-sm-6 col-md-3 col-lg-3">
            <a href="description.php?ID=<?php echo $row['PID']; ?>">
                <div class="book-block">
                    <div class="tag">New</div>
                    <div class="tag-side"><img src="img/tag.png"></div>

                    <img class="book block-center img-responsive"
     src="img/books/<?php echo $row['Image']; ?>"
     alt="<?php echo $row['Title']; ?>">
<hr>

                    <?php echo $row['Title']; ?><br>

                    INR <?php echo $row['Price']; ?>

                    <span class="label label-warning">
                        <?php echo $row['Discount']; ?>% OFF
                    </span>
                </div>
            </a>
        </div>
    <?php } ?>

    </div>
</div>

    <!-- New Acquisitions Layer -->
    <!-- <div class="container-fluid text-center" id="new">
        <h3 style="color:#D67B22; margin-bottom:20px;"> NEW ARRIVALS </h3>
        <div class="row">
            <div class="col-sm-6 col-md-3 col-lg-3">
                <a href="description.php?ID=NEW-1&category=new">
                    <div class="book-block">
                        <div class="tag">New</div>
                        <div class="tag-side"><img src="img/tag.png"></div>
                        <img class="book block-center img-responsive" src="img/new/1.jpg">
                        <hr>
                        Like A Love Song <br>
                        INR 113 <span class="label label-warning">35% OFF</span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-3">
                <a href="description.php?ID=NEW-2&category=new">
                    <div class="book-block">
                        <div class="tag">New</div>
                        <div class="tag-side"><img src="img/tag.png"></div>
                        <img class="block-center img-responsive" src="img/new/2.jpg">
                        <hr>
                        General Knowledge 2017 <br>
                        INR 68 <span class="label label-warning">43% OFF</span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-3">
                <a href="description.php?ID=NEW-3&category=new">
                    <div class="book-block">
                        <div class="tag">New</div>
                        <div class="tag-side"><img src="img/tag.png"></div>
                        <img class="block-center img-responsive" src="img/new/3.png">
                        <hr>
                        Indian Family Business Mantras <br>
                        INR 400 <span class="label label-warning">33% OFF</span>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-md-3 col-lg-3">
                <a href="description.php?ID=NEW-4&category=new">
                    <div class="book-block">
                        <div class="tag">New</div>
                        <div class="tag-side"><img src="img/tag.png"></div>
                        <img class="block-center img-responsive" src="img/new/4.jpg">
                        <hr>
                        SSC Mathematics 2021 <br>
                        INR 289 <span class="label label-warning">33% OFF</span>
                    </div>
                </a>
            </div>
        </div>
    </div> -->

    <!-- Academic Contributor Showcase -->
   <div class="container" style="margin-top:40px; margin-bottom:40px;">
    <div class="panel panel-default" style="border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.15);">

        <div class="panel-heading text-center"
     style="background:linear-gradient(to bottom, #000000, #D67B22); color:white; padding:20px;">
                 <h2 style="margin:0;">ABOUT US</h2>
        </div>

        <div class="panel-body" style="padding:30px;">

   <p style="font-size:17px; text-align:justify; line-height:1.9;">
                BOOKVERSE is a modern digital bookstore platform designed to provide
                readers with a convenient and engaging online book discovery experience.
                The platform brings together a diverse collection of books from multiple
                genres, allowing users to explore, search, and access their favorite
                titles through a simple and intuitive interface.The system is built to streamline the process of finding books by
                offering category-based browsing, advanced search capabilities, and
                detailed book information. Whether users are looking for academic
                resources, literature, biographies, business books, children's books,
                or regional publications, It provides an organized environment
                that makes book discovery effortless and enjoyable.
            </p>

            <p style="font-size:17px; text-align:justify; line-height:1.9;">
                BOOKVERSE emphasizes accessibility, usability, and efficiency.
                Its responsive design ensures a seamless experience across desktops,
                laptops, tablets, and mobile devices. The platform is developed with
                the goal of creating a digital ecosystem where readers can easily
                connect with knowledge, learning resources, and literary content.
                By combining modern web technologies with a structured database system,
                It delivers a reliable and scalable solution for online book
                management. The platform continues to evolve with the vision of becoming
                a comprehensive destination for readers seeking quality content,
                personalized browsing, and an enhanced digital bookstore experience.
            </p>
    
</div>
</div>
</div>

    <!-- Informational Footer -->
<footer style="margin-left:-6%;margin-right:-6%; background:#000000;">
<div class="container-fluid" style="background:#000000;">            <div class="row">
                <div class="col-md-8 col-md-offset-2 text-center">
                    <div class="row text-center">
                        <h2>Communication Portal</h2>
                        <hr class="primary">
                        <p>Facilitating seamless discourse and library support services.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <span class="glyphicon glyphicon-earphone"></span>
                            <p>+91 9739378522</p>
                        </div>
                        <div class="col-md-6 text-center">
                            <span class="glyphicon glyphicon-envelope"></span>
                            <p>bybhavith@gmail.com</p>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </footer>

    <div class="container">
        <!-- Persistent Query Trigger -->
        <!-- <button type="button" id="query_button" class="btn btn-lg" data-toggle="modal" data-target="#query"> Inquiry
            Terminal </button>
        <div class="modal fade" id="query" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Scholarly Inquiry Form</h4>
                    </div>
                    <div class="modal-body">
                        <form method="post" action="query.php" class="form" role="form">
                            <div class="form-group">
                                <label class="sr-only" for="name">Name</label>
                                <input type="text" class="form-control" placeholder="Full Name" name="sender" required>
                            </div>
                            <div class="form-group">
                                <label class="sr-only" for="email">Email</label>
                                <input type="email" class="form-control" placeholder="Institutional Email"
                                    name="senderEmail" required>
                            </div>
                            <div class="form-group">
                                <label class="sr-only" for="query">Message</label>
                                <textarea class="form-control" rows="5" cols="30" name="message"
                                    placeholder="Technical Inquiry / Metadata Correction" required></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="submit" value="query" class="btn btn-block">Dispatch
                                    Query</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Script Runtime -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>