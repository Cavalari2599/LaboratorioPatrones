<?php

namespace App\Repositories;

use App\Contracts\IAnimalRepository;
use App\Models\Animal;

class EloquentAnimalRepository implements IAnimalRepository
{
    public function findByArete(string $arete): ?Animal
    {
        return Animal::where('arete', $arete)
            ->with('registrosPeso')
            ->first();
    }

    public function findAllByRancho(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->with('registrosPeso')
            ->get()
            ->all();
    }

    public function save(Animal $animal): void
    {
        $animal->save();
    }

    public function delete(int $id): void
    {
        Animal::destroy($id);
    }
}