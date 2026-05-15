<?php

namespace App\Models;

class Brahman extends Raza
{
    protected $table = 'razas';

    public function pesoPromedioAdulto(): float
    {
        return 500.0; // kg
    }

    public function esAptaMejoramiento(): bool
    {
        return true;
    }
}