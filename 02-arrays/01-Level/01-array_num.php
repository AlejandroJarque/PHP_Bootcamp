<?php
/*
Create an array, add 5 integers to it, and then display them on the screen one by one.
*/ 

$numbers = [];
$numbers[] = 1;
$numbers[] = 2;
$numbers[] = 3;
$numbers[] = 4;
$numbers[] = 5;

foreach ($numbers as $number) {
    echo $number . " ";
}