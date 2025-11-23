<?php
// Q2. Write a PHP program that asks for a password and keeps asking until the correct password is entered (use a do...while loop).
         
$pass = "abc@gmail.com";

do {
    $inp = readline("Enter password: ");
    

    if ($inp === $pass) {
        echo "Let's go\n";
    } else {
        echo "Try again\n";
    }
} while ($inp !== $pass);
?>