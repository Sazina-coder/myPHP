<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Markssheet</title>
</head>
<body>
    <?php
    $marks = 10;
    if($marks >= 80 && $marks <= 100){
    echo "Grade: A";
    }
    elseif($marks >= 60){
    echo "Grade: B";
    }
    elseif($marks >= 45){
    echo "Grade: C";
    }
    elseif($marks >= 30){
    echo "Grade: D";
    }
    else{
    echo "FAIL";
    }
    ?>
</body>
</html>