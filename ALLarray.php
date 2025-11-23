<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrayyyy</title>
</head>
<body>
    <?php
    //ARRAY
    //INDEXED ARRAY
    // $flowers = array("Daisy","Lily","Rose","Tulip");
    // var_dump($flowers);
    // echo "<br>";

    //to replace
    // $flowers = array("Daisy","Lily","Rose","Tulip");
    // $flowers[2]="Iris";
    // var_dump($flowers);

    //Loop 
    //  $flowers = array("Daisy","Lily","Rose","Tulip");
    //  foreach($flowers as $x){
    //     echo "$x <br>";
    //  }

    //ASSOCIATIVE ARRAY
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");
    // echo $cars["model"];

    //Loop
    //  $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");
    //  foreach($cars as $x=>$y){
    //     echo "$x : $y<br>";
    //  }

   // to update 
    //   $cars = array("Mahindra" , "Thar", "Black");
    //   foreach($cars as &$x) {
    //       $x = "Ford" ;
    //     }
    //     $x ="Red";
    //    var_dump($cars);

    //ADD AN ARRAY ITEM 
    //   $flowers = array("Daisy","Lily","Rose","Tulip");
    //  $flowers[]="marigold";
    //  var_dump($flowers);

    //add key/value
    //    $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");
    //    $cars ["year"]="1968";
    //    var_dump($cars);

    //add multiple
    //    $flowers = array("Daisy","Lily","Rose","Tulip");
    //    array_push($flowers,"marigold","lotus","rosemary");
    //    var_dump($flowers);
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar");
    // $cars+=["color"=>"Black","year"=>"1968"];
    // var_dump($cars);

    //REMOVING AN ARRAY
    //SLICE
    //  $flowers = array("Daisy","Lily","Rose","Tulip");
    //  array_splice($flowers, 2,1);
    //  foreach($flowers as $x)
    //     echo $x;

    //UNSET
    //  $flowers = array("Daisy","Lily","Rose","Tulip");
    //  unset($flowers[1]);
    // foreach($flowers as $x)
    // echo $x;

    //  $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");
    //  unset($cars["model"]);
    // foreach($cars as $x)
    // echo $x;
    
    //DIFF
    //    $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");      //   (should print only model INCORRECT) 
    //    $newarray = array_diff($cars,["Mahindra","black"]);
    //     foreach($cars as $x)
    //     echo $x;
    
    //POP
     $flowers = array("Daisy","Lily","Rose","Tulip");                        
     array_pop($flowers);     
    foreach($flowers as $x){
         echo $x;      

     }
  

    //SHIFT
    //  $flowers = array("Daisy","Lily","Rose","Tulip");
    //  array_shift($flowers);
    //  var_dump($flowers);

    //SORT FUNCTION FOR ARRAY
    //sort
    //  $flowers = array("Tulip", "Daisy","Rose","Lotuse");
    //  sort($flowers);
    //  var_dump($flowers);

    //rsort
    // $flowers = array("Tulip", "Daisy","Rose","Lotuse");
    // rsort($flowers);
    // var_dump($flowers);

    //asort
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");   
    // asort($cars);
    // var_dump($cars);

    //ksort
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");   
    // ksort($cars);
    // var_dump($cars);

    //arsort
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");   
    // arsort($cars);
    // var_dump($cars);

    //krsort
    // $cars=array("brand"=>"Mahindra" , "model"=>"Thar", "color"=>"Black");   
    // krsort($cars);
    // var_dump($cars);

    //MULTIDIMENTIONAL ARRAY
     $cars = array (
     array("Thar",20,16),
     array("Toyota",18,12),
     array("Range Rover",14,10),
     array("Audi",16,16),
     
     );
     echo "<p><b>".$cars[0][0].": Marked price: ".$cars[0][1].", Selling price: ".$cars[0][2]."</b></p>";
     echo "<p><b>".$cars[1][0].": Marked price: ".$cars[1][1].", Selling price: ".$cars[1][2]."</b></p>";
     echo "<p><b>".$cars[2][0].": Marked price: ".$cars[2][1].", Selling price: ".$cars[2][2]."</b></p>";
     echo "<p><b>".$cars[3][0].": Marked price: ".$cars[3][1].", Selling price: ".$cars[3][2]."</b></p>";

     for($i=0; $i<4; $i++){
     echo "<pr><b> Car number $i </b></p>";
     echo "<ul>";
     for ($j=0; $j<3; $j++){
     echo "<li>".$cars[$i][$j]."</li>";
     }
     echo "</ul>";
     }
    ?>
</body>
</html>