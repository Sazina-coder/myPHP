<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
</head>
<body>
    <form action="./welcome.php" method="post">
        
       Name: <input type="text" name="name" required><br>
E-mail: <input type="text" name="email" required><br>
website: <input type="url" name="website">
comment:<input type="text" name="comment">

Gender:
<input type="radio" name="gender" value="female">Female
<input type="radio" name="gender" value="male">Male
<input type="radio" name="gender" value="other">Other
<input type="submit">


    </form>


    

    
</body>
</html>