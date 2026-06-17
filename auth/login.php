<?php
session_start();
include "../config/db.php";

$user=$_POST['username'];
$pass=md5($_POST['password']);

$q=mysqli_query($conn,"SELECT * FROM admin WHERE username='$user' AND password='$pass'");
if(mysqli_num_rows($q)==1){
    $_SESSION['admin']=$user;
    header("location:../admin/dashboard.php");
}else{
    echo "Invalid Login";
}
?>
