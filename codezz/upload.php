<?php
if (isset($_POST['submit'])){
    //print_r($_FILES);
    $path = 'upload';
    $result =move_uploades_file($_FILES['my-file']['tmp_name'], $path'/' $_FILES['my-file']['tmp_name']);

    if($result){
        echo "File Uploaded Successfully";
    }
}
?>

<form enctype = "multipart/form-data" method = "POST">
    <div>
        <label>Upload Files</label>
        <input type = "file" name = "my-file">
    </div>    
    <div>
        <input type = "submit" name = "submit" value = "upload">
    </div>
</form>


