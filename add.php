<?php
	include('conn.php');
	
	$firstname=$_POST['firstname'];
	$lastname=$_POST['lastname'];
	 $location=$_POST['location'];
	 mysqli_query($conn,"insert into `user` (firstname,lastname,location) values ('$firstname','$lastname','$location')");
		
	// mysqli_query($conn,"insert into `user` (firstname,lastname) values ('$firstname','$lastname')");
	header('location:index.php');
	
?>