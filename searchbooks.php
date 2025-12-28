<?php
session_start();
$count = 0;
// connect to database
require_once "./functions/database_functions.php";
include 'css/css.html';
$conn = db_connect();

$bk = $_POST['sbooks'];
$query = "SELECT book_isbn, book_image, book_title, book_author, book_price FROM books WHERE book_title LIKE '%$bk%'";
$result = mysqli_query($conn, $query);
if (!$result) {
    echo "Can't retrieve data " . mysqli_error($conn);
    exit;
} else {
    if (mysqli_num_rows($result) == 0) {
        echo "<div style='text-align: center;'><span style='color: red';>Zero search results found !!!</span></div>";
    } else {
        $title = "Catalogs of Books";
        //require_once "./template/header.php";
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
    <p class="lead text-center text-muted">Search Result</p>
        <div class="row">
            <?php while ($query_row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-3">
                    <table>
                        <tr>
                            <td><a href="book.php?bookisbn=<?php echo $query_row['book_isbn']; ?>">
                                    <img class="img-responsive img-thumbnail custom-img" src="./bootstrap/img/<?php echo $query_row['book_image']; ?>">
                                </a></td>
                        </tr>
                        <tr>
                            <td><?php echo $query_row['book_title']; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $query_row['book_author']; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $query_row['book_price']; ?></td>
                        </tr>
                    </table>
                </div>
            <?php
                $count++;
                if ($count % 4 == 0) {
                    // Close the current row and start a new one after every 4 books
                    echo '</div><br><br><br><div class="row">';
                }
            } ?>
        </div>
  </body>
</html>
       

<?php
        }
    }
?>
