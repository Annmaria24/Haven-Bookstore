<?php
session_start();
require_once "./functions/database_functions.php";
require_once "./functions/cart_functions.php";
$conn = db_connect();

if (!isset($_SESSION['first_name'])) {
    header("location: login.php");
    exit;
}

if (isset($_POST['cart'])) {
    $book_isbn = $_POST['bookisbn'];

    // Check if the book already exists in the cart
    $email = $_SESSION['email'];
    $result = $conn->query("SELECT customer_id FROM customers WHERE email = '$email'");
    $user = $result->fetch_assoc();
    $cid = $user['customer_id'];

    $existing_query = "SELECT * FROM tbl_cart WHERE customer_id = '$cid' AND book_id = '$book_isbn'";
    $existing_result = mysqli_query($conn, $existing_query);

    if (!$existing_result) {
        echo "Error: " . mysqli_error($conn);
        exit;
    }

    if (mysqli_num_rows($existing_result) > 0) {
        // If the book already exists, update the quantity
        $existing_row = mysqli_fetch_assoc($existing_result);
        $existing_quantity = $existing_row['quantity'] + 1;

        $update_query = "UPDATE tbl_cart SET quantity = '$existing_quantity' WHERE customer_id = '$cid' AND book_id = '$book_isbn'";
        $update_result = mysqli_query($conn, $update_query);

        if (!$update_result) {
            echo "Error updating quantity: " . mysqli_error($conn);
            exit;
        }
    } else {
        // If the book does not exist, insert it into the cart
        $query = "INSERT INTO tbl_cart (customer_id, book_id, quantity, total) VALUES ('$cid', '$book_isbn', 1, '{$row['book_price']}')";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            echo "Error: " . mysqli_error($conn);
            exit;
        }
    }

    // Redirect to the cart page after adding the book to the cart
    header("Location: cart.php");
    exit;
}

// Fetch book details based on the provided ISBN
$book_isbn = $_GET['bookisbn'];
$query = "SELECT * FROM books WHERE book_isbn = '$book_isbn'";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "Can't retrieve data " . mysqli_error($conn);
    exit;
}

$row = mysqli_fetch_assoc($result);
if (!$row) {
    echo "Empty book";
    exit;
}

$title = $row['book_title'];
require "./template/header.php";
?>

<!-- Example row of columns -->
<p class="lead" style="margin: 25px 0"><a href="books.php">Books</a> > <?php echo $row['book_title']; ?></p>
<div class="row">
    <div class="col-md-3 text-center">
        <img class="img-responsive img-thumbnail" src="./bootstrap/img/<?php echo $row['book_image']; ?>">
    </div>
    <div class="col-md-6">
        <h4>Book Description</h4>
        <p><?php echo $row['book_descr']; ?></p>
        <h4>Book Details</h4>
        <table class="table">
            <?php foreach ($row as $key => $value) {
                if ($key == "book_descr" || $key == "book_image" || $key == "publisherid" || $key == "book_title") {
                    continue;
                }
                switch ($key) {
                    case "book_isbn":
                        $key = "ISBN";
                        break;
                    case "book_title":
                        $key = "Title";
                        break;
                    case "book_author":
                        $key = "Author";
                        break;
                    case "book_price":
                        $key = "Price";
                        break;
                }
            ?>
                <tr>
                    <td><?php echo $key; ?></td>
                    <td><?php echo $value; ?></td>
                </tr>
            <?php
            }
            ?>
        </table>
        <form method="post">
            <input type="hidden" name="bookisbn" value="<?php echo $book_isbn; ?>">
            <input type="submit" value="Purchase / Add to cart" name="cart" class="btn btn-primary">
        </form>
    </div>
</div>

<?php
require "./template/footer.php";
if (isset($conn)) {
    mysqli_close($conn);
}
?>
