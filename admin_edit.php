<?php
	session_start();
	$title = "Edit book";
	require_once "./template/header3.php";
	require_once "./functions/database_functions.php";
	$conn = db_connect();
    $msg ="";
    if(isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg']; // Assign the message to $msg
    unset($_SESSION['msg']); // Unset the session variable to clear it
}
	
	if(isset($_GET['bookisbn'])){
		$book_isbn = $_GET['bookisbn'];
	} else {
		echo "Empty query!";
		exit;
	}

	if(!isset($book_isbn)){
		echo "Empty isbn! check again!";
		exit;
	}
	
	// get book data
	$query = "SELECT * FROM books WHERE book_isbn = '$book_isbn'";
	$result = mysqli_query($conn, $query);
	if(!$result){
		echo "Can't retrieve data " . mysqli_error($conn);
		exit;
	}
	$row = mysqli_fetch_assoc($result);
	$x = $row['publisherid'];
	$query2 = "SELECT publisher_name from publisher where publisherid = '$x'";
	$result2 = mysqli_query($conn, $query2);
	if(!$result2){
		echo "Can't retrieve data " . mysqli_error($conn);
		exit;
	}
	$row2 = mysqli_fetch_assoc($result2);

?>
<html>
	<body>
		<head>
			<style>
				.form-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
	margin-top: 50px;
}

.table th {
    width: 120px; /* Adjust width as needed */
    text-align: left;
}

.form-buttons {
    margin-top: 20px;
    text-align: center;
}

.form-buttons input[type="submit"],
.form-buttons input[type="reset"] {
    margin-right: 10px;
}

			</style>
		</head>
	
<div class="form-container">
	
<form method="post" action="edit_book.php" enctype="multipart/form-data" id="edit_book">
		<table class="table">
			<tr>
				<th>ISBN</th>
				<td><input type="text" name="isbn" id="isbn"  value="<?php echo $row['book_isbn'];?>" readOnly="true"></td>
			</tr>
			<tr>
				<th>Title</th>
				<td><input type="text" name="title" id="title" value="<?php echo $row['book_title'];?>" required></td>
			</tr>
			<tr>
				<th>Author</th>
				<td><input type="text" name="author" id="author" value="<?php echo $row['book_author'];?>" required></td>
			</tr>
			<tr>
				<th>Image</th>
				<td><input type="file" name="image" id="image"> <img src="./bootstrap/img/<?php echo $row['book_image']; ?>" alt="Existing Image" style="max-width: 200px; max-height: 200px;"></td>
			</tr>
			<tr>
				<th>Description</th>
				<td><textarea name="descr" id="descr" cols="40" rows="5"><?php echo $row['book_descr'];?></textarea>
			</tr>
			<tr>
				<th>Price</th>
				<td><input type="text" name="price" id="price" value="<?php echo $row['book_price'];?>" required></td>
			</tr>
			<tr>
				<th>Publisher</th>
				<td>
                 <select name="publisher" id="publisher" required>
				 <option value="">Select a publisher</option>
				 <?php
               // Fetch publishers from the database and populate the dropdown
			   $query = "SELECT * FROM publisher";
               $result = mysqli_query($conn, $query);
               while ($row = mysqli_fetch_assoc($result)) {
				echo "<option value='" . $row['publisher_name'] . "'>" . $row['publisher_name'] . "</option>";
			}
			?>
			 <option value="new">Add a new publisher</option> <!-- New option for adding a new publisher -->
        </select>
		<input type="text" name="new_publisher" id="new_publisher" placeholder="Enter new publisher" style="display: none;" required>
		</td>			
	</tr>
			<tr><td><font color="blue"><?php echo $msg; ?></font></td></tr>
		</table>
		<input type="submit" name="save_change" value="Change" class="btn btn-primary">
		<a href="admin_book.php" class="btn btn-default">cancel</a>
	</form>
	<br/>
	<a href="admin_book.php" class="btn btn-success">Confirm</a>
</div>
</body>
</html>
	<script>
	 document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("edit_book");
        
		var titleInput = document.getElementById("title");
		var authorInput = document.getElementById("author");
		var imageInput = document.getElementById("image");
		var descrInput = document.getElementById("descr");
		var priceInput = document.getElementById("price");
		var publisherInput = document.getElementById("publisher");

        imageInput.addEventListener("change", validateimage);
        descrInput.addEventListener("blur", validatedescr);
        publisherInput.addEventListener("blur", validatePublisher);
        

		priceInput.addEventListener("input", function () {
        var inputValue = priceInput.value.trim();
        if (!isValidNumber(inputValue)) {
            // If not a valid number, clear the input field
            priceInput.value = "";
        }
	   });
                	
        
       

		titleInput.addEventListener("input", function(event) {
          var currentValue = titleInput.value;
          var sanitizedValue = currentValue.replace(/\d/g, '');
          titleInput.value = sanitizedValue;
          validatetitle();
           });
		  
		 
	    authorInput.addEventListener("input", function(event) {
          var currentValue = authorInput.value;
          var sanitizedValue = currentValue.replace(/[^a-zA-Z\s]/g, ''); // Allow only alphabetic characters and spaces
          authorInput.value = sanitizedValue;
	      validateAuthor();
         });
       
		 var publisherSelect = document.getElementById("publisher");
        var newPublisherInput = document.getElementById("new_publisher");

        publisherSelect.addEventListener("change", function () {
            if (publisherSelect.value === "new") {
                newPublisherInput.style.display = "block";
                newPublisherInput.required = true;
            } else {
                newPublisherInput.style.display = "none";
                newPublisherInput.required = false;
            }
        });
		
        
		 function isValidNumber(value) {
             return !isNaN(parseFloat(value)) && isFinite(value);
             }

		 function validateAuthor() {
			var authorValue = authorInput.value.trim();
			if (!validateAuthorFormat(authorValue) || authorValue === "") {
				displayErrorMessage("*Invalid author name format.", authorInput);
			} else {
				clearErrorMessage(authorInput);
			}
		 }

		 function validatePublisher() {
			var publisherValue = publisherInput.value.trim();
			if (!validatePublisherFormat(publisherValue) || publisherValue === "") {
				displayErrorMessage("*Invalid publisher name format. Publisher name cannot contain numbers.", publisherInput);
			} else {
				clearErrorMessage(publisherInput);
			}
		}
		
		 function validatedescr() {
            var desc = descrInput.value.trim();
            if (!validatedescrFormat(desc) || desc === "") {
                displayErrorMessage("*Invalid description format. Please provide a proper description.", descrInput);
            } else {
                clearErrorMessage(descrInput);
            }
        }

        function validatetitle() {
			var title = titleInput.value.trim();
			if (!validatetitleFormat(title) || title === "") {
				displayErrorMessage("*Invalid title name format.", titleInput);
			} else {
				clearErrorMessage(titleInput);
			}
		}

        function validateimage() {
             var image = imageInput.value.trim();
            if (!validateimageFormat(image) || image === "") {
              displayErrorMessage("*Invalid image format. Please upload a valid image file.", imageInput);
            } else {
              clearErrorMessage(imageInput);
            }
           }

		 function validatePrice() {
			var price = priceInput.value.trim();
			var priceRegex = /^\d+(\.\d+)?$/;
			if (!priceRegex.test(price)) {
				displayErrorMessage("*Invalid price format. Please enter a valid numeric value.", priceInput);
			} else {
				clearErrorMessage(priceInput);
			}
		}

		function validatePublisherFormat(publisher) {
             // Regular expression to match only alphabetic characters and spaces
			 var regex = /^[a-zA-Z\s]*$/;
			 return regex.test(publisher);
			}
			   
		function validateAuthorFormat(author) {
          // Regular expression to match only alphabetic characters and spaces
		  var regex = /^[a-zA-Z\s]*$/;
		  return regex.test(author);
		}
			  
	    function validatedescrFormat(descr) {
          // Regular expression to match a description with 4-5 sentences
            var descrRegex = /^[\s\S]{20,400}$/;
            return descrRegex.test(descr);
          }
               
		 function validatetitleFormat(title) {
          // Regular expression to match a title with at least one alphabetical character and may include numbers
		  var titleRegex = /^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/;
		  return titleRegex.test(title);
		}
      
		 function validateimageFormat(image) {
            // List of allowed image file extensions
             var allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
             // Extract the file extension from the image path
             var extension = image.split('.').pop().toLowerCase();
            // Check if the file extension is in the list of allowed extensions
             return allowedExtensions.includes(extension);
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

	
<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>
