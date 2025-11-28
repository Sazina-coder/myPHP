<?php
class Person{
    function greet(){
        echo "greettttt";
    }
}


class Student extends Person{
    function roll(){
        echo "Roll:2";
    }
}

$kid=new Student();
$kid->greet();

?>