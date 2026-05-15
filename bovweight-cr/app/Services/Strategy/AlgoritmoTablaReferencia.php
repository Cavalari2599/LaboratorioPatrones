<?php

namespace App\Services\Strategy;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    // Tabla SENASA: rango de ancho de lomo → peso estimado en kg
    private array $tabla = [
        ['min' =>  0, 'max' => 30, 'peso' => 150],
        ['min' => 30, 'max' => 35, 'peso' => 220],
        ['min' => 35, 'max' => 40, 'peso' => 300],
        ['min' => 40, 'max' => 45, 'peso' => 380],
        ['min' => 45, 'max' => 50, 'peso' => 450],
        ['min' => 50, 'max' => 99, 'peso' => 520],
    ];

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $ancho = $datosEntrada['ancho_lomo'] ?? 40.0;

        $peso = 300; // valor por defecto si no matchea ningún rango
        foreach ($this->tabla as $fila) {
            if ($ancho >= $fila['min'] && $ancho < $fila['max']) {
                $peso = $fila['peso'];
                break;
            }
        }

        return new ResultadoEstimacion(
            pesoKg:               (float) $peso,
            confianzaPorcentaje:  65.0,
            metodoUsado:          'Tabla de Referencia',
        );
    }

    public function estaDisponible(): bool
    {
        return true; // Siempre disponible, es solo un array en memoria
    }
}