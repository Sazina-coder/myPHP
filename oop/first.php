<?php

class calculator{
    
    //properties  -> variable 
    public $a;
   private $b;


    //constructor
    //special type of function which called itself automatically when the object is created 
    function __construct($a,$b) {
     $this->a = $a;
    $this->b = $b;
    } 
    //methods  -> function 
//    function set_name($a,$b){
   
//    }


//    function get_number(){
//     echo $this->a;
//     echo $this->b; 

//    }
   function sum(){
    echo $this->a + $this->b;
   }
function sub(){
     echo $this->a - $this->b;

}
function mul(){
     echo $this->a * $this->b;
}
function rem(){
    echo $this->a % $this->b;
}
function div(){
    echo $this->a / $this->b;
}

// destructor
function __destruct() {
    echo "The firstnumber is {$this->a} and the last number is {$this->b}.";
  }


  
}


 $first1 = new calculator(2,4);

//  $first1->get_number();
 $first1->sum();
 echo $first1->a;
 echo "<br>";
  $first1->sub();
  echo "<br>";
   $first1->mul();
   echo "<br>";
   $first1->rem();
   echo "<br>";
   $first1->div();
   echo "<br>";
 
//  $first2 = new calculator("sajina");
 

// $first1->set_name(4,5);


// $first1->get_number();

// $first2->set_name(6,2);
// $first2->get_number();

#remember me -> ghar ma auxa homework tehi nai 



?>


