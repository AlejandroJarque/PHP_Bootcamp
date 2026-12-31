<?php
/*
Imagine that you are programming part of the logic for a game's score ranking system. 
In this program, we need to input 3 different scores (scores range from 0 to 9999). 
Based on these scores, we need to determine:
Their sum
Their average
The ranking: "Beginner" for scores below 4000, "Intermediate" for scores below 8000, and "Professional" for the rest.
*/ 

$firstScore = 1000;
$secondScore = 3000;
$thirdScore = 5000;

function sumScore(int $firstScore, int $secondScore, int $thirdScore): int{

    if($firstScore < 0){
        $firstScore = 0;
    }elseif($firstScore > 9999){
        $firstScore = 9999;
    }

    if($secondScore < 0){
        $secondScore = 0;
    }elseif($secondScore > 9999){
        $secondScore = 9999;
    }

    if($thirdScore < 0){
        $thirdScore = 0;
    }elseif($thirdScore > 9999){
        $thirdScore = 9999;
    }

    return $firstScore + $secondScore + $thirdScore;
}

function averageScore(int $firstScore, int $secondScore, int $thirdScore): float{

    return sumScore($firstScore, $secondScore, $thirdScore) / 3;
}

function clasification(int $firstScore, int $secondScore, int $thirdScore): String {

        if(averageScore($firstScore, $secondScore, $thirdScore) < 4000) {
            return "Beginner";
        }elseif(averageScore($firstScore, $secondScore, $thirdScore) < 8000) {
            return "Intermediate";
        }else {
            return "Professional";
        }
}

function showResults(int $firstScore, int $secondScore, int $thirdScore): void {

    echo "The sum of the score is ".sumScore($firstScore, $secondScore, $thirdScore).PHP_EOL;
    echo "The average of the score is ".averageScore($firstScore, $secondScore, $thirdScore).PHP_EOL;
    echo "The participant is ". clasification($firstScore, $secondScore, $thirdScore).PHP_EOL;
}

showResults($firstScore, $secondScore, $thirdScore);

