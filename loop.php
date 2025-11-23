<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loop </title>
</head>
<body>
    <h1>we are practicing loop</h1>
    <?php
    //types of loop
    /*
    1. for loop
    2. while loop 
    3. do-while loop
    4. forEach
    

    for(initialization;condition;increment/decrememnt){
    statement

    }

        
    //initialization
    while( condition){
        statement
        increment/decrement
    }


    */
    

        
// x++;
// x+=1;
// x+=2;
    
    // break
    // continue
    // for ($x = 1; $x <= 10; $x+=2) {
    //     // if ($x == 0) continue;
        
       
    //     echo "The number is: $x <br>";
    // }


    
    // echo "yes you are here!";

    

    // $i=1;
    // while($i<=100){
    //     echo $i;
    //     $i++;

    
    // }
    

//   $i = 1;

// do {
//   echo $i;
//   $i++;
//   }
//  while ($i<1);

//  for($i=1;$i<1;$i++){
//     echo i;
//  }

// $colors = array("red", "green", "blue", "yellow","blue");

// // echo $colors[0];
// //array 
// foreach ($colors as $x) {
//   echo "$x <br>";
// }



// $members = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");

// foreach ($members as $x => $y) {
//   echo " $x <br>";
// }



//by reference 
// $colors = array("red", "green", "blue", "yellow");

// foreach ($colors as $x) {
//   if ($x == "blue") $x = "pink";
//   echo $x;
// }
// pointer , x=2
// y = &x; 

// var_dump($colors);


//  for($i=0;$i<4;$i++){
//     echo $colors[$i];
//  }'


//& address
// $colors = array("red", "green", "blue", "yellow");

// foreach ($colors as &$x) {
//   if ($x == "blue") $x = "pink";

// }

// var_dump($colors);







// 1. for loop
// Q1. Write a PHP program to print numbers from 1 to 10 using a for loop.
  
  for($i=1; $i<=10; $i++){
    echo "$i";
  }
  echo"<br><br>";


// Q2. Write a PHP program to display the multiplication table of a given number using a for loop.
   
    for($i=5; $i<=50; $i+=5){
        echo "$i";
    }
    echo "<br>";

       for($i=8; $i<=80; $i+=8){
        echo "$i";
    }
    echo "<br><br>";

//  2. while loop
// Q1. Write a PHP program to print all even numbers between 1 and 20 using a while loop.

    $a=2;
    while($a<=20){
        echo "$a";
        $a+=2;
    }
   echo "<br><br>";

// Q2. Write a PHP program to find the sum of natural numbers from 1 to n using a while loop.
  
    $i=1;
    $n=10;
    $sum=0;
    while($i<=$n){
        $sum=$i+$sum;
        $i++;
    }
    echo "$sum <br> <br>";

  



    
//  3. do...while loop
// Q1. Write a PHP program to print numbers from 1 to 5 using a do...while loop.

     $i=1;
     do{
        echo $i;
        $i++;
     }
     while($i<=5);
     echo "<br> <br>";






//  4. foreach loop
// Q1. Write a PHP program to print all elements of an array using a foreach loop.
    
      $elements = array("Hydrogen", "Helium", "Lithium", "Berylium");
      foreach($elements as $x){
        echo "$x ";
      }
          echo "<br> <br>";
// Q2. Write a PHP program to find the sum of all elements in an array using a foreach loop.

    $sum=0;
    $int = array("20","30","40","50");
   foreach($int as $x){
        $sum = $x + $sum;
    }
    echo  $sum;
    ?>
</body>
</html>