<?php

// =======================
// Question 1
// =======================
//1. Create a PHP function named processNumbers that accepts an array and a callback function
//2. Use an arrow function as your callback when testing the function
//3. Print the resulting array after applying the callback
function processNumbers(array $numbers, callable $callback)
{
    $result = [];
    foreach ($numbers as $number) {
        $result[] = $callback($number);
    }
        print_r($result);
        
}
processNumbers([1, 2, 3, 4], fn($n) => $n * 2);

// =======================
// Question 2
// =======================
//Your task is to create a PHP function that demonstrates the use of multiple array functions.
function arrayOperationsPractice(array $numbers)
{
// Array to collect results
    $summary = [];

    //Count  
    $summary['count'] = count($numbers);

    //Array_reverse 
    $numbers = array_reverse($numbers);
    $summary['reversed'] = $numbers;

    // Array_push
    array_push($numbers, 10);
    $summary['after_push'] = $numbers;

    //pop
    $poppedValue = array_pop($numbers);
    $summary['popped_value'] = $poppedValue;

    // إunshift
    array_unshift($numbers, 0);
    $summary['after_unshift'] = $numbers;

    //shift
    $shiftedValue = array_shift($numbers);
    $summary['shifted_value'] = $shiftedValue;

    // array_map
    $numbers = array_map(fn($n) => $n * 2, $numbers);
    $summary['after_map'] = $numbers;
    // array_filter
    $numbers = array_filter($numbers, fn($n) => $n % 2 === 0);
    $summary['after_filter'] = $numbers;

    // array_reduce
    $sum = array_reduce($numbers, fn($carry, $item) => $carry + $item, 0);
    $summary['sum'] = $sum;

   
    print_r($summary);
}
arrayOperationsPractice([1, 2, 3, 4, 5]);

?>