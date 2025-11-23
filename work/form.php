<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <?php
    $nameErr = $emailErr = $phoneErr = $passwordErr = $cpasswordErr = "";
    $name = $email = $phone = $password = $cpassword = "";
    $sucess = " ";
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(empty($_POST["name"])){
          $nameErr = "This field is required";
        }else{
          $name = $_POST["name"];
        }
         if(empty($_POST["email"])){
          $emailErr = "Please enter email";
       }else{
           $email = $_POST["email"];
       }
       if(empty($_POST["phone"])){
            $phoneErr= "Please enter number";
       }else{
           $phone = $_POST["phone"];
       }
       if(empty($_POST["password"])){
            $passwordErr= "Use password";
       }else{
           $password = $_POST["password"];
       }
       if(empty($_POST["cpassword"])){
            $cpasswordErr= "Please enter correct password";
       }else{
           $cpassword = $_POST["cpassword"];
       }
    }
    else{
      echo "<p style='color:green'>Registration sucessfull!</p>";
    }
  
    ?>
    
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Name:<br>
    <input type="text" name="name" value="<?php echo $name; ?>"><br>
    <span style="color:red"><?php echo $nameErr; ?></span><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo $email; ?>"><br>
    <span style="color:red"><?php echo $emailErr; ?></span><br>

    Phone:<br>
    <input type="text" name="phone" value="<?php echo $phone; ?>"><br>
    <span style="color:red"><?php echo $phoneErr; ?></span><br>

    Password:<br>
    <input type="password" name="password"><br>
    <span style="color:red"><?php echo $passwordErr; ?></span><br>

    Confirm Password:<br>
    <input type="password" name="cpassword"><br>
    <span style="color:red"><?php echo $cpasswordErr; ?></span><br><br>

    <input type="submit" value="Register">
</form>
</body>
</html>