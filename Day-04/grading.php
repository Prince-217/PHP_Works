<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="POST">
        <label for="marks">Enter your marks (in %) : </label>
        <input type="number" name="marks"><br>
        <button type="submit" name="submit">Submit</button><br>
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $m = !empty($_POST['marks']) ? $_POST['marks'] : 0;

        if ($m >= 90) {
            echo "Your grade is A with $m% marks.";
        } else {
            if ($m >= 80) {
                echo "Your grade is B with $m% marks.";
            } else {
                if($m >= 70) {
                    echo "Your grade is C with $m% marks.";
                } else {
                    if($m >= 50) {
                        echo "Your grade is D with $m% marks.";
                    } else {
                        if ($m >= 40) {
                            echo "Your grade is E with $m% marks.";
                        } else {
                            echo "You are Failed, Need improvement.";
                        }
                    }
                }
            }
        }
    }

    ?>
</body>

</html>