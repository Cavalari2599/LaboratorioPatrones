<?php

namespace App\Services\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class AlertaSMS implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // Cuarto observador agregado sin tocar RegistroPesoSubject
        // ni ningún observador existente — eso demuestra el patrón
        Log::info("SMS enviado al propietario del animal {$registro->animal_id}.");
    }
}