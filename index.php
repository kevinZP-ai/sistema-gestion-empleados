<?php

declare(strict_types=1);

require_once 'src/Departamento.php';
require_once 'src/EmpleadoPlanta.php';
require_once 'src/EmpleadoContratista.php';
require_once 'src/GestorNomina.php';

// 1. Crear departamentos
$deptoTI = new Departamento('DEP-01', 'Tecnología de la Información');
$deptoRRHH = new Departamento('DEP-02', 'Recursos Humanos');
$deptoDiseno = new Departamento('DEP-03', 'Diseño y Producto');

// 2. Crear empleados
$emp1 = new EmpleadoPlanta('EMP-001', 'Ana Martínez', 'Desarrolladora Backend Senior', $deptoTI, 4500, 500);
$emp2 = new EmpleadoPlanta('EMP-002', 'Carlos Gómez', 'Especialista de Talento Humano', $deptoRRHH, 3200);
$emp3 = new EmpleadoContratista('CON-001', 'Laura Pérez', 'Diseñadora UX/UI', $deptoDiseno, 40, 120);
$emp4 = new EmpleadoContratista('CON-002', 'Miguel Torres', 'Consultor DevOps', $deptoTI, 55, 80);

// 3. Agregar empleados al gestor de nómina
$gestor = new GestorNomina();
$gestor->agregarEmpleado($emp1);
$gestor->agregarEmpleado($emp2);
$gestor->agregarEmpleado($emp3);
$gestor->agregarEmpleado($emp4);

// 4. Mostrar el reporte
echo $gestor->generarReporteIndividualizado();
