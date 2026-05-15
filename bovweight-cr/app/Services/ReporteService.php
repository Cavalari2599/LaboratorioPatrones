<?php

namespace App\Services;

use App\Contracts\IAnimalRepository;

class ReporteService
{
    public function __construct(
        private readonly IAnimalRepository $animales
    ) {}

    public function generarPorRancho(int $ranchoId): array
    {
        // No sabe nada de Eloquent, solo habla con la interfaz
        $animales = $this->animales->findAllByRancho($ranchoId);

        return $this->calcularEstadisticas($animales);
    }

    private function calcularEstadisticas(array $animales): array
    {
        if (empty($animales)) {
            return ['total' => 0, 'peso_promedio_kg' => 0.0];
        }

        $pesos = array_map(function ($animal) {
            $ultimo = collect($animal->registrosPeso)->sortByDesc('created_at')->first();
            return $ultimo ? (float) $ultimo->peso_kg : 0.0;
        }, $animales);

        return [
            'total'           => count($animales),
            'peso_promedio_kg' => round(array_sum($pesos) / count($pesos), 2),
            'peso_maximo_kg'  => max($pesos),
            'peso_minimo_kg'  => min($pesos),
        ];
    }
}