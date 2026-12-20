<?php

//$_GET;
//print_r($_GET);
if(isset($_GET['name']))
{
$name = $_GET['name'];
$email = $_GET['email'];
$age = $_GET['age'];
$password = $_GET['password'];
$about = $_GET['about'];

//var_dump($_GET);

$con = mysqli_connect('localhost', 'root', '', 'ace');
if($con){
    $query = "INSERT INTO student values(NULL, '$name', '$email', '$age', '$password', '$about')";

    $result = mysqli_query($con, $query);

    if($result){
        header('location:thankyou.php');
    }
}
}
?>


<form method="GET" action="">

    Name: <input type="text" name="name"><br><br>

    Email: <input type="email" name="email"><br><br>

    Age: <input type="number" name="age"><br><br>

    Password: <input type="password" name="password"><br><br>

    About: <textarea name="about"></textarea><br><br>

    <input type="submit" name="submit" value="Submit">

</form>

