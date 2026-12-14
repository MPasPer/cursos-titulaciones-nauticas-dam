<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class AlumnadoActaLocalTest extends TestCase
{
    private const URL = '/empresas/prueba_ambito_a/actas/5/alumnado';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'personas'=>'id INTEGER PRIMARY KEY,numero_documento TEXT',
            'datos_previos_alumno_local_62'=>'persona_id INTEGER PRIMARY KEY,codigo_alumno,observaciones_academicas',
            'actas'=>'id INTEGER PRIMARY KEY',
            'v_actas_alumnado_local_61'=>'usuario_id INTEGER,empresa,acta_id INTEGER,nombre,referencia,ejercicio_referencia,estado',
            'v_personas_alumnado_local_61'=>'empresa,id INTEGER,nombre',
            'alumnos'=>'id INTEGER PRIMARY KEY,codigo_alumno UNIQUE,observaciones_academicas,activo INTEGER DEFAULT 1,deleted_at',
            'alumnos_acta'=>'id INTEGER PRIMARY KEY,alumno_id INTEGER,acta_id INTEGER,estado_participacion_id INTEGER,observaciones,referencia_condiciones,contexto_incorporacion,updated_at,activo INTEGER DEFAULT 1,deleted_at',
            'usuarios'=>'id INTEGER,username',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo,padre_id INTEGER,activo INTEGER DEFAULT 1,deleted_at',
            'auditorias'=>'actor_id,referencia_actor,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        DB::statement("CREATE VIEW v_alumnado_acta_local_60 AS SELECT aa.acta_id,p.id,p.nombre FROM alumnos_acta aa JOIN v_personas_alumnado_local_61 p ON p.id=aa.alumno_id WHERE aa.activo=1");
        DB::statement("INSERT INTO actas VALUES(5)");
        DB::statement("INSERT INTO personas VALUES(3,'DOC-ENSAYO'),(9,'DOC-AJENO')");
        DB::statement("INSERT INTO usuarios VALUES(2,'gestor')");
        DB::statement("INSERT INTO v_actas_alumnado_local_61 VALUES(2,'prueba_ambito_a',5,'Ensayo','R-25',2025,'Borrador')");
        DB::statement("INSERT INTO v_personas_alumnado_local_61 VALUES('prueba_ambito_a',3,'Alumna del ensayo'),('prueba_ambito_b',9,'Otra persona')");
        foreach (['2000030001','0110000001','0110000002','0113000001','0118000001'] as $codigo) {
            $prefijo=substr($codigo,0,6);
            $grupo=DB::table('tipos')->where('codigo',$prefijo)->value('id') ?? DB::table('tipos')->insertGetId(['codigo'=>$prefijo]);
            DB::table('tipos')->insert(['codigo'=>$codigo,'padre_id'=>$grupo]);
        }
    }

    public function test_documento_visible_en_el_selector_y_en_la_participacion(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->assertSeeText('Alumna del ensayo · DOC-ENSAYO')->assertDontSee('DOC-AJENO');
        $this->post(self::URL,['accion'=>'incorporar','persona'=>3,'sello'=>$this->sello()])->assertRedirect();
        $this->get(self::URL)->assertOk()->assertSeeText('Alumna del ensayo · DOC-ENSAYO')->assertSee('buscar-incorporados');
    }

    private function sello(): string
    {
        return $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->viewData('sello');
    }

    public function test_alta_en_borrador_edicion_y_baja_en_activa(): void
    {
        $alta=['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>3];
        $this->post(self::URL,$alta)->assertRedirect(self::URL);
        $this->post(self::URL,$alta)->assertStatus(409);
        DB::table('v_actas_alumnado_local_61')->update(['estado'=>'Abierta']);
        $this->post(self::URL,['accion'=>'editar','participacion'=>1,'sello'=>$this->sello(),'observaciones'=>'Grupo de tarde'])->assertRedirect(self::URL);
        $this->assertDatabaseHas('alumnos_acta',['id'=>1,'observaciones'=>'Grupo de tarde']);
        $this->post(self::URL,['accion'=>'retirar','participacion'=>1,'confirmar'=>1,'sello'=>$this->sello()])->assertRedirect(self::URL);
        $this->assertDatabaseHas('alumnos_acta',['id'=>1,'activo'=>0]);
        $this->assertDatabaseHas('alumnos',['id'=>3,'activo'=>1]);
        $this->assertDatabaseCount('auditorias',3);
    }

    public function test_alta_desde_activa_y_duplicado(): void
    {
        DB::table('v_actas_alumnado_local_61')->update(['estado'=>'Abierta']);
        $this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertSee('Crear una Persona')->assertSee('desde_alumnado');
        $this->post(self::URL,['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>3])->assertRedirect(self::URL);
        $this->post(self::URL,['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>3])->assertSessionHasErrors('persona');
        $this->assertDatabaseCount('alumnos_acta',1);
    }

    public function test_acceso_y_empresa(): void
    {
        $this->get(self::URL)->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>9])->get(self::URL)->assertNotFound();
        $this->post(self::URL,['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>9])->assertNotFound();
        $this->assertDatabaseCount('alumnos',0);
    }

    public function test_auditoria_obligatoria(): void
    {
        DB::table('tipos')->where('codigo','0118000001')->update(['activo'=>0]);
        $this->post(self::URL,['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>3])->assertStatus(409);
        $this->assertDatabaseCount('alumnos',0);
        $this->assertDatabaseCount('alumnos_acta',0);
    }

    public function test_incorporar_transfiere_los_datos_academicos(): void
    {
        DB::table('datos_previos_alumno_local_62')->insert(['persona_id'=>3,'codigo_alumno'=>'AL-62','observaciones_academicas'=>'Curso anterior']);
        $this->post(self::URL,['accion'=>'incorporar','sello'=>$this->sello(),'persona'=>3])->assertRedirect(self::URL);
        $this->assertDatabaseHas('alumnos',['id'=>3,'codigo_alumno'=>'AL-62','observaciones_academicas'=>'Curso anterior']);
        $this->assertDatabaseCount('datos_previos_alumno_local_62',0);
    }
}
