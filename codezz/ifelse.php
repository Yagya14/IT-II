
<?php
$num = 10;

// Using if
if ($num > 0) {
    echo "Positive number<br>";
}

// Using if-else
if ($num % 2 == 0) {
    echo "Even number<br>";
} else {
    echo "Odd number<br>";
}

// Using else if 
if ($num > 0) {
    echo "Number is positive<br>";
} else if ($num < 0) {
    echo "Number is negative<br>";
} else {
    echo "Number is zero<br>";
}

// Using switch case
$day = 2;

switch ($day) {
    case 1:
        echo "Sunday";
        break;
    case 2:
        echo "Monday";
        break;
    case 3:
        echo "Tuesday";
        break;
    default:
        echo "Invalid day";
}
?>
