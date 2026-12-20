
<?php

if(isset($_POST['submit']))
{
$email = trim($_POST['email']);
$password = trim($_POST['password']);

$con = mysqli_connect('localhost', 'root', '', 'ace'); //host, user, password, database

if($con){
    $query = "SELECT * FROM student WHERE email = '$email' AND password = '$password'";

    $result = mysqli_query($con, $query);

    
    
    if($result->num_rows > 0){
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['college'] = "ACE"; 
        header('location:home.php');
    }
    else{
        echo'<b>Invalid login credentials</b>';
    }
}
}
?>

<form method="POST" action="">

    Email: <input type="text" name="email"><br><br>

    Password: <input type="password" name="password"><br><br>

    

    <input type="submit" name="submit" value="Submit">

</form>