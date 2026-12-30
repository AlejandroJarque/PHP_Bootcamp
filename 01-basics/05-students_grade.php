<?php
/*
Write a function to determine a student's grade based on their score.
Conditions:
If the score is 60% or higher, the grade should be First Division.
If the score is between 45% and 59%, the grade should be Second Division.
If the score is between 33% and 44%, the grade should be Third Division.
If the score is less than 33%, the student fails.
*/ 

function gradeBaseOnScore(float $score): void{
    if($score >= 60){
        echo "First Division";
    }elseif($score <= 59 && $score >= 45){
        echo "Second Division";
    }elseif($score <= 44 && $score >= 33){
        echo "Third Division";
    }else {
        echo "Fails";
    }
}

 gradeBaseOnScore(70);