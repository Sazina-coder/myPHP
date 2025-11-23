<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>loop</title>
</head>
<body>
    <?php
    for($i = 5; $i <= 50; $i+=5){
    echo "$i<br>";
    }
    $sum = 0;
    for($i = 1; $i <= 50; $i += 5){
    $sum += $i;
    }
    echo "Sum = $sum";
?>

</body>
</html>