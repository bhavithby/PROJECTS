 <?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>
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