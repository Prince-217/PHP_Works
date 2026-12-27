<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Slab Rates Used:</h2>
    <ul style="list-style: circle;">
        <li>First 50 units: ₹3.50 / unit</li>
        <li>Next 100 units (51&dash;150): ₹4.00 / unit</li>
        <li>Next 100 units (151&dash;250): ₹5.20 / unit</li>
        <li>Above 250 units: ₹6.50 / unit</li>
        <li>Additional Surcharge: 20% added to the total bill</li>
    </ul>
    <form action="" method="post">
        <label for="units">Enter your total units: </label>
        <input type="number" name="units" id=""><br>
        <button type="submit" name="submit">Submit</button>
    </form>
    <?php 
        if(isset($_POST['submit'])) {
            
            $u = !empty($_POST['units']) ? $_POST['units'] : 0;
            
            echo "Your total consumed units = $u<br>";

            $bill = 0;

            if($u <= 50) {
                $bill = $u * 3.50;
            } else {
                if($u <= 150) {
                    $bill = (50 * 3.50) + (($u - 50) * 4.00);
                } else {
                    if($u <= 250) {
                        $bill = (50 * 3.50) + (100 * 4.00) + (($u - 150) * 5.2);
                    }
                    else {
                        $bill = (50 * 3.50) + (100 * 4.00) + (100 * 5.20) + (($u - 250) * 6.50);
                    }
                }
            }

            $surcharge = $bill * 0.2;

            $bill = $bill + $surcharge;

            echo "Your total bill is ₹$bill";
        }
     ?>
</body>
</html>