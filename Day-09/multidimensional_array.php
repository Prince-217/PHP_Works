<?php 
    // 1. Student records

    echo "<h2>1. Student records</h2>";

    $students = array(array("Name" => "Rahul", "Age" => 20, "City" => "Delhi"), array("Name" => "Priya", "Age" => 21, "City" => "Mumbai"), array("Name" => "David", "Age" => 22, "City" => "Mumbai"));

    echo "Student   |   Age  |  City <br><br>";

    foreach($students as $k => $v) {
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    
    
    // 2. Subject Marks 

    echo "<h2>2. Subject marks</h2>";

    $students = array("Rahul" => array("Maths" => 95, "English" => 78, "Science" => 89), "Priya" => array("Maths" => 75, "English" => 88, "Science" => 97), "David" => array("Maths" => 95, "English" => 95, "Science" => 95));


    foreach($students as $k => $v) {
        echo "<h4>$k</h4>";
        foreach ($v as $key => $value) {
            echo "$key : $value <br>";
        }
    }
    
    
    // 3. Employee details 

    echo "<h2>3. Employee details</h2>";

    $employee = array(array("id" => "101", "name" => "Dishant", "salary" => 20000), array("id" => "102", "name" => "Karan", "salary" => 30000), array("id" => "103", "name" => "Aakash", "salary" => 40000));

    echo "ID   |   Name  |  Salary <br><br>";


    foreach($employee as $k => $v) {
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    
    
    // 4. Product details 

    echo "<h2>4. Product details</h2>";

    $products = array(array("name" => "Glass", "price" => "10$", "quantity" => 10), array("name" => "Shoes", "price" => "20$", "quantity" => 30), array("name" => "Purse", "price" => "8$", "quantity" => 40));

    echo "Name   |   Price  |  Quantity <br><br>";


    foreach($products as $k => $v) {
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }
    
    
    // 5. City Temperature 

    echo "<h2>5. City-Temperature</h2>";

    $city_temp = array("Delhi" => array("Day" => "33°C", "Night" => "26°C"), "Surat" => array("Day" => "38°C", "Night" => "28°C"), "Mumbai" => array("Day" => "36°C", "Night" => "27°C"));

    echo "City   |   Day Temperature  |  Night Temperature <br><br>";


    foreach($city_temp as $k => $v) {
        echo "$k&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }

    // 6. Matrix

    echo "<h2>6. Matrix Addition</h2>";

    $m1 = array((array(2, 1, 5)), array(4, 7, 1), array(3, 5, 8));

    echo "Matrix:<br><br>";
    $m1_sum = 0;
    foreach ($m1 as $k => $v) {
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;";
            $m1_sum += $value;
        }
        echo "<br>";
    }
    echo "<br>Total sum : $m1_sum";


    // 7. Attendance sheet 

    echo "<h2>7. Attendance sheet</h2>";

    $attendance = array("Rahul" => array("P", "P", "P", "A", "P"), "Priya" => array("A", "P", "A", "A", "P"), "Aditya" => array("P", "P", "P", "P", "A"));


    foreach($attendance as $k => $v) {
        $count = 0;
        echo "$k : &nbsp;&nbsp;&nbsp;&nbsp;";
        foreach ($v as $key => $value) {
            echo "$value ";
            if($value == "P") $count++;
        }
        echo "&nbsp;&nbsp;&nbsp;&nbsp; : $count / 5 <br>";
    }


    // 8. Matrix

    echo "<h2>8. 3x3 Matrix </h2>";

    $m1 = array((array(2, 1, 5)), array(4, 7, 1), array(3, 5, 8));

    echo "Matrix:<br><br>";
    foreach ($m1 as $k => $v) {
        foreach ($v as $key => $value) {
            echo "$value&nbsp;&nbsp;&nbsp;&nbsp;";
        }
        echo "<br>";
    }


    // 9. Highest Marks 

    echo "<h2>9. Highest Marks</h2>";

    $high_marks = array("Aarav" => array(88, 82, 79, 85, 94), "Diya" => array(92, 90, 86, 91, 95), "Rohan" => array(74, 68, 72, 78, 81));

    $highest = 0;
    $name = "";
    foreach($high_marks as $k => $v) {
        $total = 0;
        echo "$k : &nbsp;&nbsp;&nbsp;&nbsp;";
        foreach ($v as $key => $value) {
            echo "$value &nbsp;&nbsp;";
            $total += $value;
        }
        echo "&nbsp;&nbsp;&nbsp;&nbsp; : $total / 500 <br>";
        if($total > $highest) {
            $highest = $total;
            $name = $k;
        }
    }

    echo "<br>$name Has Highest Marks : $highest";


    // 10. Restaurant Menu

    echo "<h2>10. Restaurant Menu :- </h2>";

    $resturants = array("Spice Route Kitchen" => array("Paneer Butter Masala" => 260, "Garlic Naan" => 60, "Jeera Rice" => 150), "Urban Tandoor Grill" => array("Chicken Tikka Bowl" => 320, "Veg Seekh Wrap" => 180, "Mint Chutney Soda" => 90), "Cafe Loaf & Brew" => array("Classic Grilled Cheese" => 170, "Peri Peri Fries" => 130, "Cold Coffee" => 160));


    foreach($resturants as $k => $v) {
        echo "<h4>$k</h4>";
        echo "Items Available :-- <br>";
        foreach ($v as $key => $value) {
            echo "$key : $value <br>";
        }
        echo "<br>";
    }

?>