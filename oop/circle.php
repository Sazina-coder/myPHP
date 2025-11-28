<?php
  class Shape{
      public $x;

      function area(){
          echo "Area";
      }
  }
  function __construct($x){
      $this->x=$x;          
  }
      class square extends Shape{
          function area(){
              echo $this->x*$this->x;
          }
      }
      class circle extends Shape{
          function area(){
              echo 2*3.14*this->x;
          }
      }

      $areaobj=new square(2);
      $areaobj->area();

      $circle=new circle(2);
      $circle->area();

?>