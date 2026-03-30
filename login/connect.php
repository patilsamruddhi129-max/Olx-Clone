<?php
	
	$email = $_POST['email'];
	$password = $_POST['password'];
	

	// Database connection
	$conn = new mysqli('localhost','root','','admin');
	if($conn->connect_error){
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("select * from adminlogin where email = ?");
		$stmt->bind_param("s",  $email,$password);
		$stmt->execute();
		$stmt_result = $stmt->get_result();
		
		
		echo "Registration successfully...";
		$stmt->close();
		$conn->close();
	}
?>