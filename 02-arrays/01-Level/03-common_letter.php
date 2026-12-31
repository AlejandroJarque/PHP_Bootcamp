<?php
/*
Create a function that takes an array of words and a character as parameters. 
The function should return `true` if all the words in the array contain the character passed 
as the second parameter.
For example:
Given `["hola", "Php", "Html"]`, it will return `true` if we check for "h", but `false` if we check for "l".
*/ 

$randomWords = ["hola", "Php", "Html"];
$letter = "h";


function showAll(array $randomWords, String $letter): bool {

    $counter = 0;
    foreach($randomWords as $word){

        if(str_contains(strtolower($word), strtolower($letter))){
            $counter++;
        }
    }

    if(count($randomWords) == $counter){
        $commonLetter = true;
    }else {
        $commonLetter = false;
    }

    return $commonLetter;
}

var_dump(showAll($randomWords, $letter));
