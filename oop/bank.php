<?php

class BankAccount {

    public $owner;       
    protected $balance;  
    private $pin;   

    public function __construct($o, $b, $p) {
        $this->owner = $o;
        $this->balance = $b;
        $this->pin = $p;
    }
}

$acc = new BankAccount("Ram", 8000000, 3333);
echo $acc->owner;
echo $acc->balance;
echo $acc->pin;

?>
