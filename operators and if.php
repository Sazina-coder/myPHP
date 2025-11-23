<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <?php
//     #Operators
//     #Arthemetic operators
//     $x = 10;
//     $y = 5;
// // +	$x + $y--->Addition
//    echo $x + $y; 
// // -	$x - $y--->Subtraction
//    echo $x - $y;
// // *	$x * $y--->Multiplication
//    echo $x * $y;	
// // /	$x / $y--->Division
//    echo $x / $y;
// // %	$x % $y--->Modulus
//    echo $x % $y;
// // **	$x ** $y--->Exponentiation
//    echo $x ** $y;

   #Assignment Operators
// =	$x = 5 --->Assign
//   $x = 5;

// // +=	$x += 2 --->Add & Assign
//   $x += 3; 
//   echo($x);
// // -=	$x -= 2 --->Subtract & assign
//   $x -= 2;
// // *=	$x *= 2 --->Multiply & Assign
//   $x *= 2;
// // /=	$x /= 2 --->Divide & Assign
//   $x /= 3;
// // %=	$x %= 2 --->Assign remainder
//   $x %= 3;
//   echo $x;

   #Comparision Operators
// ==          $x == $y   --->Equal (values only)          
// ===         $x === $y  --->Identical (value + type)     
// !=  $x != $y  ---> Not equal                    
// !==         $x !== $y  --->Not identical                
// >           $x > $y  --->  Greater than                 
// <           $x < $y  --->  Less than                    
// >=          $x >= $y  ---> Greater or equal             
// <=          $x <= $y  ---> Less or equal                
// <=>        $x <=> $y  --->Spaceship (returns -1, 0, 1) 
 
   #Logical Operators
// and / &&  	$x && $y--->True if both true
// or / ``      $x // $y--->True if one of em is true
// !	 !$x--->True if $x is false
// xor  	$x xor $y--->True if one true

    #Increment/Decrement Operators
//    ++$x--->	Pre-increment
//    $x++--->	Post-increment
//    --$x--->	Pre-decrement
//    $x----->	Post-decrement

// Write a program to check whether a number is positive or negative.
  $x=-10;
  if($x>1){
  echo "It is positive ";
  }
  else{
    echo "It is negative";
  }

// Write a program to check whether a number is even or odd.
  $x=15;
  if($x%2 ==0){
    echo "It is even";
  }
  else{
    echo "It is odd";
  }

// Write a program to check if a person is eligible to vote (age ≥ 18).
 $person=18;
 if($person>=18){
    echo "Eligible";
 }
 else{
    echo "Not Eligible";
 }


// Write a program to check whether a given year is a leap year or not.

//366 
// 4 , 400 , 100
 $year=600;
 if($year%4 == 0){
    echo "It is leap year";
 }
 elseif($year%100==0){
   echo "It is not a leap year";
 }
 elseif($year%400==0){
   echo "It is leap year";
 }
 else{
    echo "It is not a leap year";
 }

// Write a program to check whether a number is divisible by 5 and 11 or not.
   $int = 20; 
   if ($int % 5 == 0 && $int % 11 == 0) {
    echo "$int is divisible by both 5 and 11";
  } 
   else {
    echo "$int is not divisible by both 5 and 11";
   }
    ?>
</body>
</html>