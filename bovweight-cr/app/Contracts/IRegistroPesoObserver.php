<?php

namespace App\Contracts;

use App\Models\RegistroPeso;

interface IRegistroPesoObserver
{
    /**
     * Se ejecuta automáticamente cuando se registra un nuevo peso.
     */
    public function onPesoRegistrado(RegistroPeso $registro): void;
}