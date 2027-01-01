<?php
/*
Given an array of integers, create a program that:
Returns each value of the array cubed, using the `array_map()` function.
*/

function cubed(int $number): int {
    return $number ** 3;
}

$numbers = [1, 5, 10, 20, 4, 6, 13];
$doubles = array_map("cubed", $numbers);

print_r($doubles);   