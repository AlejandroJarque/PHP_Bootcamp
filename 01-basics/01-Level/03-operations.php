<?php
/*
a) Declare two variables, X and Y, of type `int`, and two variables, N and M, of type `double`, 
and assign a value to each. Then, display the following for X and Y:
The value of each variable.
The sum.
The difference (subtraction).
The product.
The modulus (remainder).
Do the same for N and M.
And for all the variables (X, Y, N, M):
Double the value of each variable.
The sum of all the variables.
The product of all the variables.
b) Create a program that includes a function that takes two numbers as parameters, 
along with a third parameter that specifies an arithmetic operation 
(addition, subtraction, multiplication, or division of the two numbers).
Consider all possible scenarios that this program needs to handle before you build it!
*/

//a)
$x = 5;
$y = 10;
$n = 5.5;
$m = 10.5;
$sum_x_y = $x + $y;
$subtraction_x_y = $x - $y;
$product_x_y = $x * $y;
$module_x_y = $x % $y;
$sum_n_m = $n + $m;
$subtraction_n_m = $n - $m;
$product_n_m = $n * $m;
$module_n_m = fmod($n, $m);

echo "x = ".$x.PHP_EOL.
     "y = ".$y.PHP_EOL.
     "n = ".$n.PHP_EOL.
     "m = ".$m.PHP_EOL.
     "The sum of x and y is = ".$sum_x_y.PHP_EOL.
     "The substraction of x and y is = ".$subtraction_x_y.PHP_EOL.
     "The product of x and y is = ".$product_x_y.PHP_EOL.
     "The module of x and y is = ".$module_x_y.PHP_EOL.
     "The sum of n and m is = ".$sum_n_m.PHP_EOL.
     "The substraction of n and m is = ".$subtraction_n_m.PHP_EOL.
     "The product of n and m is = ".$product_n_m.PHP_EOL.
     "The module of n and m is = ".$module_n_m.PHP_EOL.
     "The double of x is = ". ($x + $x).PHP_EOL.
     "The double of y is = ". ($y + $y).PHP_EOL.
     "The double of n is = ". ($n + $n).PHP_EOL.
     "The double of m is = ". ($m + $m).PHP_EOL.
     "The sum of x, y, n and m is = ". ($x + $y + $n + $m).PHP_EOL.
     "The product of x, y, n and m is = ". ($x * $y * $n * $m).PHP_EOL;

//b)


function calculate(float $a, float $b, string $operation) {

    if($operation == "sum") {
        return $a + $b;
    }elseif($operation == "substraction") {
        return $a - $b;
    }elseif($operation == "product") {
        return $a * $b;
    }elseif($operation == "division") {
        if($b == 0) {
            return "DivisionByZeroError";
        }else {
            return $a / $b;
        }

    }else {
        echo "Invalid opertaion";
    }
    
}

echo calculate(10, 0, "division");