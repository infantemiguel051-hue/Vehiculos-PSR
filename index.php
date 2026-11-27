<?php

require __DIR__ ."/vendor/autoload.php"; 

use Controller\VehiculoController;
use View\VistaVehiculo;

$vista = new VistaVehiculo();
$controller = new VehiculoController($vista);

$controller -> demostrar();  