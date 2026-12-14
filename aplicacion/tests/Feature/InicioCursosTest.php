<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class InicioCursosTest extends TestCase
{
    public function test_inicio_publico_no_consulta_la_base_ni_publica_datos_del_entorno(): void
    {
        config(['session.driver' => 'array', 'cache.default' => 'array', 'app.name' => 'Cursos de prueba']);
        DB::shouldReceive('connection')->never();
        $this->get('/')
            ->assertOk()
            ->assertSee('Cursos de prueba')
            ->assertSee('Gestión de cursos y titulaciones náuticas')
            ->assertSeeText('Selecciona la empresa')
            ->assertSee('action="'.route('acceso.formulario').'"', false)
            ->assertDontSee('cursos_nauticos_pruebas')
            ->assertDontSee('cursos_app')
            ->assertDontSee('FAVM')
            ->assertDontSee('type="password"', false);
    }
}
