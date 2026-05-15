<?php

namespace App\Services;

use App\Contracts\IAlgoritmoEstimacion;
use App\Services\Strategy\AlgoritmoTablaReferencia;
use App\ValueObjects\ResultadoEstimacion;

class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $algoritmo
    ) {}

    /**
     * Cambia la estrategia en tiempo de ejecución.
     * Útil para el fallback cuando YOLOv8 no responde.
     */
    public function setAlgoritmo(IAlgoritmoEstimacion $algoritmo): void
    {
        $this->algoritmo = $algoritmo;
    }

    public function estimar(array $datosEntrada): ResultadoEstimacion
    {
        // Fallback automático si el algoritmo inyectado no está disponible
        if (!$this->algoritmo->estaDisponible()) {
            $this->algoritmo = new AlgoritmoTablaReferencia();
        }

        // Sin ningún if-else sobre el tipo de algoritmo
        return $this->algoritmo->ejecutar($datosEntrada);
    }
}