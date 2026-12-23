<?php
class Prime
{
    function isPrime($n)
    {
        if ($n <= 1) {
            return false;
        }
        for ((int)$i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i === 0) {
                return false;
            }
        }
        return true;
    }
}
$obj = new Prime();
$total = 0;
$num = 10;
for ($i = 1; $i < $num; $i++) {
    if ($obj->isPrime($i)) {
        $total++;
    }
}
echo $total;
