
<?php
$arr = array(10, 20, 30, 40, 50);

//for loop
echo "Using for loop: ";
for ($i = 0; $i < count($arr); $i++)
    echo $arr[$i] . " ";

echo "<br>";

// Using foreach loop
echo "Using foreach loop: ";
foreach ($arr as $n)
    echo $n . " ";

echo "<br>";

// Using while loop
echo "Using while loop: ";
$i = 0;
while ($i < count($arr)) {
    echo $arr[$i] . " ";
    $i++;
}

echo "<br>";

// Using do-while loop
echo "Using do-while loop: ";
$i = 0;
do {
    echo $arr[$i] . " ";
    $i++;
} while ($i < count($arr));
?>
