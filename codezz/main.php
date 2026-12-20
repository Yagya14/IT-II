<?php

$name = "ACE";
echo $name.'<br/>';

echo "hello".'<br/>';

$num = 2;
printf("Sum is %d.<br/>", $num);

/*for($i=0; $i<100; $i++){
    echo  $i;
}*/

$arr = array(1,2,3, "test", "ace");
echo $arr[0].'<br/>';
echo $arr[3].'<br/>';

foreach($arr as $a){
    echo $a.'<br/>';
}

$integer = array(10, 20, 30, 40, 50, 60, 70, 80, 90, 100);
$sum = 0;
foreach($integer as $value){
    $sum += $value;

}
echo "Sum is ".$sum .'<br/>';

$arr1 = array(1,2,3);
$arr2 = array(4,5,6);

$arradd = array_merge($arr1, $arr2);
foreach($arradd as $merge){
    echo $merge.'<br/>';
}

$student = array(array("name"=>"John", "college"=>"Ace", "roll"=>12), array("name"=>"Max", "college"=>"Global", "roll"=>10));
//echo $student[0]["name"].'<br/>';
//echo $student[1]["name"].'<br/>';

foreach ($student as $k => $v) {
    echo $v['name'].'<br/>'; 
    echo $v['college'].'<br/>';
    echo $v['roll'].'<br/>';
}

function sum($a, $b){
    return $a + $b;
}
echo sum(10, 30).'<br/>'; 


function factorial($n) {
    $fact = 1;

    for ($i = 1; $i <= $n; $i++) {
        $fact = $fact * $i;
    }

    echo "Factorial = " . $fact;
}
echo factorial(5).'<br/>';


function squareRoot($n) {
    echo "Square Root = " . sqrt($n);
}

squareRoot(25).'<br/>';

 



