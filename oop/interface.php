<?php
interface Animal {
  public function makeSound();
  public function height();
  public function weight();
}

class Cat implements Animal {
  public function makeSound() {
    echo "Meow";
  }
  public function height(){

  }
}
class dog implements Animal{
    
}

$animal = new Cat();
$animal->makeSound();
?>