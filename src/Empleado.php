<?php

declare(strict_types=1);

require_once 'Departamento.php';

abstract class Empleado
{
    public function __construct(
        protected string $id,
        protected string $nombre,
        protected string $cargo,
        protected Departamento $departamento
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCargo(): string
    {
        return $this->cargo;
    }

    public function getDepartamento(): Departamento
    {
        return $this->departamento;
    }

    abstract public function obtenerModalidad(): string;
    abstract public function calcularSalarioNeto(): float;
}
