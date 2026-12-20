
<?php
$arr = array(2, 3, 4, 5, 6);

$sum = 0;
$odd = array();
$even = array();
$prime = array();

foreach ($arr as $n) {
    $sum += $n;

    if ($n % 2 == 0)
        $even[] = $n;
    else
        $odd[] = $n;

    if ($n > 1) {
        $count = 0;
        for ($i = 1; $i <= $n; $i++) {
            if ($n % $i == 0)
                $count++;
        }
        if ($count == 2)
            $prime[] = $n;
    }
}

echo "Sum: $sum <br>";
echo "Odd Numbers: ";
foreach ($odd as $n)
    echo "$n ";

echo "<br>Even Numbers: ";
foreach ($even as $n)
    echo "$n ";

echo "<br>Prime Numbers: ";
foreach ($prime as $n)
    echo "$n ";