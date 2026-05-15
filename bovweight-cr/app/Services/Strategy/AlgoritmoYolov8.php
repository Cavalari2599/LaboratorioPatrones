<?php

namespace App\Services\Strategy;

use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    private string $urlServicio;

    public function __construct(string $urlServicio = 'https://yolov8.bovweight.cr/estimar')
    {
        $this->urlServicio = $urlServicio;
    }

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        // Simula la llamada HTTP al servicio YOLOv8
        // En producción: $respuesta = Http::post($this->urlServicio, $datosEntrada);
        Log::info('AlgoritmoYolov8: ejecutando estimación por visión computacional.');

        $pesoEstimado = ($datosEntrada['ancho_lomo'] ?? 40) * 3.8
                      + ($datosEntrada['largo_cuerpo'] ?? 120) * 1.2;

        return new ResultadoEstimacion(
            pesoKg:               round($pesoEstimado, 2),
            confianzaPorcentaje:  92.5,
            metodoUsado:          'YOLOv8',
        );
    }

    public function estaDisponible(): bool
    {
        // En producción verificaría conectividad real al servicio
        try {
            // Http::timeout(2)->get($this->urlServicio . '/health');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}