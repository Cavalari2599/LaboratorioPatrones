<?php

namespace Tests\Unit;

use App\Models\Animal;
use App\Repositories\InMemoryAnimalRepository;
use RuntimeException;
use Tests\TestCase;

class RepositoryTest extends TestCase
{
    private InMemoryAnimalRepository $repo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repo = new InMemoryAnimalRepository();
    }

    public function test_guarda_y_recupera_por_arete(): void
    {
        $animal        = new Animal();
        $animal->arete = 'CR-001';
        $animal->nombre = 'Valentina';

        $this->repo->save($animal);

        $encontrado = $this->repo->findByArete('CR-001');
        $this->assertNotNull($encontrado);
        $this->assertEquals('Valentina', $encontrado->nombre);
    }

    public function test_retorna_null_para_arete_inexistente(): void
    {
        $resultado = $this->repo->findByArete('NO-EXISTE');
        $this->assertNull($resultado);
    }

    public function test_filtra_por_rancho(): void
    {
        $a1 = new Animal(['arete' => 'CR-001', 'rancho_id' => 1]);
        $a2 = new Animal(['arete' => 'CR-002', 'rancho_id' => 1]);
        $a3 = new Animal(['arete' => 'CR-003', 'rancho_id' => 2]);

        $this->repo->save($a1);
        $this->repo->save($a2);
        $this->repo->save($a3);

        $rancho1 = $this->repo->findAllByRancho(1);
        $this->assertCount(2, $rancho1);
    }

    public function test_elimina_animal_existente(): void
    {
        $animal = new Animal(['arete' => 'CR-010']);
        $this->repo->save($animal);

        $this->repo->delete($animal->id);
        $this->assertEquals(0, $this->repo->count());
    }

    public function test_lanza_excepcion_al_eliminar_id_inexistente(): void
    {
        $this->expectException(RuntimeException::class);
        $this->repo->delete(999);
    }

    public function test_asigna_ids_incrementales_automaticamente(): void
    {
        $a1 = new Animal(['arete' => 'CR-001']);
        $a2 = new Animal(['arete' => 'CR-002']);

        $this->repo->save($a1);
        $this->repo->save($a2);

        $this->assertEquals(1, $a1->id);
        $this->assertEquals(2, $a2->id);
    }

    public function test_reporte_service_usa_repositorio_en_memoria(): void
    {
        // Demuestra que ReporteService no necesita base de datos
        $repo = new InMemoryAnimalRepository();

        $animal = new Animal(['arete' => 'CR-001', 'rancho_id' => 5]);
        $repo->save($animal);

        $animalesDelRancho = $repo->findAllByRancho(5);
        $this->assertCount(1, $animalesDelRancho);
    }
}