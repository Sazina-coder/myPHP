<!-- <?php
class Car {
    public $brand;
    public $model;
    public $year;

    public function __construct($brand, $model, $year){
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

        function display(){
        echo "Brand: $this->brand<br>";
        echo "Model: $this->model<br>";
        echo "Year: $this->year<br>";
    }
}

$car1 = new Car("Toyota", "Fortuner", 2020);
$car1->display();
?>
 -->
 <!-- <?php
class students{
    public $name;
    public $age;
    public $role;

    function __construct($name, $age, $role){
        $this->name = $name;
        $this->age = $age;
        $this->role = $role;
    }

    function display(){
        echo "Name: $this->name<br>";
        echo "Age: $this->age<br>";
        echo "Role: $this->role<br>";
    }
}

$obj = new students("Ashreeti", 20, "Developer");
$obj->display();
?> -->
<!-- <php
class files{
    public funtion __construct()
}
?> -->
<?php
class Mark {
    private $math;
    private $science;
    private $english;

    public function __construct($math, $science, $english){
        $this->math = $math;
        $this->science = $science;
        $this->english = $english;
    }
}
?>