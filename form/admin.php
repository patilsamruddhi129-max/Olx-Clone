<?php
$id= $_POST['id'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$image = $_POST['image'];
$password = $_POST['password'];

//database connection
$conn = new mysqli('localhost','root','','admin');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into adminlogin( id, name, mobile, email, image, password)
    values(?,?,?,?,?)");
    $stmt->bind_param("isssfi", $id, $name, $mobile, $email, $phonenumber,$password);
    $stmt->execute();
    echo "successfuly Done";
    $stmt->close();
    $conn->close();
}
   
?>