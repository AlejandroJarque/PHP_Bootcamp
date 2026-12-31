<?php
/*
Write a function that determines the total amount to be paid for a phone call based on the following rules:
Any call lasting less than 3 minutes costs 10 cents.
Each additional minute beyond the first 3 counts as an extra unit and costs 5 cents.
*/ 

function priceCall(int $time): float{

    $counter = 0;
    $extraTime = 0;
    if($time < 3){
        return 0.10;
    }elseif($time == 3){
        return 0.15;
    }else {
        for($i = 3; $i < $time; $i++){
            $counter++;
        }
        $extraTime = $counter * 0.05;
        return $extraTime + 0.15;
    }

}

echo priceCall(4);