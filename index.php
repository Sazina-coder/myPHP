<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>



    <!-- <a href="practise.php">I'm new here!</a> -->
     <?php
     echo "Yo Sup gng?";
   
     $name ="Saz";
        $age = 19;

     function hello(){
     }




     $boolean = TRUE;
     

     $array = array("sazina","matina");

     
     
     echo "I'm $name and I'm $age years old.";

   //   var_dump($object);
      var_dump($array);
   

//       class Car {
//   public $color;
//   public $model;
//   public function __construct($color, $model) {
//     $this->color = $color;
//     $this->model = $model;
//   }
//   public function message() {
//     return "My car is a " . $this->color . " " . $this->model . "!";
//   }
// }





   // $x= "i am manish's son ";
   // echo($x);

// $myCar = new Car("red", "Volvo");
// $myCar2 = new Car("green","suzuki");

// echo($myCar2.message());


// $x ="432";
// $y = (int) $x;
// var_dump($x);



//strings: 
//it provides whole length(character)
// echo strlen("Hello world!");


//number of words(count)
// echo str_word_count("Hello world asdf asdf !");

//find the position(index)
// echo strpos("Hello world!", "Hello");


//explode
$x = "Hello World!";
// $x = explode("o", $x);



//Use the print_r() function to display the result:
// print_r($x);




$x = "Hello World!";
echo substr($x, 6,2);


$x = "Hello World!";
echo substr($x, -5, -2);

// $x = "Hello World!";
// echo strtoupper($x);
// echo strtolower($x);

// $x = "Hello World!";
// echo str_replace("World", "Dolly", $x);



// $x = " Hello World! ";
// echo trim($x);


//type casting
//  -> changing existing data type to choosen data type


// $myCar.;
// var_dump($myCar);


   //   var_dump($name);
     
     //datatype

   /*
   string
   boolean
   number
   array
   null
   decimal(float)



   */

   //   echo "Operators";
   //   $a=6;
   //   $b=14;
   //   echo $a + $b;
   //   $age= 12;
   //   if($age>=18){
   //      echo "An adult <br>";
   //   }
   //   else{
   //      echo "Not an adult <br>";
   //   }
   //   for($i=0;$i<=8;$i++){
   //      echo "Count no.$i <br>";
   //   }
   //      function greet($brand){
   //          echo "Choose $brand For Every Fit!";
   //      }
   //      greet("ForTheFit");
        
       #comment
       //comment
       /*comment*/ 
     ?>
</body>
</html>