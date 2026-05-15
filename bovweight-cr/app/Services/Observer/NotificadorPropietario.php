<?php

namespace App\Services\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class NotificadorPropietario implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // En producción aquí iría Mail::to(...)->send(...)
        Log::info("Propietario notificado: animal {$registro->animal_id} pesó {$registro->peso_kg} kg.");
    }
}