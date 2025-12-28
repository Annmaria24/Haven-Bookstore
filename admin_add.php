<?php
	session_start();
	$title = "Add new book";
	require "./template/header3.php";
	require "./functions/database_functions.php";
	$conn = db_connect();

	$msg2 = "";

	if(isset($_POST['add'])){
		$isbn = trim($_POST['isbn']);
		$isbn = mysqli_real_escape_string($conn, $isbn);
		

		$sql = "SELECT * FROM books WHERE book_isbn = '$isbn'";
    $result = mysqli_query($conn, $sql);

    // Check if there is any row returned
    if(mysqli_num_rows($result) > 0) {
        $msg2 = "Book ISBN already exists!!!!";
    }else{
        $title = trim($_POST['title']);
		$title = mysqli_real_escape_string($conn, $title);

		$author = trim($_POST['author']);
		$author = mysqli_real_escape_string($conn, $author);
		
		$descr = trim($_POST['descr']);
		$descr = mysqli_real_escape_string($conn, $descr);
		
		$price = floatval(trim($_POST['price']));
		$price = mysqli_real_escape_string($conn, $price);
		
		$publisher = trim($_POST['publisher']);
		$publisher = mysqli_real_escape_string($conn, $publisher);

		$que = "SELECT publisherid from publisher where publisher_name = '$publisher'";
		$r = mysqli_query($conn, $que);
		$ch = mysqli_fetch_assoc($r);
		$publisher_id = $ch['publisherid'];

		
		$check = mysqli_fetch_assoc($result);
		
		if($check['book_title'] == $title){
			$publisher_id = $check['publisherid'];

			// Check if there are any books with the same title and publisher ID
			$query = "SELECT * FROM books WHERE book_title = '$title' AND publisherid = $publisher_id AND book_isbn = '$isbn'";
			$result = mysqli_query($conn, $query);
		
			if(mysqli_num_rows($result) > 0) {
				// Book with the same title and publisher already exists
				$msg2 = "A book with the same title and publisher already exists. Please update the stock instead.!!!";
			} 
		}
		else{
        // add image
		if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
			$image = $_FILES['image']['name'];
			$directory_self = str_replace(basename($_SERVER['PHP_SELF']), '', $_SERVER['PHP_SELF']);
			$uploadDirectory = $_SERVER['DOCUMENT_ROOT'] . $directory_self . "bootstrap/img/";
			$uploadDirectory .= $image;
			move_uploaded_file($_FILES['image']['tmp_name'], $uploadDirectory);
		}

		// find publisher and return pubid
		// if publisher is not in db, create new
		$findPub = "SELECT * FROM publisher WHERE publisher_name = '$publisher'";
		$findResult = mysqli_query($conn, $findPub);
		if(!$findResult){
			// insert into publisher table and return id
			$insertPub = "INSERT INTO publisher(publisher_name) VALUES ('$publisher')";
			$insertResult = mysqli_query($conn, $insertPub);
			if(!$insertResult){
				echo "Can't add new publisher " . mysqli_error($conn);
				exit;
			}
			$publisherid = mysql_insert_id($conn);
		} else {
			$row = mysqli_fetch_assoc($findResult);
			$publisherid = $row['publisherid'];
		}


		$query = "INSERT INTO books VALUES ('" . $isbn . "', '" . $title . "', '" . $author . "', '" . $image . "', '" . $descr . "', '" . $price . "', '" . $publisherid . "')";
		$result = mysqli_query($conn, $query);
		if(!$result){
			echo "Can't add new data " . mysqli_error($conn);
			exit;
		} else {
			header("Location: admin_book.php");
		}
		}
	}
		
	
	}
?>
<html>
	<head>
		<style>
			
          .add-book{
			width : 100%;
			margin-bottom: 20px;
			height : 500px
			float : center;
		  }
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
	<body>
	<div class="login">
	<div class="form-container">
<form method="post" action="admin_add.php" enctype="multipart/form-data" id="addbook">
		<table class="table">
			<tr>
				<th>ISBN</th>
				<td><input type="text" name="isbn" id="isbn" required></td>
			</tr>
			<tr>
				<th>Title</th>
				<td><input type="text" name="title" id="title" required></td>
			</tr>
			<tr>
				<th>Author</th>
				<td><input type="text" name="author" id="author" required></td>
			</tr>
			<tr>
				<th>Image</th>
				<td><input type="file" name="image" id="image" required></td>
			</tr>
			<tr>
				<th>Description</th>
				<td><textarea name="descr" id="descr" cols="40" rows="5"></textarea></td>
			</tr>
			<tr>
				<th>Price</th>
				<td><input type="text" name="price" id="price" required></td>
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
        </select>
		</td>
			</tr>
			<tr>
			<td><font color="red"><?php echo $msg2; ?></font></td>
				</tr>
		</table>
		<input type="submit" name="add" value="Add new book" class="btn btn-primary">
		<input type="reset" value="cancel" class="btn btn-default">
	</form>
	<br/>
	</div>
</div>
<script>
	 document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("addbook");
        
		var isbnInput = document.getElementById("isbn");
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
                	
        
		isbnInput.addEventListener("input", function(event) {
           var currentValue = isbnInput.value;
           var sanitizedValue = currentValue.replace(/[^\d-]/g, '');
          if (sanitizedValue !== currentValue) {
        isbnInput.value = sanitizedValue;
         }
    
        if (isbnInput.value.length > 17) {
          isbnInput.value = isbnInput.value.substring(0, 17);
          }
        validateisbn();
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
       
	    publisherInput.addEventListener("input", function(event) {
			var currentValue = publisherInput.value;
			var sanitizedValue = currentValue.replace(/\d/g, ''); // Remove any numeric characters
			publisherInput.value = sanitizedValue;
			validatePublisher();
		 });
		
		 function validateisbn() {
           var isbn = isbnInput.value.trim();
           if (!validateisbnFormat(isbn) || isbn === "") {
             displayErrorMessage("*Invalid ISBN format.", isbnInput);
			} else {
				clearErrorMessage(isbnInput);
			}
		}
        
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


		 function validateisbnFormat(isbn) {
          // Regular expression to match ISBN with 13 digits and 4 hyphens
            var isbnRegex = /^(?=(?:\D*\d){13}(?:(?:\D*\d){3})?$)[\d-]+$/;
             return isbnRegex.test(isbn);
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