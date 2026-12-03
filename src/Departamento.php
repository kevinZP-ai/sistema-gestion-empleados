<?php

declare(strict_types=1);

class Departamento
{
    public function __construct(
        private string $codigo,
        private string $nombre
    ) {}

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
