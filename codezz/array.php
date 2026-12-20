<?php

$numbers = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);

$ascending = $numbers;
sort($ascending);

$descending = $numbers;
rsort($descending);

$even = array();
$odd = array();

foreach ($numbers as $number) {
    if ($number % 2 == 0) {
        $even[] = $number;
    } else {
        $odd[] = $number;
    }
}