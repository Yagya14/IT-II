<?php
session_start();

if(!isset($_SESSION['email'])){
    header('location:login.php');
}

$con = mysqli_connect('localhost', 'root', '', 'ace');
$session_stored_email = $_SESSION['email'];


if(isset($_POST['name']))
{
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$email = $_POST['email'];
$password = $_POST['password'];



if($con){
    $query = "UPDATE student SET name = '$name', phone = '$phone', address = '$address', email = '$email', password = '$password' WHERE email = $session_stored_email";

    $result = mysqli_query($con, $query);

    if($result){
        echo "Profile Updated!  ";
    }
}
}

$email = $_SESSION['email'];

$query = "SELECT * FROM student WHERE email = '$email'";

$result = mysqli_query($con, $query);

$data = mysqli_fetch_assoc($result);  //gives db details in associative array form

//print_r($data);
?>

<form method="POST" action="">

    Name: <input type="text" name="name" value="<?php echo $data['name'];?>"><br><br>

    Phone: <input type="number" name="phone" value="<?php echo $data['phone'];?>"><br><br>

    Address: <input type="text" name="address" value="<?php echo $data['address'];?>"><br><br>

    Email: <input type="text" name="email" value="<?php echo $data['email'];?>"><br><br>

    Password: <input type="password" name="password" value="<?php echo $data['password'];?>"><br><br>

    <input type="submit" name="submit" value="Submit">

</form>