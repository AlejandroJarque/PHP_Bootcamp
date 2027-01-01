<?php
/*
Given an array of integers, write a program that returns the sum of the prime integers 
in the array, using the `array_reduce()` function.
*/ 

$numbers = [1, 10, 2, 5, 7];

function isPrime(int $number): bool {
    if ($number < 2) {
        return false;              
    }

    for ($i = 2; $i < $number; $i++) {
        if ($number % $i == 0) {
            return false;           
        }
    }

    return true;                   
}

function addPrime(int $total, int $number): int {
    if (isPrime($number)) {
        return $total += $number;     
    }

    return $total;         
}

echo array_reduce($numbers, "addPrime", 0);