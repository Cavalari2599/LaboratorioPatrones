<?php

namespace App\Services\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // ICC = Índice de Condición Corporal
        // En producción aquí iría la fórmula real
        $icc = round($registro->peso_kg / 100, 2);

        Log::info("ICC recalculado para animal {$registro->animal_id}: {$icc}");
    }
}