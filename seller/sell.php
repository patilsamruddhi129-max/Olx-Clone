<?php
$sellername= $_POST['sellername'];
$productname = $_POST['productname'];
$mobileno = $_POST['mobileno'];
$email = $_POST['email'];
$price = $_POST['price'];
$choosefile = $_POST['choosefile'];


//database connection
$conn = new mysqli('localhost','root','','sell');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into selling(sellername, productname, mobileno, email, price, choosefile)
    values(?,?,?,?,?,?)");
    $stmt->bind_param("ssisss", $sellername, $productname, $mobileno, $email, $price, $choosefile);
    $stmt->execute();
    echo "successfuly Done";
    $stmt->close();
    $conn->close();
}
   
?>