<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome page</title>
    
</head>
<body>
    header

    <form action="./productpage.php" method="post" enctype="multipart/form-data">

        
        
        <input type="file" name="fileToUpload">
        <button class="submit" name="submit">go to product</button>

    </form>



    <?php 
    require('./footer.php');
    
    echo $car;

    echo $color;
    ?>



</body>
</html>