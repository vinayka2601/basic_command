<!DOCTYPE html>
<html>
<head>
<title>Basic MySQLi Commands</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div>
		<form method="POST" action="add.php">
			<label>Firstname:</label><input type="text" name="firstname">
			<label>Lastname:</label><input type="text" name="lastname">
			<label>Location:</label><input type="text" name="location">
			<input type="submit" name="add">
		</form>
	</div>
	<br>
	<div>
		<table border="1">
			<thead>
				<th>Firstname</th>
				<th>Lastname</th>
				
				<th>Location</th>
				<th>Update</th>
				
			</thead>
			<tbody>
				<?php
					include('conn.php');
					$query=mysqli_query($conn,"select * from `user`");
					while($row=mysqli_fetch_array($query)){
						?>
						<tr>
							<td><?php echo $row['firstname']; ?></td>
							<td><?php echo $row['lastname']; ?></td>
							<td><?php echo $row['location']; ?></td>
							<td>
								<a href="edit.php?id=<?php echo $row['userid']; ?>" class="btn btn-edit">Edit</a>
<a href="delete.php?id=<?php echo $row['userid']; ?>" class="btn btn-delete">Delete</a>
							</td>
							
							
						</tr>
						<?php
					}
				?>
			</tbody>
		</table>
	</div>
</body>
</html>