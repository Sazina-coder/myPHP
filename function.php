<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>function </title>
</head>
<body>
    <?php

    // $add = 1+2;
    // $subtract = 2-1; 

    //with parameter, without return value
    // function add($a,$b){
    //     echo($a+$b);
    // }
    // add(4,3);


    // add(1,2);

    // add(5,3);


    // with parameter 4, with return value
//     function subtract($a,$b){
//         return $a-$b;
//     }

//    $sub= subtract(3,2);
//    echo($sub);

    //without parameter , with return value

        // function multiply(){
        //     return 2*5;
        // }
        // $mul=multiply();
        // echo($mul);

    // without parameter, with return value
    // function add(){
    //     return 1+2;


    // }

    // $a = add();

    // echo($a);
        

    // default argument

        // function division($num,$divider=2){
        //     echo($num/$divider);
        // }

        // division(4,4);

    //     function sumUptoN($num){
    //          $i=1;
   
    // $sum=0;
    // while($i<=$num){
    //     $sum=$i+$sum;
    //     $i++;
    // }
    // echo "$sum <br> <br>";

    //     }

    //     sumUptoN(10);
    //     sumUptoN(20);
    //     sumUptoN(30);



    
    //variadic argument
    // function myFamily($lastname,...$firstname) {
    //     $txt = "";
    //     $len = count($firstname);
    //     for($i = 0; $i < $len; $i++) {
    //         $txt = $txt."Hi, $firstname[$i] $lastname.<br>";
    //     }
    //     return $txt;
    // }

    //     $a = myFamily("Doe", "Jane", "John", "Joey","manish","matina","sazina");
    //     echo $a;


//         function addNumbers(int $a, int $b) {
//   return $a + $b;
// }
// echo addNumbers(5, "5 days");

   #Function
//    Q1 (for loop)
 function numb($n){
       for($i=1; $i<=$n; $i++){
           echo $i ;
    }
   }
   numb(30);
   
   echo "<br> <br>";

   //Q2 (foor loop)
   function mul(){
    for($i=5; $i<=50; $i+=5){
        echo "$i";
    }
   }
  mul();
   echo "<br> <br>";


 //Q1(while loop )
   function show(){
    $i=2;
    while($i<=20){
        echo "$i";
        $i+=2;
    }
   }
   show();
   echo "<br> <br>";

//    Q2(while loop)
    function add($n){
        $i=1;
        $sum=0;
        while($i<=$n){
            $sum=$sum+$i;
            $i++;
        }
        echo "$sum";
    }
    add(10);
    echo "<br>";
    add(20);
    echo "<br>";
    add(30);
    echo "<br>";
    add(40);
    echo "<br><br>";

    // Q1(do while loop)
    function calc(){
        $a=1;
        do{
            echo "$a";
            $a++;
        }
        while($a<=5);
    }
    calc();
      echo "<br><br>";

    //Q2(do while loop)
    function check(){
        $pass = "xyz@gmail.com";
        do{
            $inp = "xyz@gmail.com";
             if ($inp === $pass) {
        echo "Let's go";
    } 
    else {
        echo "Try again";
    }
        }
      while ($inp !== $pass);  
    }
    check();
     echo "<br><br>";

     //Q1(foreach loop)
     function name(){
    $elements = array("Hydrogen", "Helium", "Lithium", "Berylium");
      foreach($elements as $x){
        echo "$x <br> ";
      }
     }
     name();
       echo "<br><br>";

    //Q2(do while loop)
    function int(){
        $sum=0;
       $int = array("20","30","40","50");
       foreach($int as $x){
        $sum = $x + $sum;
    }
    echo  $sum;
    }
    int();
    $array= ["hello","bye","huss"];
    echo($array[0]);

    
?>
</body>
</html>
