<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="pa">Enter your principal amount : </label>
        <input type="number" name="pa" id=""><br>
        <label for="ny">Enter the years : </label>
        <input type="number" name="ny" id=""><br>
        <button type="submit" name="submit">Submit</button><br>
    </form>
    <?php
        if(isset($_POST['submit'])){
            $a = !empty($_POST['pa']) ? $_POST['pa'] : 0;
            $t = !empty($_POST['ny']) ? $_POST['ny'] : 0;
            $rate = 0;

            if($a <= 5000) {
                $rate = 5;
            }
            else if($a > 5000 && $a <= 20000) {
                $rate = 7;
            }
            else if($a > 20000 && $a <= 50000){
                $rate = 9;
            }
            else {
                $rate = 11;
            }

            $simpleInterest = ($a * $t * $rate) / 100;
            $totalAmount = $simpleInterest + $a;

            echo "Principal Amount: ₹" . $a . "<br>";
            echo "Time Period: " . $t . " years<br>";
            echo "Applicable Interest Rate: " . $rate . "%<br>";
            echo "Simple Interest: ₹" . $simpleInterest . "<br>";
            echo "Total Amount: ₹" . $totalAmount;

        }
        


    ?>
</body>
</html>