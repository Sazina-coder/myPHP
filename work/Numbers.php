<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numbers</title>
</head>

<style>
.fnumb{
    border: 2px solid black;
}
.btn{
    background-color : red;
    border : 1px solid black;
    border-radius:2px;
    margin:20px;
    color:white;
}
</style>

<body>

<?php
$add = $sub = $mul = $div = "";
$numb1 = $numb2 = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $numb1 = $_POST["fnumb"];
    $numb2 = $_POST["lnumb"];

    if(is_numeric($numb1) && is_numeric($numb2)){
        $add = $numb1 + $numb2;
        $sub = $numb1 - $numb2;
        $mul = $numb1 * $numb2;

        if($numb2 != 0){
            $div = $numb1 / $numb2;
        } else {
            $div = "cannot divide";
        }
    }
}
?>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <label><h2>Number1 : </h2></label>
    <input type="text" name="fnumb" class="fnumb"><br>

    <label><h2>Number2 : </h2></label>
    <input type="text" name="lnumb" class="fnumb"><br>

    <button class="btn">Submit</button>
</form>

<?php if($_SERVER["REQUEST_METHOD"] == "POST"){
   echo "<h3>Results:</h3>";
    echo "Addition: $add <br>";
    echo "Subtraction: $sub <br>";
    echo "Multiplication: $mul <br>";
    echo "Division: $div <br>";
}
?>

</body>
</html>
