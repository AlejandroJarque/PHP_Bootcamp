<?php
/*
Charlie bit my finger! Charlie will bite your finger exactly 50% of the time.
Write the function `isBitten()` that returns `TRUE` with a 50% probability and `FALSE` otherwise.
*/ 

function isBitten(): bool{

    $coin = rand(1, 6);

    if($coin <= 3) {
        return false;
    } else {
        return true;
    }
}

var_dump(isBitten());