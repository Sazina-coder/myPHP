
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<style>
body{
    font-family: Arial, Helvetica, sans-serif;
   background-color: rgb(124, 124, 124);
   
}
.container{
    width: 30%;
    height: 60vh;
     box-shadow: 0 0 20px 5px #353637;
    background-color: white;
    margin: 150px auto;
    border-radius: 20px;
}
h2{
    font-size: 40px;
    font-family: Arial, Helvetica, sans-serif;
    text-align: center;
    padding: 30px;
    color: #353637;
    font-weight: bold;
}
.email{
    font-size: 20px;
    color: #353637;
    margin: 30px;
    font-weight: bold;
 
}
.email input{
    width: 90%;
   height: 5vh;
   border-radius: 10px;
   border: none;
    background-color: rgb(124, 124, 124);
    color: white;
}
.password{
    font-size: 20px;
    color: #353637;
    margin: 30px;
     margin-bottom: 0px;
      font-weight: bold;
}
.password input{
     width: 90%;
   height: 5vh;
    border-radius: 10px;
   border: none;
    background-color: rgb(124, 124, 124);
    color: white;
}
.submit{
    background-color: rgb(13, 31, 55);
    border: none;
    width: 30%;
    color: white;
    border-radius: 8px;
   margin-left: 140px;
   height: 5vh;
   
}
.remember {
    font-size: 20px;
    color: #353637;
    margin-left:10px;
    font-weight: bold;
    margin:10px;
}
</style>

<body>
<?php
$savedEmail = ""; 

if (isset($_COOKIE["emailaddress"])) {
    $savedEmail = $_COOKIE["emailaddress"];
}                                                                                         

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $remember = isset($_POST["remember"]);

    if ($remember) {
        setcookie("emailaddress", $email, time() + 86400*30);
    } else {
        setcookie("emailaddress", "", time() - 3600 , "/");
    }

    header("Location: dashboard.php");
    exit();
}
?>


    <div class="container">
        <div class="head">
            <h2>Login Form</h2>
        </div>
       <form action=" " method="post">
         <div class="email">
            <label for="email">Email : </label> <br>
            <input type="email" placeholder="Enter Your Email" name="email"  value="<?php echo $savedEmail; ?>" ><br><br>
        </div>
       <div class="password">
       <label for="password">Password : </label><br>
       <input type="password" placeholder="Password" name="password"><br><br>
       </div>
       <div class="remember">
        <label>
        <input type="checkbox" name="remember" 
         <?php if($savedEmail!="") echo "checked"; ?>> Remember Me
        </label>

       </div>
       <button class="submit">submit</button>
       </form>
    </div>
</body>
</html>