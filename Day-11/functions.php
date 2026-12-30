<?php
// Bank operation :-

// Create Account :-

$accounts = [];

function createAccount($name = "", $balance = 0)
{
    global $accounts;
    $accounts[$name] = $balance;
    echo "<br>$name's account created.<br>";
    echo "$name's balance : $balance$";
    return;
}

function depositBalance($name = "", $balance = 0)
{
    global $accounts;
    $accounts[$name] += $balance;
    echo "<br>$balance$ deposited to $name's account.<br>";
    echo "Your total balance: " . $accounts[$name] . "$<br>";
    return;
}

function withdrawBalance($name = "", $amount = 0)
{
    global $accounts;
    if ($accounts[$name] >= $amount) {
        $accounts[$name] -= $amount;
        echo "<br>$amount$ has been withdrawed from $name's account.<br>";
        echo "Your total balance: " . $accounts[$name] . "$<br>";
    } else {
        echo "<br>Insufficient balance in your account...!!<br>";
    }
    return;
}

function checkBalance($name = ""){
    global $accounts;
    echo "<br>$name's total balance is: ".$accounts[$name]."<br>";
    return;
}

createAccount("Alex", 20000);
depositBalance("Alex", 30000);
withdrawBalance("Alex", 10000);
checkBalance("Alex");

createAccount("Prince", 0);
depositBalance("Prince", 10000);
withdrawBalance("Prince", 5000);
checkBalance("Prince");

