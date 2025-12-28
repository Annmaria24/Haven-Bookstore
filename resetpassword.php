<?php
session_start();

if (!isset($_SESSION['forgot_password_email'])) {
    header("Location: forgotpassword.php");
}

$email = $_SESSION['forgot_password_email'];
$title = "OTP Verification";


$email = $_SESSION['forgot_password_email'];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require './template/header.php';
require_once "./functions/database_functions.php";
$conn = db_connect();


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['login'])) {
   
    if (isset($_POST['newpassword']) && isset($_POST['confirmpassword'])) {
        $newpassword = $_POST['newpassword'];
        $confirmpassword = $_POST['confirmpassword'];

        if ($newpassword == $confirmpassword) {
            $sql = "UPDATE login SET password = '$newpassword' WHERE username = '$email'";
            $result = $conn->query($sql);

            if ($result == TRUE) {
                // Password changed successfully
                ?>
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Password Changed</title>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                </head>
                <body>
                    <script>
                        Swal.fire({
                            icon: "success",
                            title: "Password changed successfully",
                            width: 350,
                            height: 60,
                        }).then(function () {
                           window.location.href = 'login.php'; // Redirect after showing the message
                        });
                    </script>
                </body>
                </html>
                <?php
                exit(); // Ensure nothing else is processed after showing the message
            } else {
                $_SESSION['error'] = "Something went wrong";
                header("Location: forgot_password.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Passwords do not match";
            //header("Location: forgot_password.php");
            exit();
        }
    }else {
        $_SESSION['error'] = "Something went wrong";
        header("Location: forgot_password.php");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- sweet alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        .error-message {
            color: red
        }
    </style>
</head>

<body>
<div class="form">



<div id="login">
  <h1>Reset Password</h1>

  <form  method="post" autocomplete="off" name="resetform">

  
  <div class="field-wrap">
      <label>
        Set A new Password<span class="req">*</span>
      </label>
      <input type="password"required autocomplete="off" name='newpassword' id='password'/>
    </div>
     
    <div class="field-wrap">
      <label>
        Confirm Password<span class="req">*</span>
      </label>
      <input type="password"required autocomplete="off" name='confirmpassword' id='cpass'/>
    </div>
    
   <div id="errorId" style="color: red;"><?php if(isset($_SESSION['error'])){ echo $_SESSION['error'];} ?></div>
  <button type="submit" class="button button-block" name="login" >Login</button>
  <span class="cet"><a href="login.php">Go back to login</span>
  </form>

</div>

</div>

</body>

</html>

        <script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector("resetform");

    var passwordInput = document.getElementById("password");
        var confirmPasswordInput = document.getElementById("cpass");

    
        passwordInput.addEventListener("blur", validatePassword);
        confirmPasswordInput.addEventListener("blur", validateConfirmPassword);

    function validatePassword() {
            var password = passwordInput.value.trim();
            if (!validatePasswordFormat(password)) {
                displayErrorMessage("*Password must be at least 8 characters and include one special character and one number", passwordInput);
            } else {
                clearErrorMessage(passwordInput);
            }
        }

        function validatePassword() {
            var password = passwordInput.value.trim();
            if (!validatePasswordFormat(password)) {
                displayErrorMessage("*Password must be at least 8 characters and include one special character and one number", passwordInput);
            } else {
                clearErrorMessage(passwordInput);
            }
        }

        function validateConfirmPassword() {
            var confirmPassword = confirmPasswordInput.value;
            var password = passwordInput.value;
            if (password !== confirmPassword) {
                displayErrorMessage("*Passwords do not match.", confirmPasswordInput);
            } else {
                clearErrorMessage(confirmPasswordInput);
            }
        }

        function validatePasswordFormat(password) {
            return /^(?=.*[!@#$%^&*])(?=.*[0-9]).{8,}$/.test(password);
        }

        function displayErrorMessage(message, inputField) {
            clearErrorMessage(inputField); // Clear existing errors
            var errorMessageElement = document.createElement('div');
            errorMessageElement.classList.add('error-message');
            errorMessageElement.style.color = '#E81518'; // Set color to black
            errorMessageElement.style.fontStyle = 'Sans Serif'; // Set font style to italic
            errorMessageElement.style.fontWeight = 'bold'; // Set font weight to bold
            errorMessageElement.style.fontSize = '11px'; // Set font size
            errorMessageElement.textContent = message;
            inputField.parentNode.appendChild(errorMessageElement);
        }

        function clearErrorMessage(inputField) {
            var errorMessage = inputField.parentNode.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.remove();
            }
        }
    
});
</script>


    <!-- JavaScript code for real-time password validation -->
    <!-- Add this script inside your HTML file, preferably at the end of the body tag -->


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="js/index.js"></script>
</body>

</html>