<?php

    // Class
    class Car{

        // properties
        /**
         * the make of the car
         * @var string
         */
        public $make;

        /**
         * the model of the car
         * @var string
         */
        public $model;

        /**
         * the color of the car
         * @var string
         */
        public $color;

        /**
         * the year of the car
         * @var int
         */
        public $year;

        /**
         * the current state of the car (i.e. forward, reverse, park)
         * @var string
         */
        public $status;


        /**
         * Vehicle identification number
         * @var string
         */
        private $vin;

        /**
         * Car constructor
         * @param string $status
         */
        function __contruct($vin, $status = 'park')
        {
            $this->vin = $vin;
            $this->status = $status;
        }

        /**
         * update car status to forward
         */
        public function forward() {
            $this->status = 'forward';
            echo 'The car is moving forward<br>';
        }

        /**
         * update car status to backward
         */
        public function backward() {
            $this->status = 'backward';
            echo 'The car is moving backwards<br>';
        }

        /**
         * update car status to park
         */
        public function park() {
            $this->status = 'park';
            echo 'The car is in park<br>';
        }

        /**
         * return VIN
         * @return string
         */
        public function get_vin() {
            return $this->vin.'<br>';
        }

        /**
         * set a new VIN
         * @param string $new_vin
         */
        public function set_vin($new_vin) {
            $this->vin = $new_vin.'<br>';
        }

        function __destruct()
        {
            // TODO: Implement: __destruct() method
        }

    } //-- end of class


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OOP Demo</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
</head>
<body>
<header>
    <?php include('../includes/header.php'); ?>

</header>

<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main>
    <h1>OOP Demo</h1>
    <?php
    $my_car = new Car('1234567890');
    $my_car->make = 'Jeep';
    $my_car->model = 'Liberty';
    $my_car->color = 'Brown';
    $my_car->year = 2006;
    $my_car->forward();
    $my_car->backward();
    $my_car->park();

    $vin = $my_car->get_vin();
    echo $vin;

    // change VIN
    $my_car->set_vin('newvin123');
    $my_car->get_vin();
    echo $my_car->get_vin();

    echo '<pre>';
    print_r($my_car);
    echo '</pre>';
    ?>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>

