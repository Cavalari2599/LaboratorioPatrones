<?php

namespace App\Services\Observer;

use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookSenasa implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        // En producción descomentá la llamada HTTP real
        // Http::post('https://api.senasa.go.cr/webhook/peso', [
        //     'animal_id' => $registro->animal_id,
        //     'peso_kg'   => $registro->peso_kg,
        //     'fecha'     => $registro->fecha,
        // ]);

        Log::info("Webhook SENASA disparado para animal {$registro->animal_id}.");
    }
}