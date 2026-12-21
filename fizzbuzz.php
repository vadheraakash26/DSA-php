<?php
$number = [];
function fizzbuzz()
{
    $n = 10;
    for ($i = 1; $i <= $n; $i++) {
        if ($i % 3 == 0 && $i % 5 == 0) {
            $number[] = "FizzBuzz";
        } elseif ($i % 3 == 0) {
            $number[] = 'Fizz';
        } elseif ($i % 5 == 0) {
            $number[] = "Buzz";
        } else {
            $number[] = $i;
        }
    }
    print_r($number);
}
fizzbuzz();
