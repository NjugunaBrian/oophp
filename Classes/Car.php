<?php

class Car {
    private $brand;
    private $color;
    public $vehicleType = "car";

    //Constructor
    public function __construct($brand, $color = "none"){
        $this->brand = $brand;
        $this->color = $color;
    }

    // Method
    public function getCarInfo() {
        return "Brand: " . $this->brand . ", Color: " . $this->color;
    }

    //Getter and setter methods
    public function getBrand(){
        return $this->brand;
    }
    public function setBrand($brand){
        $this->brand = $brand;
    }

    public function getColor(){
        return $this->color;
    }
    public function setColor($color){
        $allowedColors = [
            "red", "blue", "yellow", "green"
        ];

        if(in_array($color, $allowedColors)){
            $this->color = $color;
        }
    }
 

}
