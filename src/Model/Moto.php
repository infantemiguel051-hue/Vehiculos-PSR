<?php

namespace Model; 

use Model\Vehiculo;

class Moto extends Vehiculo
{
    private int $cilindrada;

    public function __construct(string $marca, string $estado, int $cilindrada)
    {
        parent::__construct($marca, "Moto", $estado);
        $this->cilindrada = $cilindrada;
    }

    public function getCilindrada()
    {
        return $this->cilindrada;
    }

    public function setCilindrada(int $cilindrada)
    {
        $this->cilindrada = $cilindrada;
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo()  . " | Cilindrada: {$this->cilindrada}";
    }
}