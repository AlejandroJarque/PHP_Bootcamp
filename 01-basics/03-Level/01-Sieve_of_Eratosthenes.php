<?php
/*
The Sieve of Eratosthenes is an algorithm designed to find prime numbers within a given range. 
Based on the information in the attached link, implement the Sieve of Eratosthenes within a function, 
so that the function can be called for a specific number.
*/

function sieve(int $limit): void {
    $isPrime = [];

    for($i = 2; $i <= $limit; $i++) {
        $isPrime[$i] = true;
    }

    print_r($isPrime);

    for($h = 2; $h <= $limit; $h++) {
        for($j = $h * 2; $j <= $limit; $j += $h) {
            $isPrime[$j] = false;
        }
    }

    print_r($isPrime);

    for($y = 2; $y <= $limit; $y++) {
        if($isPrime[$y] == true){
            echo $y." ";
        }
    }
}

sieve(10);

