<?php

$num = 50;
$isPrime = true;

if ($num < 2) {
    $isPrime = false;
} else {
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $isPrime = false;
            break;
        }
    }
}

printf("%d is %sprime.\n", $num, $isPrime ? "" : "not ");
