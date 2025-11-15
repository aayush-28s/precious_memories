<?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
$conn=mysqli_connect("localhost","root","","precious_memories");
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}
else{
    $stmt = $conn->prepare("insert into contact(name, email, message) 
    values(?, ?, ?)");
    $stmt->bind_param("sss",$name,$email,$message);
    $stmt->execute();
    echo "<script>alert('Message Delivered Successfully in our database...')</script>";
    $stmt->close();
    $conn->close();
}
?>