<?php
 class MathHelper{
            const pi=3.14;
            public $x;

            function __construct($x){
                $this->x=$x;
            }

            function area(){
                echo self::pi*$this->x*$this->x;

            }
        }

        $area=new MathHelper(8);
        $area->area();
?>