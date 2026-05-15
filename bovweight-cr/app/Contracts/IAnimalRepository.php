<?php

namespace App\Contracts;

use App\Models\Animal;

interface IAnimalRepository
{
    /**
     * Busca un animal por su número de arete.
     * Retorna null si no existe.
     */
    public function findByArete(string $arete): ?Animal;

    /**
     * Retorna todos los animales de un rancho con sus registros de peso.
     *
     * @return Animal[]
     */
    public function findAllByRancho(int $ranchoId): array;

    /**
     * Inserta o actualiza el animal en la persistencia.
     */
    public function save(Animal $animal): void;

    /**
     * Elimina el animal por su ID.
     */
    public function delete(int $id): void;
}