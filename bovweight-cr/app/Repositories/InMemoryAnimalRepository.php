<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Models\Animal;
use RuntimeException;

class InMemoryAnimalRepository implements IAnimalRepository
{
    /** @var Animal[] */
    private array $animales = [];
    private int   $nextId   = 1;

    public function findByArete(string $arete): ?Animal
    {
        foreach ($this->animales as $animal) {
            if ($animal->arete === $arete) {
                return $animal;
            }
        }
        return null;
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return array_values(
            array_filter(
                $this->animales,
                fn(Animal $a) => (int) $a->rancho_id === $ranchoId
            )
        );
    }

    public function save(Animal $animal): void
    {
        // Asigna ID si es nuevo
        if (empty($animal->id)) {
            $animal->id = $this->nextId++;
        }
        $this->animales[$animal->id] = $animal;
    }

    public function delete(int $id): void
    {
        if (!isset($this->animales[$id])) {
            throw new RuntimeException("Animal con id {$id} no encontrado.");
        }
        unset($this->animales[$id]);
    }

    // Helper útil en tests para ver el estado interno
    public function count(): int
    {
        return count($this->animales);
    }
}