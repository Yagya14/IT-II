<?php
$student = array("Tom", "Jerry", "Henry", "Max");
?>

<ul>
<?php
foreach ($student as $name) {
    echo "<li>" . $name . "</li>";
}
?>
</ul>

<ol>
<?php
foreach ($student as $name) {
    echo "<li>" . $name . "</li>";
}
?>
</ol>


