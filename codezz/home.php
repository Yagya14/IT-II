
<?php session_start();

if(!isset($_SESSION['email'])){
    header('location:login.php');
}
?>

<h1>Hi User - 
<?php echo $_SESSION['email'];
?>
</h1>
   
<div>
<b><a href = "logout.php">Logout?</a></b>
</div>

<div>
<b><a href = "update.php">Update Profile?</a></b>
</div>

<div>
<b><a href = "delete.php">Delete Account?</a></b>
</div>