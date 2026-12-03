<?php

declare(strict_types=1);

require_once 'Empleado.php';

class EmpleadoPlanta extends Empleado
{
    public function __construct(
        string $id,
        string $nombre,
        string $cargo,
        Departamento $departamento,
        private float $salarioBase,
        private float $bonificacion = 0.0
    ) {
        if ($salarioBase < 0 || $bonificacion < 0) {
            throw new InvalidArgumentException('El salario base y la bonificación no pueden ser negativos.');
        }

        parent::__construct($id, $nombre, $cargo, $departamento);
    }

    public function getSalarioBase(): float
    {
        return $this->salarioBase;
    }

    public function getBonificacion(): float
    {
        return $this->bonificacion;
    }

    public function obtenerModalidad(): string
    {
        return 'Planta';
    }

    public function calcularSalarioNeto(): float
    {
        $deducciones = $this->salarioBase * 0.08;
        return ($this->salarioBase - $deducciones) + $this->bonificacion;
    }
}
