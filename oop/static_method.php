<?php
  class counter{
    public static $count=0;
    public function __construct(){
        self::$count++;
    }
    public static function showcount(){
        return self::$count;
    }
  }
  $count=new counter();
  $count=new counter();
  echo counter::showcount();
?>