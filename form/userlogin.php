<?php
$firstname = $_POST['firstname'];
$lastname= $_POST['lastname'];
$contactnumber= $_POST['contactnumber'];
$password =$_POST['password'];
$email= $_POST['email'];



//database connection
$conn = new mysqli('localhost','root','','user');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("insert into userlogin( firstname, lastname, contactnumber, password, email)
    values(?,?,?,?,?)");
    $stmt->bind_param("ssiss",  $firstname, $lastname, $contactnumber, $password, $email);
    $stmt->execute();
    echo "signup successfuly done";
    $stmt->close();
    $conn->close();
}
   
?>