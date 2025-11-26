<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
       setcookie("emailaddress", "", time() - 3600, "/");
        header("Location: Cookies.php");
        exit();
    }
?>
    <p>Welcome to the dashboard</p>

    <form action="" method="post">

        <button type="submit">Logout</button>
    </form>
    
</body>
</html>