<?php


if(isset($_POST['name']))
{
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];




$con = mysqli_connect('localhost', 'root', '', 'ace');
if($con){
    $query = "INSERT INTO classwork values(NULL, '$name', '$phone', '$address')";

    $result = mysqli_query($con, $query);

    if($result){
        header('location:thankyou.php');
    }
}
}
?>


<form method="POST" action="">

    Name: <input type="text" name="name"><br><br>

    Phone: <input type="number" name="phone"><br><br>

    Address: <input type="text" name="address"><br><br>

    <div>
        <label>Upload Files</label>
        <input type = "file" name = "profile-pic">
    </div>    
    <div>
        <input type = "submit" name = "submit" value = "upload">
    </div>



    <input type="submit" name="submit" value="Submit">

</form>

