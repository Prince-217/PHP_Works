<?php
    
    // 1. Print 5 student names :-
    echo "<h2>1. Print 5 student names :-</h2>";

    $ary = ["Alex", "Henry", "Smith", "Viana", "Rocky"];
    echo "<pre>";
    print_r($ary);
    echo "<br>";
    echo "</pre>";


    
    // Print 1st and last elements :- 

    echo "<h2>2. Print 1st and last elements :- </h2>";
    $ary1 = [1, 2, 3, 4, 5];
    echo "<pre>";
    print_r($ary1);
    echo "1st element : ".$ary1[0]."<br>";
    echo "Last element : ".$ary1[4];
    echo "</pre>";
    

    // Subject names :-

    echo "<h2>3. Subject names :- </h2>";
    
    $ary_sub = ["Maths", "Physics", "Chemistry", "Biology", "English"];
    
    for($i = 0; $i < count($ary_sub); $i++){
        echo $i+1 ." : ".$ary_sub[$i]."<br>";
    }


    // Even Marks :- 

    echo "<h2>4. Print marks :-</h2>";
    
    $ary_marks = [34, 45, 56, 67, 76, 88, 92, 32, 67, 78];
    echo "<pre>";
    print_r($ary_marks);
    echo "</pre>";
    echo "Even marks: ";
    for($i = 0; $i < count($ary_marks); $i++){
        if($i % 2 == 0) echo $ary_marks[$i]." ";
    }


    // Count Elements :- 

    echo "<h2>5. Count total elements :- </h2>";

    $ary_t = [1, "Prince", 4.56, 'E', "Ritesh", 45, 222, "56"];

    echo "<pre>";
    print_r($ary_t);
    var_dump($ary_t);
    echo "</pre>";

    echo "Total Elements :". count($ary_t). "<br>";
    

    // Highest Number :-

    echo "<h2>Highest Number :- </h2>";
    $ary_2 = [32, 35, 6, 35, 535, 345, 32 ,56, 76, 86, 564 , 343, 366, 54, 67, 34, 23, 76, 78, 56, 89, 99, 67, 32, 23, 546, 645, 556];
    print_r($ary_2);
    $max = 0;

    for ($i=0; $i < count($ary_2); $i++) { 
        if($ary_2[$i] > $max) $max = $ary_2[$i];
    }

    echo "<br><br>Highest number in this array is : ".$max;


?>