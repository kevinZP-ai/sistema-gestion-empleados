<?php

declare(strict_types=1);

require_once 'Empleado.php';

class GestorNomina
{
    private array $empleados = [];

    public function agregarEmpleado(Empleado $empleado): void
    {
        $this->empleados[] = $empleado;
    }

    public function getEmpleados(): array
    {
        return $this->empleados;
    }

    public function calcularCostoTotalNomina(): float
    {
        $total = 0.0;

        foreach ($this->empleados as $empleado) {
            $total += $empleado->calcularSalarioNeto();
        }

        return $total;
    }

    public function generarReporteIndividualizado(): string
    {
        $texto = "=== REPORTE DE NÓMINA ===<br><br>";

        if (count($this->empleados) === 0) {
            return $texto . "No hay empleados registrados.<br>";
        }

        foreach ($this->empleados as $empleado) {
            $salario = number_format($empleado->calcularSalarioNeto(), 2);
            $depto = $empleado->getDepartamento()->getCodigo() . " - " . $empleado->getDepartamento()->getNombre();

            $texto .= "ID: " . $empleado->getId() . "<br>";
            $texto .= "Nombre: " . $empleado->getNombre() . "<br>";
            $texto .= "Cargo: " . $empleado->getCargo() . "<br>";
            $texto .= "Departamento: " . $depto . "<br>";
            $texto .= "Modalidad: " . $empleado->obtenerModalidad() . "<br>";
            $texto .= "Salario Neto: $" . $salario . "<br>";
            $texto .= "-------------------------<br>";
        }

        $total = number_format($this->calcularCostoTotalNomina(), 2);
        $texto .= "<br>Total de empleados: " . count($this->empleados) . "<br>";
        $texto .= "Costo total de la nómina: $" . $total . "<br>";

        return $texto;
    }
}
