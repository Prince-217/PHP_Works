<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post">
        <label for="num1">Enter Number 1 : </label>
        <input type="number" name="num1"><br>
        <label for="num2">Enter Number 2 : </label>
        <input type="number" name="num2"><br>
        <label for="num3">Enter Number 3 : </label>
        <input type="number" name="num3"><br>
        <button type="submit" name="submit">Submit</button>
    </form>

</body>

</html>
<?php
if (isset($_POST['submit'])) {
    $x = !empty($_POST['num1']) ? $_POST['num1'] : 0;
    $y = !empty($_POST['num2']) ? $_POST['num2'] : 0;
    $z = !empty($_POST['num3']) ? $_POST['num3'] : 0;

    if ($x > $y) {
        if ($x > $z) {
            echo "<p>$x is maximum</p>";
        } else {
            echo "<p>$z is maximum</p>";
        }
    } else {
        if ($y > $z) {
            echo "<p>$y is maximum</p>";
        } else {
            echo "<p>$z is maximum</p>";
        }
    }
}
?>