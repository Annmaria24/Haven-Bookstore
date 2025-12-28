<?php
session_start();
$errmsg = "";
if (!isset($_SESSION['forgot_password_email'])) {
    header("Location: forgotpassword.php");
}

$email = $_SESSION['forgot_password_email'];
$title = "OTP Verification";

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
if (isset($_POST['submit'])) {

    if (isset($_POST['otp'])) {
        $otp = $_POST['otp'];
        $checkSql = "SELECT * FROM login WHERE username = '$email'";
        $result = $conn->query($checkSql);

        // Check if the query was successful
        if ($result) {
            // Fetch the data from the result set
            while ($row = $result->fetch_assoc()) {
                // Output the email to the console
                // Note: The correct syntax is console.log, not console . log
                $otpCheck = $row['Gcode'];

                echo "<script>console.log('" . $row['Gcode'] . "');</script>";
            }
        } else {
            // Handle the case where the query was not successful
            echo "<script>alert('Query failed: " . $conn->error . "');</script>";
        }
        if ($otpCheck == $otp) {

             header("Location: resetpassword.php");
            exit();
        }else{
            $errmsg= "Incorrect OTP";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Ace Car Rentals - Bootstrap 5 Admin Template</title>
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

    <!-- Bootstrap JS and Bootbox -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js"></script>

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<style>
    .back-btn {
        height: 55px;
        width: 60%;
        color: #fff;
        font-size: 30px;
        font-weight: 400;
        border-radius: 25px;
        margin-top: 30px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        background: rgb(130, 106, 251);
            display: block;
            text-align: center;
            margin-top: 20px;
        }

    .back-btn:hover {
        text-decoration: underline;
        background: rgb(88, 56, 250);
    }
</style>

<body>

<div class="form">
    <div id="login">
        <h1>Verify OTP</h1>
        <form method="post" autocomplete="off" class="formsub" id="otpForm" onsubmit="return validateForm();">

            <div class="field-wrap">
                <label>
                    Enter received OTP<span class="req">*</span>
                </label>
                <!-- Use pattern attribute to enforce 6-digit numeric input -->
                <input type="text" pattern="\d{6}" required autocomplete="off" name='otp' id='otp' oninput="clearErrorMessage(); limitAndBlockCharacters(this);">
            </div>

            <div id="errorMessage" style="color: red;"></div>
           <span  style="color: red;" id="erm"><?php echo $errmsg;?></span>
            <button type="submit" class="button button-block" name="submit">Submit OTP</button>
            <span class="cet"><a href="login.php">Go back to login</a></span>

        </form>
    </div>
</div>

</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add event listener for live validation on input
        document.getElementById('otp').addEventListener('input', function() {
            validateOtp();
        });
    });

    function validateOtp() {
        // Get OTP input value and error message element
        var otpInput = document.getElementById('otp').value.trim();
        var errorMessageDiv = document.getElementById('errorMessage');

        // Use a regex to match exactly 6 digits
        var otpRegex = /^\d{6}$/;

        if (!otpRegex.test(otpInput)) {
            // Display error message for invalid OTP
            errorMessageDiv.textContent = 'Enter a valid 6-digit OTP';
        } else {
            // Clear error message for valid OTP
            errorMessageDiv.textContent = '';
        }
    }
  
    // Function to clear the error message when the user starts typing in the OTP input field
    function clearErrorMessage() {
        document.getElementById('errorMessage').textContent = '';
    }

    // Function to limit input to 6 digits and block non-numeric characters
    function limitAndBlockCharacters(inputField) {
    // Remove non-digit characters
    inputField.value = inputField.value.replace(/\D/g, '');

    // Limit to maximum 6 digits
    if (inputField.value.length > 6) {
        inputField.value = inputField.value.slice(0, 6);
    }
}


    // Function to validate form on submission
    function validateForm() {
        // Get OTP input value and error message element
        var otpInput = document.getElementById('otp').value.trim();
        var errorMessageDiv = document.getElementById('errorMessage');

        // Use a regex to match exactly 6 digits
        var otpRegex = /^\d{6}$/;

        if (!otpRegex.test(otpInput)) {
            // Display error message for invalid OTP
            errorMessageDiv.textContent = 'Enter a valid 6-digit OTP';
            errorMessageDiv.style.color = '#E81518'; // Set color to black
            errorMessageDiv.style.fontStyle = 'Sans Serif'; // Set font style to italic
            errorMessageDiv.style.fontWeight = 'bold'; // Set font weight to bold
            errorMessageDiv.style.fontSize = '12px';
            // Prevent form submission
            return false;
        }

        // Form is valid, allow submission
        return true;
    }


</script>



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
    <!--<script src="js/main.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="js/index.js"></script>
</body>

</html>