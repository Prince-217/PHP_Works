<?php
    // 1.

    echo "<h2>Student details :- </h2>";
    
    $student = array("Name" => "Prince", "Age" => 19, "City" => "Surat");
    
    echo "Name : ".$student["Name"]."<br>";
    echo "Age : ".$student["Age"]."<br>";
    echo "City : ".$student["City"]."<br>";
    
    
    // 2. 
    
    echo "<h2>Marks details :- </h2>";

    $marks = array("maths" => 98, "english" => 95, "science" => 89, "gujarati" => 80);

    echo "Maths marks is : ".$marks["maths"];


    // 3.

    $employee = array("Prince" => "100000", "Rahul" => 30000, "Gandhi" => 10000, "Modi" => 15000);

    // 4.

    echo "<h2>Countries & Capitals</h2>";

    $country = array("India" => "New Delhi", "Japan" => "Tokyo", "France" => "Paris", "Brazil" => "Brasilia", "United States" => "Washington D.C", "Egypt" => "Cairo", "Australia" => "Canberra");

    foreach($country as $k => $v) {
        echo $k." : ".$v."<br>";
    }

    // 5.

    echo "<h2>Product names :</h2>";
    
    $products = array("Maggie" => 20, "Surf Excel" => 7, "Dettol" => 40, "Parachute" => 12, "Tata salt" => 10);
    
    foreach ($products as $key => $value) {
        echo "$key, ";
    }
    

    // 6.

    echo "<h2>Fruits & quantity :</h2>";

    $fruits = array("Apple" => 10, "Banana" => 30, "Watermelon" => 6, "Orange" => 30, "Strawberry" => 10, "Guava" => 20);
    
    foreach ($fruits as $key => $value) {
        echo "$key => $value<br>";
    }
    
    echo "<br>Updated fruits: <br>"; 
    $fruits["Banana"] = 20;

    foreach ($fruits as $key => $value) {
        echo "$key => $value<br>";
    }


    // 7.

    echo "<h2>Highest Grade :- </h2>";
    $ary_2 = array("Prince" => 88, "Ajit" => 78, "Rahul" => 80, "Dinesh" => 75, "Kartik" => 63, "Danish" => 87, "Yash" => 98, "Kiran" => 56);
    echo "<pre>";
    print_r($ary_2);
    echo "</pre>";
    $max = 0;
    $max_name = "";
    foreach ($ary_2 as $k => $v) { 
        if($v > $max) {
            $max = $v;
            $max_name = $k;
        }
    }

    echo "<br>$max_name has highest grade : $max%";


    // 8.

    echo "<h2>Mobiles and prices ;- </h2>";
    $mobile = array("Redmi note 12 5g" => 13000, "Samsung s25 ultra" => 70000, "Vivo y3s" => 14000);
    echo "<pre>";
    print_r($mobile);
    echo "</pre>";
    echo "Total mobiles : ".count($mobile);


    // 9.

    echo "<h2>Users and roles :- </h2>";
    $employees = array("Manan" => "CEO", "Prakash" => "CFO", "Dinesh" => "Marketing Manager", "Kartik" => "Software Developer", "Abhay" => "Sales executive");
    echo "Employees :- <br>";
    echo "<pre>";
    print_r($employees);
    echo "</pre>";
?>