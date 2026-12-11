<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class AlcanceActasSesionTest extends TestCase
{
    private const A = '/mi-cuenta/alcance-actas/prueba_ambito_a';
    private const B = '/mi-cuenta/alcance-actas/prueba_ambito_b';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);
        DB::purge('sqlite');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
    }

    public function test_las_dos_direcciones_directas_piden_identificacion_sin_sesion(): void
    {
        foreach ([self::A, self::B] as $url) {
            $this->get($url)->assertRedirect(route('acceso.formulario'));
        }
    }

    public function test_la_misma_sesion_consulta_a_y_b_con_distintos_resultados(): void
    {
        DB::statement('CREATE TABLE usuarios (
            id INTEGER PRIMARY KEY, username TEXT, activo INTEGER, deleted_at TEXT,
            situacion_acceso_id INTEGER, bloqueado_hasta TEXT
        )');
        DB::statement('CREATE TABLE v_prueba_alcance_actas_32 (
            usuario_id INTEGER, empresa TEXT, permiso TEXT
        )');
        DB::table('usuarios')->insert(['id' => 7, 'username' => 'gestor_ensayo', 'activo' => 1]);
        DB::table('v_prueba_alcance_actas_32')->insert([
            ['usuario_id' => 7, 'empresa' => 'prueba_ambito_a', 'permiso' => 'acta_crear_preparar'],
            ['usuario_id' => 8, 'empresa' => 'prueba_ambito_b', 'permiso' => 'acta_crear_preparar'],
        ]);

        $this->withSession(['acceso.usuario' => 7]);
        $this->get(self::A, ['Accept' => 'text/html'])->assertOk()
            ->assertSeeText('Empresa A')->assertSeeText('gestor_ensayo')
            ->assertSeeText('Crear y preparar un Acta')->assertSessionHas('acceso.usuario', 7);
        $this->get(self::B, ['Accept' => 'text/html'])->assertOk()
            ->assertSeeText('Empresa B')->assertSeeText('gestor_ensayo')
            ->assertSeeText('0 operaciones')->assertDontSeeText('Crear y preparar un Acta')
            ->assertSessionHas('acceso.usuario', 7);
    }
}
