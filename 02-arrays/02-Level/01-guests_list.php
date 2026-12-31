<?php
/*
Imagine you have two lists of guests (represented solely by names). Create a program that returns:
The list of guests common to both lists.
The combined list of guests (with no duplicates).
The list of guests exclusive to the first list.
The list of guests exclusive to the second list.
*/

$list1 = ["Lola", "Lucia", "Marc"];
$list2 = ["Jason", "Lucia"];

$commonGhests = array_intersect($list1, $list2);
echo "Common guests: ";
foreach($commonGhests as $commonGhest){
    echo $commonGhest. " ";
}

$allGhests = array_merge($list1, $list2);
echo PHP_EOL."All guests: ";
foreach($allGhests as $allGhest){
    echo $allGhest. " ";
}

$noRepeat = array_unique($allGhests);
echo PHP_EOL."No repeat guests: ";
foreach($noRepeat as $g){
    echo $g. " ";
}

$missingList1 = array_diff($list2, $list1);
echo PHP_EOL."Missing ghests in list 1: ";
foreach($missingList1 as $missing){
    echo $missing. " ";
}