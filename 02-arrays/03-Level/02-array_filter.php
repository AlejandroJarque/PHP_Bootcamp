<?php
/*
Given an array of strings, create a program that:
Returns an array containing only the strings that have an even number of characters, 
using the `array_filter()` function.
*/ 

$words = ["hello", "hi", "salutations", "hola"];

function evenCharacters(String $word): bool {

    return strlen($word) % 2 == 0;
}

$evenWords = array_filter($words, "evenCharacters"); 
print_r($evenWords); 