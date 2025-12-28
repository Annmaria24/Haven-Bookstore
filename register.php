<?php
session_start();


  $title = "Contact";
  require_once "./template/header.php";
  require_once "./functions/database_functions.php";
  $conn = db_connect();
  

 

if (isset($_POST['register'])) { //user registering
  $first_name = $_POST['firstname'];
  $last_name = $_POST['lastname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
  $password = $_POST['password'];
  $cpass = $_POST['cpass'];
  


  
// Check if user with that email already exists
$result = $conn->query("SELECT * FROM customers WHERE email='$email'") or die($mysqli->error);

// We know user email exists if the rows returned are more than 0
if ( $result->num_rows > 0 ) {

    $_SESSION['message'] = 'User with this email already exists!';
    header("location: error.php");
   
}
else { // Email doesn't already exist in a database, proceed...

    // active is 0 by DEFAULT (no need to include it here)
   $sql = "INSERT INTO login(username,password) values('$email','$password')";
   $conn->query($sql);
    $sql = "INSERT INTO customers (first_name, last_name, email, contact, city) "
            . "VALUES ('$first_name','$last_name','$email','$phone','$address')";
            $_SESSION['email'] = $_POST['email'];
            $_SESSION['first_name'] = $_POST['firstname'];
            $_SESSION['last_name'] = $_POST['lastname'];
            $_SESSION['address'] = $_POST['address'];
            $_SESSION['phone'] = $_POST['phone'];

    // Add user to the database
    if ( $conn->query($sql) === TRUE){
       
      
        $_SESSION['active'] = 1; //0 until user activates their account with verify.php
        $_SESSION['logged_in'] = true; // So we know the user has logged in
        $q = $conn->query("SELECT * FROM customers WHERE email='$email'");
        $user = $q->fetch_assoc();
        header("location:user.php");

       

    }

    else {
        $_SESSION['message'] = 'Registration failed!';
        header("location: error.php");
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
</head>

<body>
<div class="form">



  <div id="signup">
    <h1>Sign Up for Free</h1>

    <form  method="post" autocomplete="off" id="registration">

    <div class="top-row">
      <div class="field-wrap">
        <label>
          First Name<span class="req">*</span>
        </label>
        <input type="text" required autocomplete="off" name='firstname' id='firstname'/>
      </div>

      <div class="field-wrap">
        <label>
          Last Name<span class="req">*</span>
        </label>
        <input type="text"required autocomplete="off" name='lastname' id='lastname' />
      </div>
    </div>

    <div class="field-wrap">
      <label>
        Email Address<span class="req">*</span>
      </label>
      <input type="email"required autocomplete="off" name='email' id='email'/>
    </div>

    <div class="field-wrap">
      <label>
        City<span class="req">*</span>
      </label>
      <input type="text"required autocomplete="off" name='address' id='city'/>
    </div>

    <div class="field-wrap">
      <label>
        Phone Number<span class="req">*</span>
      </label>
      <input type="tel"required autocomplete="off" name='phone' id='phone' />
    </div>

    <div class="field-wrap">
      <label>
        Set A Password<span class="req">*</span>
      </label>
      <input type="password"required autocomplete="off" name='password' id='password'/>
    </div>
     
    <div class="field-wrap">
      <label>
        Confirm Password<span class="req">*</span>
      </label>
      <input type="password"required autocomplete="off" name='cpass' id='cpass'/>
    </div>
    <span id='sp'></span>
    <button type="submit" class="button button-block" name="register" id="register" >Register</button>

    </form>

  </div>

</div><!-- tab-content -->

</div> <!-- /form -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="js/index.js">
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("registration");

        // Select all input fields
        var usernameInput = document.getElementById("firstname");
        var emailInput = document.getElementById("email");
        var passwordInput = document.getElementById("password");
        var confirmPasswordInput = document.getElementById("cpass");
        var lastnameInput = document.getElementById("lastname");
        var cityname = document.getElementById("city");
        var phoneInput = document.getElementById("phone");

        passwordInput.addEventListener("blur", validatePassword);
        confirmPasswordInput.addEventListener("blur", validateConfirmPassword);

        // Add event listeners to input fields
        emailInput.addEventListener("input", function(event) {
          var email = emailInput.value.trim();
            // Regular expression to validate email format
          var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

          // Regular expression to validate proper email extensions
         // Regular expression to validate proper email extensions including country extensions
         var extensionRegex = /\.(com|net|org|edu|gov|in|uk|au|ca|us|de|fr|jp)$/i;
          // Check if the first character is a space, number, or special character
          var firstChar = email.charAt(0);
          if (firstChar.match(/[0-9\s@#$%^&*()_+|~=`{}\[\]:";'<>?,\/\\]/)) {
            emailInput.value = email.slice(1); // Remove the first character if it's invalid
          }

          // Check if the email extension is valid
          if (email.indexOf('@') !== -1) {
            var lastIndexOfDot = email.lastIndexOf('.');
            if (lastIndexOfDot === -1 || !extensionRegex.test(email.substring(lastIndexOfDot))) {
                  // If there is no dot after @ or if the extension is not valid, display error
                  displayErrorMessage("*Please enter a valid email address.", emailInput);
                  return;
                }
              }
          // Validate the overall email format
          if (!emailRegex.test(emailInput.value)) {
            displayErrorMessage("*Please enter a valid email address.", emailInput);
          } else {
            clearErrorMessage(emailInput);
          }
        });

usernameInput.addEventListener("input", function(event) {
          var currentValue = usernameInput.value;
          var sanitizedValue = currentValue.replace(/[^a-zA-Z\s]/g, '');
          if (sanitizedValue.length > 0 && sanitizedValue[0] === ' ') {
            sanitizedValue = sanitizedValue.trim(); 
          }
          usernameInput.value = sanitizedValue;
          validateusername();
           });
  

		    lastnameInput.addEventListener("input", function(event) {
          var currentValue = lastnameInput.value;
          var sanitizedValue = currentValue.replace(/[^a-zA-Z\s]/g, '');
          if (sanitizedValue.length > 0 && sanitizedValue[0] === ' ') {
            sanitizedValue = sanitizedValue.trim(); 
          }
          lastnameInput.value = sanitizedValue;
          validatelastname();
           });
        
        
		    cityname.addEventListener("input", function(event) {
          var currentValue = cityname.value;
          var sanitizedValue = currentValue.replace(/[^a-zA-Z\s]/g, '');
          if (sanitizedValue.length > 0 && sanitizedValue[0] === ' ') {
            sanitizedValue = sanitizedValue.trim(); 
          }
          cityname.value = sanitizedValue;
          validatecityname();
           });

          phoneInput.addEventListener("input", function(event) {
            var currentValue = phoneInput.value;
            var sanitizedValue = currentValue.replace(/\D/g, ''); // Replace non-numeric characters
            sanitizedValue = sanitizedValue.substring(0, 10); // Ensure only 10 digits are kept
            if (sanitizedValue.length > 0 && sanitizedValue.charAt(0) < '6') {
              // If the first digit is less than 6, remove it
              sanitizedValue = sanitizedValue.substring(1);
            }
            phoneInput.value = sanitizedValue;
          validatePhoneNumber();
        });

        function validateUsername() {
            var username = usernameInput.value.trim();
            if (!validateUsernameFormat(username)) {
                displayErrorMessage("*Invalid username format.", usernameInput);
            } else {
                clearErrorMessage(usernameInput);
            }
        }

        function validatelastname() {
            var lastname = lastnameInput.value.trim();
            if (!validateUsernameFormat(lastname)) {
                displayErrorMessage("*Invalid username format.", lastnameInput);
            } else {
                clearErrorMessage(lastnameInput);
            }
        }

        function validatecityname() {
            var city = cityname.value.trim();
            if (!validateUsernameFormat(city)) {
                displayErrorMessage("*Invalid username format.", cityname);
            } else {
                clearErrorMessage(cityname);
            }
        }
        function validatePhoneNumber() {
    var phoneNumberValue = phoneInput.value.trim(); 
    var phoneRegex = /^[6-9]\d{9}$/; // First digit greater than 5, total of 10 digits
    if (!phoneRegex.test(phoneNumberValue)) {
        displayErrorMessage("*Invalid phone number format. Make sure to enter 10 digits with the first digit greater than 5.", phoneInput);
    } else {
        clearErrorMessage(phoneInput);
    }
}


      /* function validateEmail() {
      //       var email = emailInput.value.trim();
      //       if (!validateEmailFormat(email)) {
      //           displayErrorMessage("*Please enter a valid email address.", emailInput);
      //       } else {
      //           clearErrorMessage(emailInput);
      //       }
        }*/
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

        function validateUsernameFormat(username) {
            return /^[a-zA-Z\s]*$/.test(username);
        }

        function validateEmailFormat(email) {
    // Regular expression pattern to validate email format
    return /^[a-zA-Z][^\s@]*@[^\s@]+\.[^\s@]+$/.test(email);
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
            errorMessageElement.style.fontSize = '12px'; // Set font size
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
</body>
</html>
