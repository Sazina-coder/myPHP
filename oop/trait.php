<?php
trait message1 {
public function msg1() {
    echo "OOP is fun! ";
  }
}

class Welcome {
  use message1;
}
class bye{
    use message1;
}

$obj = new Welcome();
$obj->msg1();

$obj1= new bye();
$obj1->msg1();
?>