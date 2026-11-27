<?php

namespace Model;

class Vehiculo 
{
    private string $marca; 
    private string $tipo;
    private string $estado;

    public function __construct(string $marca, string $tipo, string $estado)
    {
        $this->marca = $marca;
        $this->tipo = $tipo;
        $this->estado = $estado;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setMarca(string $marca)
    {
        $this->marca = $marca;
    }

    public function setTipo(string $tipo)
    {
        $this->tipo = $tipo;
    }

    public function setEstado(string $estado)
    {
        $this->estado = $estado;
    }

    public function mostrarInfo()
    {
        return "Marca: {$this->marca} | Tipo: {$this->tipo} | Estado: {$this->estado}";
    }
}