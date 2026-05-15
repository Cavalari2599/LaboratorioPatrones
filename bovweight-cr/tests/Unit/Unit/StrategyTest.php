<?php

namespace Tests\Unit;

use App\Services\EstimadorPesoService;
use App\Services\Strategy\AlgoritmoRegresionLineal;
use App\Services\Strategy\AlgoritmoTablaReferencia;
use App\Services\Strategy\AlgoritmoYolov8;
use App\ValueObjects\ResultadoEstimacion;
use Tests\TestCase;

class StrategyTest extends TestCase
{
    private array $datosEntrada = [
        'ancho_lomo'   => 42.0,
        'largo_cuerpo' => 130.0,
    ];

    public function test_yolov8_retorna_resultado_con_metodo_correcto(): void
    {
        $algoritmo = new AlgoritmoYolov8();
        $resultado = $algoritmo->ejecutar($this->datosEntrada);

        $this->assertInstanceOf(ResultadoEstimacion::class, $resultado);
        $this->assertEquals('YOLOv8', $resultado->metodoUsado);
        $this->assertGreaterThan(0, $resultado->pesoKg);
    }

    public function test_regresion_lineal_retorna_resultado_con_metodo_correcto(): void
    {
        $algoritmo = new AlgoritmoRegresionLineal();
        $resultado = $algoritmo->ejecutar($this->datosEntrada);

        $this->assertInstanceOf(ResultadoEstimacion::class, $resultado);
        $this->assertEquals('Regresión Lineal', $resultado->metodoUsado);
        $this->assertGreaterThan(0, $resultado->pesoKg);
    }

    public function test_tabla_referencia_retorna_resultado_con_metodo_correcto(): void
    {
        $algoritmo = new AlgoritmoTablaReferencia();
        $resultado = $algoritmo->ejecutar($this->datosEntrada);

        $this->assertInstanceOf(ResultadoEstimacion::class, $resultado);
        $this->assertEquals('Tabla de Referencia', $resultado->metodoUsado);
        $this->assertGreaterThan(0, $resultado->pesoKg);
    }

    public function test_estimador_delega_sin_conocer_implementacion(): void
    {
        // El servicio no sabe qué algoritmo usa — solo llama ejecutar()
        $servicio  = new EstimadorPesoService(new AlgoritmoRegresionLineal());
        $resultado = $servicio->estimar($this->datosEntrada);

        $this->assertInstanceOf(ResultadoEstimacion::class, $resultado);
    }

    public function test_cambio_de_estrategia_en_tiempo_de_ejecucion(): void
    {
        $servicio = new EstimadorPesoService(new AlgoritmoYolov8());

        $resultado1 = $servicio->estimar($this->datosEntrada);
        $this->assertEquals('YOLOv8', $resultado1->metodoUsado);

        // Cambiamos la estrategia sin reinstanciar el servicio
        $servicio->setAlgoritmo(new AlgoritmoTablaReferencia());

        $resultado2 = $servicio->estimar($this->datosEntrada);
        $this->assertEquals('Tabla de Referencia', $resultado2->metodoUsado);
    }

    public function test_fallback_a_tabla_cuando_algoritmo_no_disponible(): void
    {
        // Simulamos un algoritmo que reporta no estar disponible
        $algoritmoFallido = new class implements \App\Contracts\IAlgoritmoEstimacion {
            public function ejecutar(array $d): ResultadoEstimacion
            {
                throw new \Exception('No debería llamarse');
            }
            public function estaDisponible(): bool
            {
                return false; // simula YOLOv8 sin conexión
            }
        };

        $servicio  = new EstimadorPesoService($algoritmoFallido);
        $resultado = $servicio->estimar($this->datosEntrada);

        // Debe haber caído al fallback automáticamente
        $this->assertEquals('Tabla de Referencia', $resultado->metodoUsado);
    }

    public function test_resultado_es_inmutable(): void
    {
        $resultado = new ResultadoEstimacion(
            pesoKg:              320.5,
            confianzaPorcentaje: 92.5,
            metodoUsado:         'YOLOv8',
        );

        // Verificar que las propiedades readonly no se pueden modificar
        $this->expectException(\Error::class);
        $resultado->pesoKg = 999.0; // debe lanzar Error
    }
}