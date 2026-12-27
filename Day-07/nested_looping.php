<?php
    
    // Patterns - 1;

    echo "<h2>Pattern - 1</h2><br>";
    
    for ($i=1; $i <= 4; $i++) { 
        for ($j=1; $j <= 4; $j++) { 
            echo "* ";
        }
        echo "<br>";
    }

    echo "<br><br>";

    echo "<h2>Pattern - 2</h2><br>";

    for ($i=1; $i <= 4; $i++) { 
        for ($j=1; $j <= $i; $j++) { 
            echo "* ";
        }
        echo "<br>";
    }

    echo "<br><br>";

    echo "<h2>Pattern - 3</h2><br>";

    for ($i=4; $i >= 1; $i--) { 
        for ($j=$i; $j >= 1; $j--) { 
            echo "* ";
        }
        echo "<br>";
    }


    echo "<br><br>";

    echo "<h2>Pattern - 4</h2><br>";

    for ($i=1; $i <= 4; $i++) { 
        for ($j=1; $j <= $i; $j++) { 
            echo "$j ";
        }
        echo "<br>";
    }


    echo "<br><br>";

    echo "<h2>Pattern - 5</h2><br>";

    for ($i=1; $i <= 4; $i++) { 
        $ascii = 65;
        for ($j=1; $j <= $i; $j++) { 
            echo chr($ascii)." ";
            $ascii++;
        }
        echo "<br>";
    }
    
    echo "<br><br>";

    echo "<h2>Pattern - 6</h2><br>";

    for ($i=1; $i <= 5; $i++) { 
        $k = $i;
        for ($j=1; $j <= 5; $j++) { 
            echo $k * $j." ";
        }
        $k++;
        echo "<br>";
    }

    echo "<br><br>";

    echo "<h2>Pattern - 7</h2><br>";

    for ($i=1; $i <= 4; $i++) {
        for($j = 1; $j <= 4; $j++){
            if($i == 2 || $i == 3) {
                if($j % 2 == 0) {
                    echo "&nbsp &nbsp";
                }
                else {
                    echo "* ";
                }
            }
            else {
                echo "* ";
            }
        }
        echo "<br>";
    }


    echo "<br><br>";

    echo "<h2>Pattern - 8</h2><br>";

    $n = 1;

    for ($i=1; $i <= 4; $i++) { 
        for ($j=1; $j <= $i; $j++) { 
            echo "$n ";
            $n++;
        }
        echo "<br>";
    }

    echo "<br><br>";

    echo "<h2>Pattern - 9</h2><br>";

    for ($i=1; $i <= 4; $i++) {
        for ($k=4; $k > $i ; $k--) { 
            echo "&nbsp &nbsp";
        }
        for ($j=1; $j <= $i; $j++) { 
            echo "* &nbsp&nbsp&nbsp";
        }
        echo "<br>";
    }

    echo "<br><br>";

    echo "<h2>Pattern - 10</h2><br>";

    for ($i = 1; $i <= 3; $i++) { 
        for ($j = 1; $j <= 3; $j++) { 
            echo "$i ";
        }
        echo "<br>";
    }

?>