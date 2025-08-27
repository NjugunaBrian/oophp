<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" >
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <?php
        require_once 'Classes/Car.php';
        $car01 = new Car("Toyota", "white");
        echo $car01->$vehicleType;
        echo $car01->getBrand();
        echo $car01->setBrand("John Deere");

        $car01->setColor("green");
        echo $car01->getColor();
        ?>
    </body>
</html>