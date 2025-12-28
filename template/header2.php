<?php

if(isset($_SESSION['first_name'])){
  $username = $_SESSION['first_name'];
}

 ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $title; ?></title>

    <link href="./bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="./bootstrap/css/bootstrap-theme.min.css" rel="stylesheet">
    <link href="./bootstrap/css/jumbotron.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  </head>

  <body>
  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<!-- Add this script to handle dropdown menu behavior -->
<script>
    $(document).ready(function() {
        $('.dropdown-toggle').dropdown();
    });
</script>
    <nav class="navbar navbar-inverse navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="index.php"><font color="White">Haven Bookstore</font></a>
        </div>

        <!--/.navbar-collapse -->
        <div id="navbar" class="navbar-collapse collapse">
    <ul class="nav navbar-nav navbar-right">
        <!-- link to publiser_list.php -->
        <li><a href="user.php"><span class="glyphicon glyphicon-paperclip"></span>&nbsp; <font color="White">Home</font></a></li>
        <!-- link to books.php -->
        <li><a href="books.php"><span class="glyphicon glyphicon-book"></span>&nbsp; <font color="White">Books</font></a></li>
        <!-- link to contacts.php -->
        <li><a href="contact.php"><span class="glyphicon glyphicon-phone-alt"></span>&nbsp; <font color="White">Contact</font></a></li>
        <!-- Account dropdown --><?php
        if(isset($_SESSION['first_name'])){

        ?>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <span class="fas fa-user-circle"></span>&nbsp; <font color="White"><?php echo $username;?></font>
                <span class="caret"></span>
            </a>
            <ul class="dropdown-menu">
                <li><a href="account.php">My Account</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
        </li>
        <li><a href="cart.php"><span class="glyphicon glyphicon-shopping-cart"></span>&nbsp; <font color="White">My Cart</font></a></li>
        <?php
        }
        ?>
        
    </ul>
</div>

      </div>
    </nav>
    <?php
      if(isset($title) && $title == "Index") {
    ?>
    <!-- Main jumbotron for a primary marketing message or call to action -->
    <div class="jumbotron">
      <div class="container">
        <h1>Welcome to online CSE bookstore</h1>
        <p class="lead">This site has been made using PHP with MYSQL (procedure functions)!</p>
        <p>The layout use Bootstrap to make it more responsive. It's just a simple web!</p>
      </div>
    </div>
    <?php } ?>

    

      </body>
      </html>