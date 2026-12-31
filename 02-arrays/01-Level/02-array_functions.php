<?php
/*
Create a program that includes an indexed array with 6 elements, and then:
Display the size of the array on the screen.
Remove an element from the array. Ensure that the array's indices/keys are normalized 
(i.e., the indices must be reorganized so that there are no gaps between them).
Finally, display the size of the array and its contents.
*/ 

$cities = ["Barcelona", "Girona", "Lleida", "Tarragona", "Ruby", "Puigcerda"];

foreach($cities as $city) {
    echo $city." ";
}
print_r($cities);

echo PHP_EOL."In the beginning there are ".count($cities)." cities".PHP_EOL;
unset($cities[1]);
$newCities = array_values($cities);

foreach($newCities as $newCity) {
    echo $newCity. " ";
}

print_r($newCities);
echo PHP_EOL."At the end there are ".count($newCities)." cities".PHP_EOL;