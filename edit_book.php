<?php
session_start();

// Check if the form is submitted
if (!isset($_POST['save_change'])) {
    echo "Something went wrong!";
    exit;
}

require_once "./functions/database_functions.php";
$conn = db_connect();

// Retrieve form data
$isbn = trim($_POST['isbn']);
$title = trim($_POST['title']);
$author = trim($_POST['author']);
$descr = trim($_POST['descr']);
$price = floatval(trim($_POST['price']));

// Determine the publisher
if ($_POST['publisher'] === "new") {
    $publisherName = trim($_POST['new_publisher']);
    // Insert the new publisher into the database
    $insertPublisherQuery = "INSERT INTO publisher (publisher_name) VALUES (?)";
    $insertPublisherStmt = mysqli_prepare($conn, $insertPublisherQuery);
    mysqli_stmt_bind_param($insertPublisherStmt, 's', $publisherName);
    mysqli_stmt_execute($insertPublisherStmt);
    // Get the ID of the newly inserted publisher
    $publisherId = mysqli_insert_id($conn);
} else {
    $publisher = $_POST['publisher'];
	$sql = "SELECT * from publisher where publisher_name = '$publisher'";
	$result = mysqli_prepare($conn, $sql);
	$row = $result->fetch_assoc();
	$publisherId = $row['publisherid'];
}

// Update the book record
$query = "UPDATE books SET  
    book_title = ?, 
    book_author = ?, 
    book_descr = ?, 
    book_price = ?,
    publisherid = ?
    WHERE book_isbn = ?";

$updateStmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($updateStmt, 'ssssss', $title, $author, $descr, $price, $publisherId, $isbn);

// Execute the update statement
if (!mysqli_stmt_execute($updateStmt)) {
    echo "Can't update data " . mysqli_error($conn);
    exit;
} else {
    $_SESSION['msg'] = "Book updated successfully!!";
    header("Location: admin_edit.php?bookisbn=$isbn");
    exit;
}
?>