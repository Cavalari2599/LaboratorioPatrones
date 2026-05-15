<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    protected $fillable = [
        'arete',
        'nombre',
        'rancho_id',
        'raza',
        'fecha_nacimiento',
    ];

    public function registrosPeso(): HasMany
    {
        return $this->hasMany(RegistroPeso::class);
    }
}