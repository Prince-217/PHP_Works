<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <h1 class="text-center mb-5 bg-blue-400 text-white text-2xl font-semibold py-2">PHP Task</h1>

    <div class="container grid grid-cols-3 gap-x-2 gap-y-20 mx-auto">
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Addition :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="sum_a" placeholder="Enter 1st value" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <input type="text" name="sum_b" placeholder="Enter 2nd value" class="bg-white px-2 py-1 my-2 rounded-full focus:outline-none">
                <button type="submit" name="sum_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['sum_submit'])){
                    $a = !empty($_POST['sum_a']) ? $_POST['sum_a'] : 0;
                    $b = !empty($_POST['sum_b']) ? $_POST['sum_b'] : 0;
                    $sum_ans = $a + $b;
                    echo "<span class='font-bold'>The Addition of $a and $b is $sum_ans</span>";
                };
            ?>
        </div>
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Multiplication :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="mul_a" placeholder="Enter 1st value" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <input type="text" name="mul_b" placeholder="Enter 2nd value" class="bg-white px-2 py-1 my-2 rounded-full focus:outline-none">
                <button type="submit" name="mul_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['mul_submit'])){
                    $a = !empty($_POST['mul_a']) ? $_POST['mul_a'] : 0;
                    $b = !empty($_POST['mul_b']) ? $_POST['mul_b'] : 0;
                    $mul_ans = $a + $b;
                    echo "<span class='font-bold'>The Multiplication of $a and $b is $mul_ans</span>";
                };
            ?>
        </div>
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Division :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="div_a" placeholder="Enter 1st value" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <input type="text" name="div_b" placeholder="Enter 2nd value" class="bg-white px-2 py-1 my-2 rounded-full focus:outline-none">
                <button type="submit" name="div_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['div_submit'])){
                    $a = !empty($_POST['div_a']) ? $_POST['div_a'] : 0;
                    $b = !empty($_POST['div_b']) ? $_POST['div_b'] : 0;
                    $div_ans = $a / $b;
                    echo "<span class='font-bold'>$a Divided by $b is $div_ans</span>";
                };
            ?>
        </div>
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Area of circle :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="rad" placeholder="Enter radius of circle" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <button type="submit" name="cir_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['cir_submit'])){
                    $a = !empty($_POST['rad']) ? $_POST['rad'] : 0;
                    $cir_submit = 3.14 * $a * $a;
                    echo "<span class='font-bold'>The area of circle is $cir_submit</span>";
                };
            ?>
        </div>
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Area of rectangle :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="h" placeholder="Enter rectangle's height" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <input type="text" name="w" placeholder="Enter rectangle's width" class="bg-white px-2 py-1 my-2 rounded-full focus:outline-none">
                <button type="submit" name="rec_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['rec_submit'])){
                    $a = !empty($_POST['h']) ? $_POST['h'] : 0;
                    $b = !empty($_POST['w']) ? $_POST['w'] : 0;
                    $sum_ans = $a * $b;
                    echo "<span class='font-bold'>The Area of rectangle is $sum_ans</span>";
                };
            ?>
        </div>
        <div class="bg-blue-200 w-fit p-2 mx-auto">
            <h2 class="text-center font-bold text-2xl">Area of Triangle :-</h2>
            <br>
            <form action="" method="post" class="flex justify-center flex-col">
                <input type="text" name="base" placeholder="Enter base of triangle" class="bg-white px-2 py-1 my-1 rounded-full focus:outline-none">
                <input type="text" name="height" placeholder="Enter height of triangle" class="bg-white px-2 py-1 my-2 rounded-full focus:outline-none">
                <button type="submit" name="tri_submit" class="bg-green-400 px-2 py-1 my-3 rounded-full">Submit</button>
            </form>
    
            <?php
                if(isset($_POST['tri_submit'])){
                    $a = !empty($_POST['base']) ? $_POST['base'] : 0;
                    $b = !empty($_POST['height']) ? $_POST['height'] : 0;
                    $sum_ans = ($a * $b) / 2;
                    echo "<span class='font-bold'>The Area of Triangle is $sum_ans</span>";
                };
            ?>
        </div>
        
        
    </div>


    <!-- <h2>Subtraction :-</h2>
    <form action="post">
        <input type="text" placeholder="Enter 1st value">
        <input type="text" placeholder="Enter 2nd value">
        <button type="sub_submit">Submit</button>
    </form> -->
</body>

</html>