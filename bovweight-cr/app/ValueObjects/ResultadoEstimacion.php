<?php

namespace App\ValueObjects;

class ResultadoEstimacion
{
    public function __construct(
        public readonly float  $pesoKg,
        public readonly float  $confianzaPorcentaje,
        public readonly string $metodoUsado,
    ) {}

    public function toString(): string
    {
        return "{$this->metodoUsado}: {$this->pesoKg} kg (confianza {$this->confianzaPorcentaje}%)";
    }
}