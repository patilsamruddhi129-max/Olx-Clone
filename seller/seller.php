<?php
$sellername = $_POST['sellername'];
$price = $_POST['price'];
$email = $_POST['email'];
$productname = $_POST['productname'];
$phonenumber = $_POST['phonenumber'];
$profilephoto = $_POST['profilephoto'];

//database connection
$conn = new mysqli('localhost','root','','anuja');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into seller(sellername,price,email,productname,phonenumber,profilephoto)
    values(?,?,?,?,?,?)");
    $stmt->bind_param("sissis",$sellername,$price,$email,$productname,$phonenumber,$profilephoto);
    $stmt->execute();
    echo "Submit successful";
    $stmt->close();
    $conn->close();
}
   
?>