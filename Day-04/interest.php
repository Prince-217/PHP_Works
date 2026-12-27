<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="pr">Enter your principal amount (in ₹) : </label>
        <input type="number" name="pr" id="" value="0"><br>
        <label for="ri">Enter your rate of interest (in %) : </label>
        <input type="number" name="ri" id="" value="0"><br>
        <label for="ny">Enter number of years : </label>
        <input type="number" name="ny" id="" value="0"><br>
        <button type="submit" name="submit">Submit</button>
    </form>
    <?php 
        if(isset($_POST['submit'])) {
            $p = !empty($_POST['pr']) ? $_POST['pr'] : 0;
            $r = !empty($_POST['ri']) ? $_POST['ri'] : 0;
            $n = !empty($_POST['ny']) ? $_POST['ny'] : 0;

            $i = ($p * $r * $n) / 100;

            echo "Your interest is: ₹$i";
        }
    ?>
</body>
</html>