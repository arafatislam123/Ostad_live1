<?php

function getEvenLengthStrings($inputArray) {
    $result = [];

    foreach ($inputArray as $str) {
       
        $trimmed = trim($str);

      
        if (strlen($trimmed) % 2 == 0) {
            $result[] = $str; 
        }
    }

    return $result;
}


$input = ["apple", "banana", "kiwi", "mango", "tea"];
$output = getEvenLengthStrings($input);


print_r($output);
?>
