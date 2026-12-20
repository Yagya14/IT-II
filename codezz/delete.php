<?php
session_start();

$con = mysqli_connect('localhost', 'root', '', 'ace');
$email = $_SESSION['email'];

if($con){
    $query = "DELETE FROM student WHERE email = '$email'";

    $result = mysqli_query($con, $query);

    if($result){
        header('location:login.php');
    }

session_destroy();
}
