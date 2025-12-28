<?php
session_start();
require_once "./functions/database_functions.php";
require_once "./functions/cart_functions.php";
$conn = db_connect();

if (!isset($_SESSION['first_name'])) {
    header("location: login.php");
    exit;
}

// Print out header
$title = "Your shopping cart";
require "./template/header2.php";

// Handle form submission to remove item from cart
if (isset($_POST['remove_item'])) {
    // Get the book ID to be removed
    $book_id_to_remove = $_POST['book_id'];

    // Remove the item from the cart table
    $remove_query = "DELETE FROM tbl_cart WHERE book_id = '$book_id_to_remove'";
    $remove_result = mysqli_query($conn, $remove_query);
    if (!$remove_result) {
        echo "Error removing item: " . mysqli_error($conn);
        exit;
    }

    // Redirect back to the cart page after removing the item
    header("Location: cart.php");
    exit;
}

// Handle form submission to update quantity
if (isset($_POST['save_changes'])) {
    foreach ($_POST['quantity'] as $book_id => $new_quantity) {
        // Update the quantity in the database
        $update_query = "UPDATE tbl_cart SET quantity = '$new_quantity' WHERE book_id = '$book_id'";
        $update_result = mysqli_query($conn, $update_query);
        if (!$update_result) {
            echo "Error updating quantity: " . mysqli_error($conn);
            exit;
        }
    }
    // Redirect back to the cart page after updating quantities
    header("Location: cart.php");
    exit;
}

// Retrieve cart items from the database
$query = "SELECT * FROM tbl_cart";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "Error: " . mysqli_error($conn);
} elseif (mysqli_num_rows($result) == 0) {
    echo "<p class=\"text-warning\">Your cart is empty! Please make sure you add some books in it!</p>";
} else {
    $total_items = 0;
    $total_price = 0;
?>
    <div class="form-container">
        <form action="cart.php" method="post">
            <table class="table">
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    $book_id = $row['book_id'];
                    $quantity = $row['quantity'];

                    // Fetch book details from the books table
                    $book_query = "SELECT * FROM books WHERE book_isbn = '$book_id'";
                    $book_result = mysqli_query($conn, $book_query);

                    if ($book_result && mysqli_num_rows($book_result) > 0) {
                        $book_row = mysqli_fetch_assoc($book_result);
                        $item_total = $book_row['book_price'] * $quantity;
                        $total_items += $quantity;
                        $total_price += $item_total;
                ?>
                        <tr>
                            <td><?php echo $book_row['book_title']; ?></td>
                            <td><?php echo "$" . $book_row['book_price']; ?></td>
                            <td><input type="number" value="<?php echo $quantity; ?>" name="quantity[<?php echo $book_id; ?>]"></td>
                            <td><?php echo "$" . $item_total; ?></td>
                            <td>
                                <!-- Form to remove item from cart -->
                                <form method="post" action="cart.php">
    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
    <input type="submit" name="remove_item" value="Remove">
</form>
                            </td>
                        </tr>
                <?php
                    }
                }
                ?>
                <tr>
                    <th colspan="2">Total</th>
                    <td><?php echo $total_items; ?></td>
                    <td><?php echo "$" . $total_price; ?></td>
                    <td></td>
                </tr>
            </table>
            <input type="submit" class="btn btn-primary" name="save_changes" value="Save Changes">
        </form>
        <br /><br />
        <a href="checkout.php" class="btn btn-primary">Go To Checkout</a>
        <a href="books.php" class="btn btn-primary">Continue Shopping</a>
    </div>
<?php
}
if (isset($conn)) {
    mysqli_close($conn);
}
?>
