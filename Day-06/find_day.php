<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="day">Enter number of day : </label>
        <input type="number" name="day" id=""><br>
        <button type="submit" name="submit">Submit</button><br>
    </form>
    <?php
    if(isset($_POST['submit'])){
        $d = !empty($_POST['day']) ? $_POST['day'] : 0;

        switch ($d) {
            case 1:
                echo "Monday";
                break;
            case 2:
                echo "Tuesday";
                break;
            case 3:
                echo "Wednesday";
                break;
            case 4:
                echo "Thursday";
                break;
            case 5:
                echo "Friday";
                break;
            case 6:
                echo "Saturday";
                break;
            case 7:
                echo "Sunday";
                break;
            
            default:
                echo "Please enter valid day...!!";
                break;
        }
    }
    ?>
</body>
</html>