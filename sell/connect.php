<?php
    $SellerName = $_POST['SellerName'];
	$Price = $_POST['Price'];
	$Email = $_POST['Email'];
	$ProductName= $_POST['ProductName'];
	$PhoneNumber = $_POST['PhoneNumber'];
	$Profilephoto= $_POST['Profilephoto'];
	

	// Database connection
	$conn = new mysqli('localhost','root','','sell');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into sell1 (SellerName, Price ,Email , ProductName, PhoneNumber,Profilephoto) values(?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("sssssi", $SellerName, $Price ,$Email , $ProductName, $PhoneNumber,$ProfilePhoto);
		$execval =  $stmt->execute();
		echo $execval;
		$stmt->execute();
		echo "Registration successfully...";
		$stmt->close();
		$conn->close();
	}


?>