<?php

namespace Controller;

use Model\Vehiculo;
use Model\Auto;
use Model\Moto; 

use View\VistaVehiculo; 

class VehiculoController
{
    private VistaVehiculo $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Demostración de POO - Vehículos MVC ADSO 3314171");
        $vehiculos = array(
            new Vehiculo("Genérica", "Vehículo", "Disponible"),
            new Auto("Ford", "Nuevesitico", 2),
            new Auto("VolksWagen", "Usado", 5),
            new Moto("Yamaha", "Nuevo", 150),
            new Moto("Suzuki", "En Reparación", 250),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo) {
            $this->vista->mostrarVehiculo($vehiculo);
        }

        $this->vista->mostrarSeparador();
    }
}