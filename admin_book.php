<?php
	session_start();
	
	$title = "List book";
	require_once "./template/header3.php";
	require_once "./functions/database_functions.php";
	$conn = db_connect();
	$result = getAll($conn);
?>
	<p class="lead"><a href=></a></p>
	<a href="admin_add.php" class="btn btn-primary">Add new book!</a>
	<table class="table" style="margin-top: 20px">
	
		<?php while($row = mysqli_fetch_assoc($result)){ ?>
		<tr>
			<td><?php echo $row['book_title']; ?></td>
			<td><?php echo $row['book_image']; ?></td> </td>
			<td><a href="admin_edit.php?bookisbn=<?php echo $row['book_isbn']; ?>">Edit</a></td>
			<td><a href="admin_delete.php?bookisbn=<?php echo $row['book_isbn']; ?>">Delete</a></td>
		</tr>
		<?php } ?>
	</table>

<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>