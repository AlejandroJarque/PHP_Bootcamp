<?php
/*
Print "Hello, World!" to the screen using a variable. Then:
Convert all characters in the string to uppercase and print the result to the screen.
Print the size (length) of the variable to the screen.
Print the string to the screen with the characters in reverse order.
Create a new variable containing the text “Aquest és el curs de PHP” 
and print the concatenation of both strings to the screen.
*/

$text1 = "Hello, World!";
$text2 = "Aquest és el curs de PHP.";

echo $text1."\n".
     strtoupper($text1)."\n".
     strlen($text1)."\n".
     strrev($text1)."\n".
     $text1." ".$text2;