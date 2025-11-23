<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <?php
   $numbers = [12, 45, 7, 23, 89, 34, 10, 56, 3, 78];
   $largest = max($numbers);
   $smallest = min($numbers);

   $sum = 0;
   $count = count($numbers);
   for($i = 0; $i < $count; $i++){
    $sum += $numbers[$i];
   }
   $average = $sum / $count;

   echo "Largest number: $largest <br>";
   echo "Smallest number: $smallest <br>";
   echo "Average: $average <br>";
?>
</body>
</html>  