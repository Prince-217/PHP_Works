<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <label for="marks">Enter your marks (in %) :</label>
        <input type="number" name="marks" id=""><br>
        <button type="submit" name="submit">Submit</button><br>
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $m = !empty($_POST['marks']) ? $_POST['marks'] : 0;

        switch (true) {
            case ($m >= 90):
                echo "Your grade is A with $m% marks.";
                break;
            case ($m >= 80):
                echo "Your grade is B with $m% marks.";
                break;
            case ($m >= 70):
                echo "Your grade is C with $m% marks.";
                break;
            case ($m >= 60):
                echo "Your grade is D with $m% marks.";
                break;
            case ($m >= 40):
                echo "Your grade is E with $m% marks.";
                break;
            default:
                echo "You are failed...!!";
        }
    }
    ?>
</body>

</html>