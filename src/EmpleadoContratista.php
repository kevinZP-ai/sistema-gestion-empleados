<?php

declare(strict_types=1);

require_once 'Empleado.php';

class EmpleadoContratista extends Empleado
{
    public function __construct(
        string $id,
        string $nombre,
        string $cargo,
        Departamento $departamento,
        private float $tarifaHora,
        private float $horasTrabajadas
    ) {
        parent::__construct($id, $nombre, $cargo, $departamento);
    }

    public function getTarifaHora(): float
    {
        return $this->tarifaHora;
    }

    public function getHorasTrabajadas(): float
    {
        return $this->horasTrabajadas;
    }

    public function obtenerModalidad(): string
    {
        return 'Contratista';
    }

    public function calcularSalarioNeto(): float
    {
        return $this->tarifaHora * $this->horasTrabajadas;
    }
}
