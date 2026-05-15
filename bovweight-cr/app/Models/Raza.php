<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class Raza extends Model
{
    protected $fillable = ['nombre', 'codigo_senasa'];

    // Cada raza concreta define su peso promedio adulto en kg
    abstract public function pesoPromedioAdulto(): float;

    // Cada raza define si es apta para el programa de mejoramiento
    abstract public function esAptaMejoramiento(): bool;

    public function getNombre(): string
    {
        return $this->nombre ?? static::class;
    }
}