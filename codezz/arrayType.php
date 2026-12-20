<?php

//Indexed Array
$fruits = array("Apple", "Mango", "Banana");

echo "Indexed Array: ";
foreach ($fruits as $f)
    echo $f . " ";

echo "<br><br>";

//Associative Array
$student = array(
    "name" => "Ram",
    "age" => 18,
    "address" => "Kathmandu"
);

echo "Associative Array: ";
foreach ($student as $s)
    echo $s . " ";

echo "<br><br>";

//Multidimensional Array
$students = array(
    array("Ram", 18),
    array("Shyam", 19),
    array("Hari", 20)
);

echo "Multidimensional Array:<br>";
for ($i = 0; $i < count($students); $i++) {
    for ($j = 0; $j < count($students[$i]); $j++) {
        echo $students[$i][$j] . " ";
    }
    echo "<br>";
}

