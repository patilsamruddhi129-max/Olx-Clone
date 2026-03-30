<?php
$name= $_POST['name'];
$email = $_POST['email'];
$pincode = $_POST['pincode'];
$address = $_POST['address'];
$phonenumber = $_POST['phonenumber'];

//database connection
$conn = new mysqli('localhost','root','','buyproduct');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into buyproduct1( name, email, pincode, address, phonenumber)
    values(?,?,?,?,?)");
    $stmt->bind_param("ssiss", $name, $email, $pincode, $address, $phonenumber);
    $stmt->execute();
    echo "successfuly Done";
    $stmt->close();
    $conn->close();
}
   
?>