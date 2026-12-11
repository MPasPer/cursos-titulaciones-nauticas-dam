<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class AuditoriaLocalTest extends TestCase
{
    private const URL = '/mi-cuenta/auditoria-local';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('CREATE TABLE v_auditoria_local_38 (usuario_id INTEGER, evento_id INTEGER, created_at TEXT, contexto_actuacion TEXT, grupo TEXT)');
        DB::table('v_auditoria_local_38')->insert(['usuario_id'=>3,'evento_id'=>4,'contexto_actuacion'=>'concesion_permiso','grupo'=>'prueba_ambito_a']);
    }

    public function test_visitante_es_dirigido_al_acceso(): void
    {
        $this->get(self::URL)->assertRedirect(route('acceso.formulario'));
    }

    public function test_cuenta_sin_concesion_recibe_403(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL.'?usuario_id=3')->assertForbidden();
    }

    public function test_muestra_eventos_de_la_cuenta_autorizada(): void
    {
        $this->withSession(['acceso.usuario'=>3])->get(self::URL)->assertOk()
            ->assertSeeText('concesion_permiso')->assertSeeText('prueba_ambito_a');
    }
}
