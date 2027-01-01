<?php
/*
Create a program that lists the grades of students in a class. To do this, you should use 
an associative array where the key is each student's name. Each student will have 5 grades 
(on a scale of 0 to 10).
Additionally, create a function that, given the grades of all the students, displays both 
the average grade for each individual student and the average grade for the entire class.
*/ 

$students = [
    "Andreu" => [10, 3, 9, 5, 5],
    "Marcos" => [8, 9, 7, 6, 6],
    "Sara" => [7, 10, 6, 7, 7],
    "Raul" => [6, 9, 7, 4, 5],
    "Fernando" => [8, 4, 10, 3, 10]
];

foreach($students as $student => $qualifications){
    echo $student. " ";
    foreach($qualifications as $qualification){
        echo $qualification." ";
    }
    echo PHP_EOL;
}

function estudentsAverage(array $students): void {

    $studentAverage = 0;
    $sumAverage = 0;
    $counter = 0;

    foreach($students as $student){
        $counter++;
    }

    foreach($students as $student => $qualifications){
        $studentAverage = array_sum($qualifications) / count($qualifications);
        echo $student." ".$studentAverage.PHP_EOL;
        $sumAverage += $studentAverage;
    }
    
    echo "The average of the class is: ".$sumAverage / $counter;
}

estudentsAverage($students);

