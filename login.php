<?php
  $title = "Contact";
  require_once "./template/header.php";
  require_once "./functions/database_functions.php";
  $conn = db_connect();
  session_start();

 

if (isset($_POST['login'])) { //user registering
  
  $email = $_POST['email'];
  
  if($_POST['email'] == "admin@gmail.com" && $_POST['password'] == 'admin')
  {
    $_SESSION['first_name'] = "Admin";
    header("location: dashboard.php");
  }
  else{
// Check if user with that email already exists
$result = $conn->query("SELECT * FROM customers WHERE email='$email'") or die($mysqli->error);

// We know user email exists if the rows returned are more than 0
if ( $result->num_rows == 0 ) {

    $_SESSION['message'] = "User with that email doesn't exist!";
    header("location: error.php");
}
else { // User exists
  $user = $result->fetch_assoc();
  $pw = $conn->query("select password from login where username='$email'");
  $psw = $pw->fetch_assoc();
  
  if ( $_POST['password'] == $psw['password']) {

    $_SESSION['email'] = $user['email'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['address'] = $user['city'];
    $_SESSION['phone'] = $user['contact'];
    
    // This is how we'll know the user is logged in
    $_SESSION['logged_in'] = true;
    if ($_SESSION['email']==="admin@eshop.com") {
      header("location: dashboard.php");
    }
    else{
      header("location: user.php");
    }
     
}
else {
  $_SESSION['message'] = "You have entered wrong password, try again!";
  header("location: error.php");
}

}
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include 'css/css.html'; ?>
    <style>
      .cet{
        align : center;
      }
      </style>
</head>

<body>
<div class="form">



  <div id="login">
    <h1>Welcome Back!</h1>

    <form  method="post" autocomplete="off">

    
      <div class="field-wrap">
        <label>
          Email Address<span class="req">*</span>
        </label>
        <input type="email" required autocomplete="off" name='email' />
      </div>


    <div class="field-wrap">
      <label>
       Password<span class="req">*</span>
      </label>
      <input type="password"required autocomplete="off" name='password'/>
    </div>
     
    <button type="submit" class="button button-block" name="login" >Login</button>
    <span class="cet"><a href="forgot_password.php">Forgot Password?</span>
    </form>

  </div>

</div>

 <!-- /form -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="js/index.js"></script>
</body>
</html>
