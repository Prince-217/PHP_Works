<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <form action="" method="post" class="border-2 w-fit p-2 m-3 rounded-xl mx-auto">
        <label for="checkNumber">Enter any number :- </label><br>
        <input type="number" name="checkNumber" class="border rounded-full focus:outline-none px-2 text-md">
        <button type="submit" name="num_submit" class="px-2 py-1 rounded-full bg-green-300">Submit</button>
        <?php
            $ans = 0;
            if(isset($_POST['num_submit'])){
                $ans = !empty($_POST['checkNumber']) ? $_POST['checkNumber'] : 0;
            }
            if($ans > 0){
                echo ($ans % 2 == 0) ? "<p class='font-semibold my-2'>The number $ans is POSITIVE and EVEN</p>" : "<p class='my-2 font-semibold'>The number $ans is POSITIVE and ODD</p>";
            }
            else if($ans < 0) {
                echo ($ans % 2 == 0) ? "<p class='font-semibold my-2'>The number $ans is NEGATIVE and EVEN</p>" : "<p class='font-semibold my-2'>The number $ans is NEGATIVE and ODD</p>";
            }
            else {
                echo "<p  class='font-semibold'>The number is 0</p>";
            }
        ?>
    </form>
</body>
</html>