<?php
/*
Define a variable of each type: integer, double, string, and boolean. 
Print them to the screen/terminal. Then, create a constant that includes your name 
and display it on the screen in a title format, or print it to the terminal.
*/

const NAME = "Alejandro Jarque";
$age = 30;
$height = 1.70;
$city = "Barcelona";
$isMale = true;

echo "Name: ". ucwords(NAME).PHP_EOL.
     "Age: ".$age.PHP_EOL.
     "Height: ".$height.PHP_EOL.
     "City: ".$city.PHP_EOL.
     "Is Male: ";
     var_dump($isMale);
