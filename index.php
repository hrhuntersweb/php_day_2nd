<?php

$arr = [5, 12, 14, 16, 7, 11, 15];

// Array-de ikinci en boyuk ededin tapilmasi

$max = $arr[0];

$second_max = $arr[0];

foreach ($arr as $element) {
    if($element > $max){
        $second_max = $max;
        $max = $element;
    } else if($element > $second_max && $element < $max){
        $second_max = $element;
    }
}

echo "En boyuk ikinci element: $second_max";

// Verilmis ededin sade olub olmamasini yoxlamaq

function checkPrime(int $number){
    $isPrime = true;

for($i=2;$i<$number;$i++){
    if($number % $i == 0){
        $isPrime = false;
        break;
    }
}

return $isPrime;

}

if(checkPrime(7)){
    echo "<br>Sadedir";
} else echo "<br>Sade deyil";



// Ededin reqemleri ceminin tapilmasi

function sumOfNumbers(int $number) {
    $sum = 0;
    while ($number > 0) {
        $sum += $number % 10;
        $number = (int)$number / 10;
    }

    return $sum;
}

echo "<br>Reqemler cemi: " . sumOfNumbers(153548);

// Faktorial tapilmasi
function calculateFactorial(int $number){
    $result = 1;

    for($i=1;$i<=$number;$i++){
        // $result = $result * $i;
        $result*=$i;
    }

    return $result;
}

echo "<br>Faktorial: " . calculateFactorial(5);



// Ucbucaq sahesi hesablanmasi (Heron dusturu ile)

function calculateHeron(int $a, int $b, int $c){
    $P = ($a + $b + $c)/2;
    $S = sqrt($P*($P-$a)*($P-$b)*($P-$c));
    return $S;
}

echo "<br> Sahe: " . calculateHeron(6,8,10);


