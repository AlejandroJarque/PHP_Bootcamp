<?php
/*
Create an associative array that represents information about yourself. 
Specifically, it must include:
name
age
email
favorite food
*/ 

$myself = [
    "name" => "Alejandro",
    "age" => 30,
    "email" => "example@gamil.com",
    "favorite food" => "Burger"
];

foreach ($myself as $key => $value) {
    echo $key . ": " . $value . PHP_EOL;
}