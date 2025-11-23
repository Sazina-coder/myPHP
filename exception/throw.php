<?php
function divide($dividend, $divisor) {
  if($divisor == 0) {
    throw new Exception("Division by zero not allowed");
  }
  return $dividend / $divisor;
}

try{

    echo divide(5, 2);
}
catch(Exception $err){
    echo "unvalid";

}
finally{
 echo "ok vetiyo";
"if you need other product too contact this number: 98234234";
}
?>