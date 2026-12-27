<?php
    // 1 to 10

    for ($i = 1; $i <= 10; $i++) { 
        echo "$i ";
    }

    echo "<br><br>";
    
    // 10 to 1
    
    for ($i=10; $i >= 1 ; $i--) { 
        echo "$i ";
    }
        
    echo "<br><br>";
    
    // Even in 1 to 20
    
    for($i=1; $i <= 20; $i++) {
        if($i % 2 == 0) echo "$i ";
    }
    
    echo "<br><br>";

    // Odd in 1 to 20

    for($i=1; $i <= 20; $i++) {
        if($i % 2 !== 0) echo "$i ";
    }

    echo "<br><br>";

    // Multiplication table of 5

    for($i = 1; $i <= 10; $i++) {
        echo "5 x ",$i," = ",$i*5,"<br>"; 
    }

    echo "<br><br>";

    // Sum of 1 to 10

    $sum = 0;
    for($i = 1; $i <= 10; $i++){
        $sum += $i;
    }
    echo "Sum of 1 to 10 is $sum";

    echo "<br><br>";

    // Square of 1 to 10
    echo "Square of numbers :- <br>";
    for ($i=1; $i <= 10; $i++) { 
        echo "$i => ",$i*$i,"<br>";
    }

    echo "<br><br>";
    echo "Divisible by 3 from 1 to 30 :- <br>";

    for ($i=1; $i <= 30; $i++) { 
        if($i % 3 === 0) echo "$i ";
    }

    // first 10 natural numbers
    
    echo "<br><br>";

    $n = 1;

    while ($n <= 10) {
        echo "$n ";
        $n++;
    }

    echo "<br><br>";

    $n = 1;

    do {
        echo "$n ";
        $n++;
    } while ($n <= 10);
?>