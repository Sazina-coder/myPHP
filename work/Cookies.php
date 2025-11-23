<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<style>
    body{
        background-color: rgb(203, 200, 200);
    }
    .container{
    max-width: 600px;
    margin: 250px auto;
    max-height: 300px;
    border: 1px solid black;
    background-color: rgb(255, 254, 254);
    }
    h2{
       
    }
</style>

<body>
<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST["email"];
    
    if(isset($_COOKIE["emailaddress"])){
        header("Location:dashboard.php");
    }
    else{
        setcookie("emailaddress",$email,time()+ 86400);
    }
    
    
}

?>



    <div class="container">
        <div class="head">
            <h2>Login Form</h2>
        </div>
       <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
         <div class="email">
            <label for="email">Email</label>
            <input type="text" placeholder="Enter Your Email" name="email">
        </div>
       <div>
       <label for="password">Password</label>
       <input type="text" placeholder="Password">
       </div>
       <button class="submit">submit</button>
       </form>
    </div>
</body>
</html>