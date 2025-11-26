<?php
session_start();

if(!isset($_SESSION["email"]) && isset($_COOKIE["emailaddress"])){
    $_SESSION["email"] = $_COOKIE["emailaddress"];
}
if(!isset($_SESSION["email"])){
    header("Location: Cookies.php");
}
?>
