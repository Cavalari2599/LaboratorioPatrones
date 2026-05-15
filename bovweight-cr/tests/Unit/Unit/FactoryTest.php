<?php

namespace Tests\Unit;

use App\Models\Angus;
use App\Models\Brahman;
use App\Models\Nelore;
use App\Services\Factory\RazaFactory;
use InvalidArgumentException;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    private RazaFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->factory = new RazaFactory();
    }

    public function test_crea_brahman_correctamente(): void
    {
        $raza = $this->factory->create('brahman');
        $this->assertInstanceOf(Brahman::class, $raza);
    }

    public function test_crea_nelore_correctamente(): void
    {
        $raza = $this->factory->create('nelore');
        $this->assertInstanceOf(Nelore::class, $raza);
    }

    public function test_crea_angus_correctamente(): void
    {
        $raza = $this->factory->create('angus');
        $this->assertInstanceOf(Angus::class, $raza);
    }

    public function test_es_case_insensitive(): void
    {
        $raza = $this->factory->create('BRAHMAN');
        $this->assertInstanceOf(Brahman::class, $raza);
    }

    public function test_lanza_excepcion_para_raza_desconocida(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->factory->create('holandes');
    }

    public function test_retorna_instancias_distintas_cada_vez(): void
    {
        $raza1 = $this->factory->create('brahman');
        $raza2 = $this->factory->create('brahman');
        $this->assertNotSame($raza1, $raza2);
    }
}