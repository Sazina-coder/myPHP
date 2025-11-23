<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array </title>
</head>
<body>
    <?php

//associative


// $cars=array("name"=>"manish");
// echo $cars["model"];



// $fruits = array("Apple", "Banana", "Cherry");
// $fruit=$fruits[2];
// $fruits[2] = "Orange";
// $fruits[3]=$fruit;


// echo $fruits[3];

/*-*
push,pop, shift, unshift
*/



// $fruits = array("Apple", "Banana", "Cherry");
// array_push($fruits, "Orange", "Kiwi", "Lemon");

// foreach($fruits as $x){
//     echo $x;
// }



// $cars = array("Volvo", "BMW", "Toyota");
//  array_splice($cars, 1, 2);
// foreach($cars as $x){
//     echo $x;
// }


// $cars = array("Volvo", "BMW", "Toyota");
// unset($cars[1],$cars[2]);
// echo $cars[2];

// foreach($cars as $x){
//     echo $x;    
// }

// $cars = array("brand" => "Ford", "model" => "Mustang", "year" => 1964);
// $newarray = array_diff($cars, ["Mustang", 1964]);


// echo "car collection <br>";
// foreach($cars as $x){
//     echo "$x <br>";    
// }

// echo "new array collection <br>";
// foreach($newarray as $x){
//     echo "$x <br>";
// }



// volvo bwm toyoto 
//multidimensional 
    //[row][column]
// array[2][2]


// 1 2 3 
// 4 5 6 
// 2 3 4 

// [
//     volvo 22 18
//     bmw   15 13
//     Saab  5  2
// landrover 17 15

// ]




// echo $cars[0][0].": In stock: ".$cars[0][1].", sold: ".$cars[0][2].".<br>";
// echo $cars[1][0].": In stock: ".$cars[1][1].", sold: ".$cars[1][2].".<br>";
// echo $cars[2][0].": In stock: ".$cars[2][1].", sold: ".$cars[2][2].".<br>";
// echo $cars[3][0].": In stock: ".$cars[3][1].", sold: ".$cars[3][2].".<br>";

// web development
// html, css, js, bootstrap , php, laravel , sql 


$cars = array (
  array("Volvo",22,18),
  array("BMW",15,13),
  array("Saab",5,2),
  array("Land Rover",17,15),
  array("manish",100,100)

);

for ($row = 0; $row < 5; $row++) {
    $variable = $row+1;
  echo "<p><b>Row number $variable</b></p>";
  echo "<ol>";
    for ($col = 0; $col < 3; $col++) {
      echo "<li>".$cars[$row][$col]."</li>";
    }
  echo "</ol>";

  
}




//indexed
// $cars = array("Volvo", "BMW", "Toyota");
// $cars[1] = "Ford";

// var_dump($cars);
//single dimentional
//multi dimentional





?>

</body>
</html>