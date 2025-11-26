<?php
class Animal{
    function made_sound(){
        echo "sound";
    }
}
class Dog extends Animal{
    
  function made_sound(){
 echo "bark";
}  
}
$Animal = new Dog();
$Animal->made_sound();

?>