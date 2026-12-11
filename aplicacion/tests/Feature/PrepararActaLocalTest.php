<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class PrepararActaLocalTest extends TestCase
{
    private const A = '/empresas/prueba_ambito_a/actas/preparar';
    private const B = '/empresas/prueba_ambito_b/actas/preparar';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        DB::statement('CREATE TABLE v_instructores_empresa_local_60(id INTEGER,nombre TEXT,empresa TEXT)');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('CREATE TABLE v_preparacion_acta_local_39 (usuario_id INTEGER, empresa TEXT)');
        DB::statement('CREATE TABLE titulos (id INTEGER PRIMARY KEY,nombre TEXT,abreviatura TEXT,descripcion TEXT,activo INTEGER,deleted_at TEXT)');
        DB::statement("CREATE TABLE v_plantillas_acta_local_51(empresa TEXT,id INTEGER,nombre TEXT,titulo_id INTEGER,titulo TEXT,contexto_reutilizacion TEXT,condiciones_materializacion TEXT,referencia_fuente TEXT)");
        DB::statement("INSERT INTO v_plantillas_acta_local_51 VALUES ('prueba_ambito_a',7,'Plantilla de ensayo',8,'Título de ensayo','Curso local','Revisar los datos','Fuente de ensayo')");
        DB::statement('CREATE TABLE v_tipos_alta_acta(id INTEGER, nombre TEXT, orden INTEGER, codigo TEXT)');
        DB::statement("CREATE TABLE v_fechas_planificables_acta(id INTEGER, nombre TEXT, orden INTEGER,codigo TEXT)");
        DB::statement("INSERT INTO v_fechas_planificables_acta VALUES(21,'Inicio',1,'2220000001')");
        DB::statement('CREATE TABLE tipos(id INTEGER PRIMARY KEY,padre_id INTEGER,codigo TEXT,nombre TEXT,orden INTEGER,activo INTEGER,deleted_at TEXT)');
        DB::statement("INSERT INTO tipos VALUES(20,NULL,'222000','Fechas',0,1,NULL),(21,20,'2220000001','Inicio',1,1,NULL)");
        foreach ([2,3] as $id) {
            DB::table('v_preparacion_acta_local_39')->insert(['usuario_id'=>$id,'empresa'=>'prueba_ambito_a']);
        }
        DB::table('titulos')->insert(['id'=>8,'nombre'=>'Patrón de Embarcaciones de Recreo','abreviatura'=>'PER','descripcion'=>'Texto extenso de atribuciones','activo'=>1]);
    }


    public function test_cabecera_y_fechas_en_un_formulario(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2030-12-31 23:30:00','UTC'));
        $this->withSession(['acceso.usuario'=>2])->get(self::A)->assertOk()
            ->assertSeeText('Guardar y continuar al Acta')->assertSeeText('Inicio')
            ->assertSee('value="2031"',false)->assertSee('name="referencia"',false)
            ->assertDontSeeText('Revisar datos')->assertDontSeeText('Dejar pendiente');
        $this->travelBack();
    }

    public function test_titulo_muestra_solo_nombre_y_nomenclatura(): void
    {
        DB::table('titulos')->insert(['id'=>9,'nombre'=>'Retirado','activo'=>0]);
        $this->withSession(['acceso.usuario'=>2])->get(self::A)->assertOk()
            ->assertSeeText('Patrón de Embarcaciones de Recreo · PER')
            ->assertDontSeeText('Texto extenso de atribuciones')->assertDontSeeText('Retirado');
    }

    public function test_preparar_con_plantilla_recupera_datos(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::A.'?modo=plantillas')->assertSeeText('Plantilla de ensayo');
        $this->post(self::A,['paso'=>'cargar_plantilla','plantilla_id'=>7])->assertOk()
            ->assertSeeText('Fuente de ensayo')->assertViewHas('campos',fn($c)=>$c['nombre']==='Plantilla de ensayo' && $c['titulo_id']==='8');
    }

    public function test_autorizacion_de_consulta_y_envio(): void
    {
        $this->get(self::A)->assertRedirect(route('acceso.formulario'));
        $this->withSession(['acceso.usuario'=>1])->get(self::A)->assertForbidden();
        foreach ([2,3] as $actor) {
            $this->withSession(['acceso.usuario'=>$actor])->get(self::A)->assertOk();
            $this->get(self::B)->assertForbidden();
            $this->post(self::B,['paso'=>'cargar_plantilla','plantilla_id'=>7])->assertForbidden();
        }
    }
}
