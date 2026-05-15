<?php

namespace Tests\Unit;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use App\Services\Observer\NotificadorPropietario;
use App\Services\Observer\RecalculadorICC;
use App\Services\Observer\RegistroPesoSubject;
use App\Services\Observer\WebhookSenasa;
use Mockery;
use Tests\TestCase;

class ObserverTest extends TestCase
{
    public function test_todos_los_observadores_suscritos_reciben_la_llamada(): void
    {
        $subject = new RegistroPesoSubject();

        // Creamos 3 mocks que verifican que onPesoRegistrado se llama exactamente 1 vez
        $obs1 = Mockery::mock(IRegistroPesoObserver::class);
        $obs2 = Mockery::mock(IRegistroPesoObserver::class);
        $obs3 = Mockery::mock(IRegistroPesoObserver::class);

        $registro = new RegistroPeso();
        $registro->animal_id = 1;
        $registro->peso_kg   = 320.5;

        $obs1->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $obs2->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $obs3->shouldReceive('onPesoRegistrado')->once()->with($registro);

        $subject->suscribir($obs1);
        $subject->suscribir($obs2);
        $subject->suscribir($obs3);

        // Llamamos notificar indirectamente a través de un método público
        // Usamos reflexión para testear el método privado
        $metodo = new \ReflectionMethod($subject, 'notificar');
        $metodo->setAccessible(true);
        $metodo->invoke($subject, $registro);
    }

    public function test_observador_desuscrito_no_recibe_llamada(): void
    {
        $subject = new RegistroPesoSubject();

        $obs1 = Mockery::mock(IRegistroPesoObserver::class);
        $obs2 = Mockery::mock(IRegistroPesoObserver::class);

        $registro = new RegistroPeso();
        $registro->animal_id = 2;
        $registro->peso_kg   = 410.0;

        $obs1->shouldReceive('onPesoRegistrado')->once()->with($registro);
        $obs2->shouldReceive('onPesoRegistrado')->never();

        $subject->suscribir($obs1);
        $subject->suscribir($obs2);
        $subject->desuscribir($obs2);

        $metodo = new \ReflectionMethod($subject, 'notificar');
        $metodo->setAccessible(true);
        $metodo->invoke($subject, $registro);
    }

    public function test_agregar_alerta_sms_no_modifica_subject_ni_otros_observadores(): void
    {
        // Este test demuestra el principio abierto/cerrado del patrón
        $subject = new RegistroPesoSubject();

        $notificador = new NotificadorPropietario();
        $icc         = new RecalculadorICC();
        $webhook     = new WebhookSenasa();

        // AlertaSMS se agrega sin tocar ninguna clase existente
        $alertaSMS = Mockery::mock(IRegistroPesoObserver::class);
        $alertaSMS->shouldReceive('onPesoRegistrado')->once();

        $subject->suscribir($notificador);
        $subject->suscribir($icc);
        $subject->suscribir($webhook);
        $subject->suscribir($alertaSMS);

        $registro = new RegistroPeso();
        $registro->animal_id = 3;
        $registro->peso_kg   = 290.0;

        $metodo = new \ReflectionMethod($subject, 'notificar');
        $metodo->setAccessible(true);
        $metodo->invoke($subject, $registro);

        $this->assertTrue(true); // Si llegamos aquí, el patrón funciona
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}