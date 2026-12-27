<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="num1">Enter first number: </label>
        <input type="number" name="num1" id=""><br>
        <label for="num2">Enter second number: </label>
        <input type="number" name="num2" id=""><br>
        <label for="opt">Select options: </label>
        <select name="opt" id="">
            <option value="">--Select Option--</option>
            <option value="+">Addition</option>
            <option value="-">Subtraction</option>
            <option value="*">Multiplication</option>
            <option value="/">Division</option>
        </select><br>
        <button type="submit" name="submit">Submit</button><br><br>
    </form>
    <?php
        if(isset($_POST['submit'])) {
            $n1 = !empty($_POST['num1']) ? $_POST['num1'] : 0;
            $n2 = !empty($_POST['num2']) ? $_POST['num2'] : 0;
            $c = !empty($_POST['opt']) ? $_POST['opt'] : "o";

            if($c === "+") {
                echo "Addition of $n1 and $n2 = ".$n1+$n2;
            }
            else if($c === "-") {
                echo "Subtraction of $n1 and $n2 = ".$n1-$n2;
            }
            else if($c === "*") {
                echo "Multiplication of $n1 and $n2 = ".$n1*$n2;
            }
            else if($c === "/") {
                echo "$n1 Divided by $n2 = ".$n1/$n2;
            }
            else {
                echo "Please select any choice...!!";
            }
        }
    ?>
</body>
</html>