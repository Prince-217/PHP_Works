<?php

    echo "<h2>Array methods :</h2>";

    // 1. Sum of array
    
    $ary = array(1, 4, 234, 335, 12, 123, 5, 234, 3, 45, 35);
    echo "Sum of array is : ".array_sum($ary);
    
    // Max and min of array

    echo "<br>";
    echo "<br>";

    echo "Maximum in array: ".max($ary)."<br>Minimum in array: ".min($ary);

    // Reverse array

    echo "<br>";
    echo "<br>";
    $rev_ary = array_reverse($ary);
    echo "Reversed array : ";
    print_r($rev_ary);
    
    // Sorted array
    
    echo "<br>";
    echo "<br>";
    echo "Ascending Sorted array : ";
    sort($ary);
    print_r($ary);
    
    
    // Reversed Sorted array
    
    echo "<br>";
    echo "<br>";
    echo "Descending Sorted array : ";
    rsort($ary);
    print_r($ary);


    // Unique array

    echo "<br>";
    echo "<br>";
    echo "Unique array : ";
    $ary_unique = array_unique($ary, SORT_NUMERIC);
    print_r($ary_unique);


    // Merge arrays

    echo "<br>";
    echo "<br>";
    $ary2 = array("Apple", "Banana", "Grapes", "Orange", "Strawberry");
    echo "Merged array : ";
    print_r(array_merge($ary, $ary2));
    
    
    // Search element
    
    echo "<br>";
    echo "<br>";
    if(in_array("Grapes", $ary2)) echo "Yes grapes is in array.<br>";
    if(!in_array("Watermelon", $ary2)) echo "No, watermelon is not in array.";


    // Count frequency of an element

    echo "<br>";
    echo "<br>";
    echo "The frequency of elements: ";
    print_r(array_count_values($ary));


    // Keys and values

    echo "<br>";
    echo "<br>";
    echo "Keys of array : ";
    print_r(array_keys($ary));
    echo "<br>";
    echo "Values of array : ";
    print_r(array_values($ary));


    echo "<h2>String methods :</h2>";

    echo "<br>";
    
    $str = "Hello world";
    $rev_str = strrev($str);
    echo "Reversed string: $rev_str";
    
    echo "<br>";
    echo "<br>";
    echo "Is this string paindrome : ";
    if($str == $rev_str) {
        echo "Yes this string is palindrome.";
    }else {
        echo "No it's not palindrome.";
    }

    echo "<br>";
    echo "<br>";
    echo "The length of string is : ".strlen($str);
    
    
    echo "<br>";
    echo "<br>";
    echo "String in uppercase : ".strtoupper($str);
    echo "<br>";
    echo "String in lowercase : ".strtolower($str);
    
    
    echo "<br>";
    echo "<br>";
    echo "Replaced string : ".str_replace("world", "Prince", $str);
    
    
    echo "<br>";
    echo "<br>";
    echo "Position of world in string : ".strpos($str, "world");
    
    echo "<br>";
    echo "<br>";
    $str2 = "             Hello World...!!            ";
    echo "Trimmed String :- ".trim($str2);
    
    
    $str_to_ary = explode(" " , $str);
    echo "<br><br>Array of string :- <br>";
    print_r($str_to_ary);
?>