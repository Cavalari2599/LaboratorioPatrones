<?php

namespace App\Models;

class Nelore extends Raza
{
    protected $table = 'razas';

    public function pesoPromedioAdulto(): float
    {
        return 480.0;
    }

    public function esAptaMejoramiento(): bool
    {
        return true;
    }
}