<?php
// Start or resume the session
session_start();

// Reset session variables as needed
$_SESSION = array(); // Reset all session variables
$title = "Forgot Password";
// Destroy the session
session_destroy();

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require './template/header.php';
require_once "./functions/database_functions.php";
$conn = db_connect();

$bame = "";

if (isset($_POST['sendemail'])) {
    if (isset($_POST['email'])) {

        $email = $_POST['email'];
        $randomOTP = mt_rand(100000, 999999);
        $sql="SELECT username from login where username='$email'; ";
        $result=$conn->query($sql);
        if($result->num_rows>0){
            $updateSql = "UPDATE login SET Gcode = $randomOTP WHERE username = '$email'";
            $sql2 = "SELECT first_name from customers where email = '$email'";
            $result2=$conn->query($sql2);
            if($result2->num_rows>0){
                $row = $result->fetch_assoc();
                $name = $row['first_name'];
            }

            if ($conn->query($updateSql)) {

                $_SESSION['forgot_password_email'] = $email;
                // Create an instance; passing `true` enables exceptions
                $mail = new PHPMailer(true);
    
                try {

                    // Server settings
                    
                    $mail->SMTPDebug = 0;  // Enable verbose debug output
                    $mail->isSMTP();       // Send using SMTP
                    $mail->Host = 'smtp.gmail.com';  // Set the SMTP server to send through
                    $mail->SMTPAuth = true;  // Enable SMTP authentication
                    $mail->Username = 'annmariak24@gmail.com';  // SMTP username
                    $mail->Password = 'jodo holk fpec zxep';  // SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;  // Enable explicit TLS encryption
                    $mail->Port = 587;  // Use 587 for STARTTLS, or 465 for implicit TLS (SMTPS)
                    $mail->isHTML(true);
    
                    // Recipients
                    $mail->setFrom('annmariak24@gmail.com', 'Haven Books');
                    $mail->addAddress($email, 'Haven Books');  // Add a recipient
                    // Set email format to HTML
                    $mail->Subject = 'Password Reset OTP for Your Account';
                    $mail->Body = '
                    <html>
                    <body>
                        <h1>Password Reset OTP</h1>
                
                        <p>Dear <?php echo $name;?>,</p>
                
                        <p>We have received a request to reset the password for your account associated with the email address <strong>[havenbooks@email.com]</strong>. To proceed with the password reset, please use the following One-Time Password (OTP):</p>
                
                        <h2>Your OTP: <span style="color: #007bff;">' . $randomOTP . '</span></h2>
                
                        <p>Please enter this OTP on the password reset page to complete the process. If you did not initiate this request, please ignore this email. Ensure the security of your account by not sharing this OTP with anyone.</p>
                
                        <p>If you have any questions or concerns, please contact our support team.</p>
                
                        <p>Thank you, <br>Haven Books</p>
                    </body>
                    </html>';
    
                    $mail->send();
                    
                } catch (Exception $e) {

                    echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}')</script>";
                }
    
            header("Location: otp.php");
                
            } else {
                echo "Error: " . $updateSql . "<br>" . $conn->error;
            }

        }else{
            ?>
            <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Forgot Password</title>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
      
    </body>
    <script>
      Swal.fire({
  icon: "error",
  title: "Oops...",
  text: "Email is not registered!",
  width : 350,
  height : 60,
});

    </script>
    </html>
<?php
        }

       
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ace Car Rentals - Forgot Password</title>
    <!-- External Stylesheets -->
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        
        
    
    </style>
</head>

<body>
<div class="form">



  <div id="login">
    <h1>Forgot Password!</h1>

    <form  method="post" autocomplete="off" class="formsub">

    
      <div class="field-wrap">
        <label>
          Enter registered Email Address<span class="req">*</span>
        </label>
        <input type="email" required autocomplete="off" name='email' id='email'/>
      </div>
    
      <div id="errorMessage"></div>


    <button type="submit" class="button button-block" name="sendemail" >Send Email</button>
    <span class="cet"><a href="login.php">Go back to login</span>
    </form>

  </div>

</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('.formsub');

            function showError(input, message, errorId) {
                document.getElementById(errorId).textContent = message;
            }

            function showSuccess(errorId) {
                document.getElementById(errorId).textContent = '';
            }

            function validateField(input, regex, message, errorId) {
                const value = input.value.trim();
                const isValid = regex.test(value);
                isValid ? showSuccess(errorId) : showError(input, message, errorId);
                return isValid;
            }

            function validateForm() {
                const emailValid = validateField(document.getElementById('email'), /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/, 'Please enter a valid email address.', 'email-error');

                return emailValid;
            }

            form.addEventListener('submit', function (event) {
                if (!validateForm()) {
                    event.preventDefault(); // Prevent form submission if validation fails
                } else {
                    // Validation passed, submit the form
                    // Optional: You can add any additional logic here before submitting the form
                }
            });

            form.addEventListener('input', function (event) {
                const inputElement = event.target;
                switch (inputElement.name) {
                    case 'email':
                        validateField(inputElement, /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/, 'Invalid email address.', 'email-error');
                        break;
                    default:
                        break;
                }
            });
        });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="js/index.js"></script>
</body>
</html>