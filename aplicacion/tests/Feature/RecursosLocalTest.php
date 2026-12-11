<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class RecursosLocalTest extends TestCase
{
    private const URL='/empresas/prueba_ambito_a/recursos/';
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:','session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'centros'=>'id INTEGER PRIMARY KEY,empresa,nombre,nombre_comercial,descripcion,observaciones,updated_at',
            'buques'=>'id INTEGER PRIMARY KEY,empresa,nombre,matricula,modelo,fabricante,descripcion,observaciones,updated_at',
            'usuarios'=>'id INTEGER,username',
            'v_perfiles_escritorio_local_52'=>'usuario_id INTEGER,empresa,perfil',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo,padre_id INTEGER,activo INTEGER DEFAULT 1,deleted_at',
            'auditorias'=>'actor_id,referencia_actor,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at'
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        foreach (['centro'=>'centros','buque'=>'buques'] as $singular=>$tabla) {
            DB::statement("CREATE VIEW v_recursos_{$singular}_local_63 AS SELECT * FROM $tabla");
            DB::table($tabla)->insert(['id'=>1,'empresa'=>'prueba_ambito_a','nombre'=>'Recurso A']);
            DB::table($tabla)->insert(['id'=>2,'empresa'=>'prueba_ambito_b','nombre'=>'Recurso B']);
        }
        DB::statement("INSERT INTO usuarios VALUES(2,'gestor')");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(2,'prueba_ambito_a','gestor')");
        foreach (['0110000002','0113000001','0118000001'] as $codigo) {
            $grupo=DB::table('tipos')->insertGetId(['codigo'=>substr($codigo,0,6)]);
            DB::table('tipos')->insert(['codigo'=>$codigo,'padre_id'=>$grupo]);
        }
    }

    public function test_catalogos_y_guardado_de_ambas_fichas(): void
    {
        $this->withSession(['acceso.usuario'=>2]);
        foreach (['centros','buques'] as $tabla) {
            $url=self::URL.$tabla;
            $this->get($url)->assertOk()->assertSee('Recurso A')->assertDontSee('Recurso B');
            $sello=$this->get($url.'/1')->assertOk()->viewData('sello');
            $this->post($url.'/1',['sello'=>$sello,'nombre'=>'Ficha revisada'])->assertRedirect($url.'/1');
            $this->assertDatabaseHas($tabla,['id'=>1,'nombre'=>'Ficha revisada']);
            $this->post($url.'/1',['sello'=>$sello,'nombre'=>'Otro'])->assertStatus(409);
        }
        $this->assertDatabaseCount('auditorias',2);
    }

    public function test_sesion_rol_y_empresa(): void
    {
        $this->get(self::URL.'centros')->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>3])->get(self::URL.'centros/1')->assertForbidden();
        $this->withSession(['acceso.usuario'=>2])->get(self::URL.'centros/2')->assertNotFound();
        $this->post(self::URL.'buques/2',['nombre'=>'Cambio'])->assertNotFound();
    }
}
