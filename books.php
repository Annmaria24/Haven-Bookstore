<?php
session_start();
$title = "Full Catalogs of Books";
if(isset($_SESSION['first_name'])){
    $username = $_SESSION['first_name'];
    require_once "./template/header2.php";
} else {
    require_once "./template/header.php";
}

$count = 0;
// connect to database
require_once "./functions/database_functions.php";
include 'css/css.html';
$conn = db_connect();
?>

<html>
    <body>
        <style>
            .search-input {
                color: black; /* Set text color to black */
            }
           
            .col-md-3 {
                margin-bottom: 20px;
                padding: 10px; /* Add padding to create space around each book */
                padding-left: 10px; /* Add left padding to move books away from the left margin */
            }

            .table {
                width: 100%;
            }

            .table img {
                max-width: 100%;
                height: auto;
            }

            .table td {
                text-align: center;
                vertical-align: middle;
            }
    
            .custom-img {
                width: 200px; /* Specify a fixed width for the images */
                height: 300px; /* Specify a fixed height for the images */
                object-fit: cover; /* Maintain aspect ratio and cover the container */
            }
        </style>

        <form method="post" action="searchbooks.php">
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search books..." name="sbooks" id="searchBooksInput" oninput="searchBooks(this.value)">
                &nbsp;<button class="search-button" name="search_book">Search</button>
            </div>
        </form>

        <div id="search-results">
            <!-- This is where the search results will be displayed -->
        </div>

        <p class="lead text-center text-muted">Full Catalogs of Books</p>
        <div class="book-container">
            <div class="row">
                <?php
                    // Fetch and display books
                    $query = "SELECT book_isbn, book_image, book_title, book_author, book_price FROM books";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-md-3">
                    <table>
                        <tr>
                            <td><a href="book.php?bookisbn=<?php echo $row['book_isbn']; ?>">
                                    <img class="img-responsive img-thumbnail custom-img" src="./bootstrap/img/<?php echo $row['book_image']; ?>">
                                </a></td>
                        </tr>
                        <tr>
                            <td><?php echo $row['book_title']; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $row['book_author']; ?></td>
                        </tr>
                        <tr>
                            <td><?php echo "$".$row['book_price']; ?></td>
                        </tr>
                    </table>
                </div>
                <?php
                        $count++;
                        if ($count % 4 == 0) {
                            // Close the current row and start a new one after every 4 books
                            echo '</div><br><br><br><div class="row">';
                        }
                    }
                } else {
                    echo "<div class='alert alert-danger'>No books found</div>";
                }
                ?>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
    $(document).ready(function() {
        // Define the function to handle search
        function searchBooks(searchTerm) {
            $.ajax({
                type: 'POST',
                url: 'searchbooks.php',
                data: { search_book: true, sbooks: searchTerm },
                success: function(response) {
                    // Update search results container with the response
                    $('#search-results').html(response).show();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        // Attach input event listener to the search input field
        $('#searchBooksInput').on('input', function() {
            var searchTerm = $(this).val().trim();
            if (searchTerm === '') {
                $('#search-results').html('').hide(); // Clear and hide search results if search term is empty
            } else {
                searchBooks(searchTerm); // Perform the search
            }
        });

        // Handle the case when the search input field is cleared manually
        $('#searchBooksInput').on('keyup', function(event) {
            var searchTerm = $(this).val().trim();
            if (event.keyCode === 8 && searchTerm === '') { // Check if the backspace key is pressed and the search term is empty
                $('#search-results').html('').hide(); // Clear and hide search results if search term is empty
            }
        });
    });
</script>


    </body>
</html>

<?php
if (isset($conn)) {
    mysqli_close($conn);
}
require_once "./template/footer.php";
?>
