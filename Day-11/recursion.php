<?php

    // Factorial Programme :

    echo "<h2>Factorial :</h2>";
    function factorial(int $num){
        if($num == 0) return 1;
        while ($num >= 1) {
            return $num * factorial($num - 1);
        }
    }
    $fnum = 5;
    echo "Factorial of $fnum : ".factorial($fnum)."<br>";
    
    // Fibonacci Programme :

    echo "<h2>Fibonacci :</h2>";
    function fibonacii(int $num){
        if($num == 0) return 0;

        if($num == 1) return 1;

        return fibonacii($num - 1) + fibonacii($num - 2);
    }

    $val = 10;
    for($i = 0; $i <= $val; $i++){
        echo fibonacii($i)." ";
    }
    

    // Sum of natural numbers Programme :

    echo "<h2>Sum Of first N natural numbers :</h2>";
    function sumN(int $num){
        while ($num >= 1) {
            return $num + sumN($num - 1);
        }
    }
    $n_num = 100;
    echo "Sum of first $n_num natural numbers: ".sumN($n_num)."<br>";


    // Reverse a string :

    echo "<h2>Reverse a string</h2>";


    function reverseString(string $str){
        if (strlen($str) <= 1) {
            return $str;
        }

        return reverseString(substr($str, 1)) . $str[0];
    }

    echo reverseString("hello");


?>

