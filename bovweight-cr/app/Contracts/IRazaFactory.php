<?php

namespace App\Contracts;

use App\Models\Raza;

interface IRazaFactory
{
    /**
     * Crea y retorna una instancia de la raza correspondiente al nombre dado.
     * Lanza una excepción si la raza no está registrada.
     */
    public function create(string $nombreRaza): Raza;
}