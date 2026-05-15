<?php

namespace App\Contracts;

use App\ValueObjects\ResultadoEstimacion;

interface IAlgoritmoEstimacion
{
    /**
     * Ejecuta el algoritmo con los datos de entrada y retorna el resultado.
     *
     * @param array $datosEntrada  Ej: ['ancho_lomo' => 42.5, 'largo_cuerpo' => 130.0]
     */
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;

    /**
     * Indica si el algoritmo está disponible en este momento.
     * Útil para el fallback cuando YOLOv8 no tiene conexión.
     */
    public function estaDisponible(): bool;
}