<?php
  session_start();
  $username = $_SESSION['first_name'];
  
  $count = 0;
  // connecto database
  
  $title = "Index";
  require_once "./template/header2.php";
  require_once "./functions/database_functions.php";
  $conn = db_connect();
  $row = select4LatestBook($conn);
?>
<html>
  <body>
    <head>
      <style>
        
  .custom-img {
    width: 200px; /* Specify a fixed width for the images */
    height: 300px; /* Specify a fixed height for the images */
    object-fit: cover; /* Maintain aspect ratio and cover the container */
  }
      </style>
    </head>
    <p class="lead text-center text-muted">Latest books</p>
      <div class="row">
        <?php foreach($row as $book) { ?>
      	<div class="col-md-3">
      		<a href="book.php?bookisbn=<?php echo $book['book_isbn']; ?>">
           <img class="img-responsive img-thumbnail custom-img" src="./bootstrap/img/<?php echo $book['book_image']; ?>">
          </a>
      	</div>
        <?php } ?>
      </div>
  </body>
</html>
      <!-- Example row of columns -->
  
<?php
  if(isset($conn)) {mysqli_close($conn);}
  require_once "./template/footer.php";
  
?>