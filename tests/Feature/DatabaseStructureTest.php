<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_ferias_table_has_limite_socios_column(): void
    {
        $this->assertTrue(Schema::hasColumn('ferias', 'limite_socios'));
    }

    public function test_cursos_table_has_estado_instead_of_activo(): void
    {
        $this->assertFalse(Schema::hasColumn('cursos', 'activo'));
        $this->assertTrue(Schema::hasColumn('cursos', 'estado'));
    }
}
