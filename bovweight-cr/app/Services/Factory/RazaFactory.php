<?php

namespace App\Services\Factory;

use App\Contracts\IRazaFactory;
use App\Models\Angus;
use App\Models\Brahman;
use App\Models\Nelore;
use App\Models\Raza;
use InvalidArgumentException;

class RazaFactory implements IRazaFactory
{
    /**
     * Mapa de nombre → clase concreta.
     * Para agregar Angus (o cualquier raza futura) solo se toca este array.
     */
    private array $razas = [
        'brahman' => Brahman::class,
        'nelore'  => Nelore::class,
        'angus'   => Angus::class,
    ];

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower(trim($nombreRaza));

        if (!array_key_exists($clave, $this->razas)) {
            throw new InvalidArgumentException(
                "Raza '{$nombreRaza}' no registrada. Razas disponibles: "
                . implode(', ', array_keys($this->razas))
            );
        }

        $clase = $this->razas[$clave];
        return new $clase();
    }
}