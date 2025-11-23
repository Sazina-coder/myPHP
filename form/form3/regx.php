<?php

    $email = readLine("Enter name");
    
    // echo $name;
 if(!filter_var($email, FILTER_VALIDATE_NUMERIC)){
    echo "Only letters and white space allowed";
 }
 else{
    echo "done";
 }


 filter_var()


    
?>