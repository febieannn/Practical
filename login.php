<?php

$conn = mysqli_connect("localhost", "root", "", "student_portal");

if (!$conn){
    die("Connection Failed");
}
$username= $_POST['username'];
$password= $_POST['password'];

$sql = "SELECT * FROM student WHERE username='$username' AND password= '$password'";
$result= mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
     echo "Successfully Enrolled";
     exit();
}else{
    echo "Connection Failed";
}
    $mysqli_close($conn);

?>

