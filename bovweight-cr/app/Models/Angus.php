<?php

namespace App\Models;

class Angus extends Raza
{
    protected $table = 'razas';

    public function pesoPromedioAdulto(): float
    {
        return 550.0;
    }

    public function esAptaMejoramiento(): bool
    {
        return false; // recién agregada por SENASA
    }
}