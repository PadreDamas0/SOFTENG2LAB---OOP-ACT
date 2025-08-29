<?php
class Rectangle {
    private $width;
    private $height;

 
    public function __construct($width = 1, $height = 1) {
    $this->width = $width;
    $this->height = $height;
    }

    //area
    public function getArea() {
    return $this->width * $this->height;
    }

    //perim 
    public function getPerimeter() {
    return 2 * ($this->width + $this->height);
    }
}


$rect = new Rectangle(5, 10);
echo "Area: " . $rect->getArea() . "<br>";
echo "Perimeter: " . $rect->getPerimeter();
?>
