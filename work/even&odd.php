<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even&Odd</title>
</head>
<body>
    <?php
    $x=-2;
    if($x%2 == 0){
        echo "$x is even <br>";
    }
    else{
     echo "$x is odd <br>";
    }
    if($x > 0){
    echo "$x is Positive";
   }
    elseif($x < 0){
    echo "$x is Negative";
   } 
    else {
    echo "The number is Zero";
   }
    ?>
</body>
</html>