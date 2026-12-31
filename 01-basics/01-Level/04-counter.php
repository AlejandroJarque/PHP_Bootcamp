<?php
/*
Write a program that implements a function that counts up to a specified number. 
If no number is provided, it should default to 10. Additionally, the function must include a 
second parameter that specifies the counting increment (e.g., by 1s, by 2s, etc.). 
The counting process must be displayed on the screen, step by step.
*/ 

function countTo (int $a, int $b = 10): void{

    if($a <= 0) {
        $a = 1;
        echo "with 0 or less the loop wouldn't end, so we convert to 1\n";
    }

    for($i = $a; $i <= $b; $i+=$a){
        echo $i."\n";
    }
}

countTo(2);