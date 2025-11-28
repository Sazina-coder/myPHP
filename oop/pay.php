<?php

interface Payment{
    public function pay($amount);
}
class esewa implements Payment{
    public function pay($amount){
        echo "Paid Rs:".$amount."using esewa <br>";
    }

}

class khalti implements Payment{
    public function pay($amount){
        echo "Paid Rs:".$amount."using khalti <br>";
    }

}

$obj=new esewa();
$obj->pay(2000);

$obj2=new khalti();
$obj2->pay(20000);
?>