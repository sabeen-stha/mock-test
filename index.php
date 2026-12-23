<?php 
	require 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mock Test</title>
</head>
<body>
  <header>
  	<h1>Exam Books</h1>
  </header>
  <main>
  	<table>
  	<?php 
  		try {
		  $sql = "SELECT bookID, title, pages FROM exam_books";
		  // Execute the SQL query
		  $result = $pdo->query($sql);
		  // Process the result set
		} catch(PDOException $e) {
			echo "Error: " . $e->getMessage();
		}
	?>
	<table>
		<tr>
			<th>BookID</th>
			<th>Title</th>
			<th>Pages</th>
		</tr>
		<?php foreach ($result as $item): ?>
			<tr>
				<?php foreach ($item as $key => $value): ?>
					<td><?=$value?></td>
				<?php endforeach ?>
			</tr>
		<?php endforeach ?>
  	</table>
  	<form method="post">
  		<h2>Add form:</h2>
  		<label>Title: <input type="text" name="title"/></label>
  		<label>Pages<input type="text" name="pages"/></label>
  		<button type="submit">Submit</button>
  	</form>
  	<?php 
  		    if ($_SERVER["REQUEST_METHOD"] == "POST") {
  		    // collect value of input field
  		    	$title = $_POST['title'];
  		    	$pages = $_POST['pages'];
  		    	if (empty($name) & empty($pages) ) {
  		    		echo "Title or page must not be empty";
  		    	} else {
  		    		$sql = "INSERT INTO exam_books (title, pages)
  VALUES ('$title', '$pages')";
  					$pdo->query($sql);
  					echo "Reload for updated folder";
  		    	}
  		    }
  	 ?>
  </main>
</body>
</html>