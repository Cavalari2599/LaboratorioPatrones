<?php

namespace App\Services\Strategy;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    // Coeficientes entrenados con datos históricos de BovWeight CR
    private const INTERCEPTO   = -200.0;
    private const COEF_ANCHO   =   4.5;
    private const COEF_LARGO   =   2.1;

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $ancho = $datosEntrada['ancho_lomo']    ?? 40.0;
        $largo = $datosEntrada['largo_cuerpo']  ?? 120.0;

        $peso = self::INTERCEPTO
              + (self::COEF_ANCHO * $ancho)
              + (self::COEF_LARGO * $largo);

        return new ResultadoEstimacion(
            pesoKg:               round(max($peso, 0), 2),
            confianzaPorcentaje:  78.0,
            metodoUsado:          'Regresión Lineal',
        );
    }

    public function estaDisponible(): bool
    {
        return true; // Siempre disponible, no depende de servicios externos
    }
}