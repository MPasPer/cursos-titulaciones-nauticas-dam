<?php

namespace Tests\Feature;

use App\Http\Controllers\PlanificacionBorradorController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class PlanificacionBorradorTest extends TestCase
{
    private const URL = '/empresas/prueba_ambito_a/actas/borradores/3/planificacion';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'actas'=>'id INTEGER PRIMARY KEY,nombre,motivo_iniciativa,updated_at',
            'v_preparacion_acta_local_39'=>'usuario_id INTEGER,empresa',
            'v_borradores_actas_local_41'=>'usuario_id INTEGER,empresa,acta_id INTEGER,participacion_id INTEGER,empresa_nombre,ejercicio_referencia,referencia,nombre,estado,titulo,plantilla_origen_id,procedencia_iniciativa,contexto_condiciones',
            'revisiones_plan_acta_local_58'=>'acta_id INTEGER,revision INTEGER,actor_id INTEGER,nombre,registrado_at,'.implode(',',array_keys(PlanificacionBorradorController::CAMPOS)).',PRIMARY KEY(acta_id,revision)',
            'usuarios'=>'id INTEGER PRIMARY KEY,username',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo TEXT,padre_id INTEGER,activo INTEGER DEFAULT 1,deleted_at',
            'auditorias'=>'actor_id,referencia_actor,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        DB::statement("INSERT INTO actas VALUES(3,'Curso inicial','Motivo','2026-01-01')");
        DB::statement("INSERT INTO usuarios VALUES(2,'gestor')");
        DB::statement("INSERT INTO v_preparacion_acta_local_39 VALUES(2,'prueba_ambito_a')");
        DB::statement("INSERT INTO v_borradores_actas_local_41 VALUES(2,'prueba_ambito_a',3,NULL,'Empresa A',2025,'R-25','Curso inicial','Borrador',NULL,4,'Origen','Condición inicial')");
        foreach (['0110000002','0113000001','0118000001'] as $codigo) {
            $g=DB::table('tipos')->insertGetId(['codigo'=>substr($codigo,0,6)]);
            DB::table('tipos')->insert(['codigo'=>$codigo,'padre_id'=>$g]);
        }
        DB::statement("CREATE TABLE v_decision_acta_local_59 (usuario_id INTEGER,empresa,acta_id INTEGER,titulo_codigo,principales INTEGER,centro)");
        DB::statement("INSERT INTO v_decision_acta_local_59 VALUES (2,'prueba_ambito_a',3,'ensayo_cu009_40',1,'Centro A')");
        DB::statement("CREATE TABLE v_alumnado_acta_local_60 (acta_id INTEGER,id INTEGER,nombre)");
        DB::statement("CREATE TABLE v_instructores_empresa_local_60 (empresa,id INTEGER,nombre)");
        DB::statement("CREATE TABLE actas_instructores (id INTEGER PRIMARY KEY,acta_id INTEGER,instructor_id INTEGER,funcion_id INTEGER,es_responsable INTEGER,contexto_participacion,referencia_condiciones,referencia_fuente,fundamento_registro,activo INTEGER DEFAULT 1)");
        DB::statement("CREATE VIEW v_equipo_acta_local_60 AS SELECT ai.acta_id, ai.id asignacion,ai.instructor_id,i.nombre instructor FROM actas_instructores ai JOIN v_instructores_empresa_local_60 i ON i.id=ai.instructor_id WHERE ai.activo=1");
        DB::statement("CREATE TABLE v_fuentes_local_60 (id INTEGER,nombre,codigo,orden INTEGER)");
        DB::statement("CREATE TABLE fuentes_revision_plan_local_60 (acta_id INTEGER,revision INTEGER,tipo_id INTEGER)");
        DB::statement("INSERT INTO v_instructores_empresa_local_60 VALUES ('prueba_ambito_a',8,'Docente A'),('prueba_ambito_b',9,'Docente B')");
        $g=DB::table('tipos')->insertGetId(['codigo'=>'211401']);
        DB::table('tipos')->insert(['codigo'=>'2114010001','padre_id'=>$g]);
    }

    public function test_restringe_sesion_empresa_y_acta(): void
    {
        $this->get(self::URL)->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>9])->post(self::URL)->assertForbidden();
        $this->withSession(['acceso.usuario'=>2])->get(str_replace('ambito_a','ambito_b',self::URL))->assertForbidden();
        $this->get(str_replace('/3/','/4/',self::URL))->assertNotFound();
    }

    public function test_recupera_propuesta_y_conserva_cambios_en_revision(): void
    {
        $respuesta=$this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->assertSee('Condición inicial')->assertSee('Pendiente de identificar');
        $datos=['sello'=>$respuesta->viewData('sello'),'nombre'=>'Curso adaptado','condiciones'=>'Sesiones de tarde','pendientes'=>'Confirmar instructor'];
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('actas',['id'=>3,'nombre'=>'Curso adaptado']);
        $this->assertDatabaseHas('revisiones_plan_acta_local_58',['revision'=>1,'condiciones'=>'Sesiones de tarde']);
        $this->assertDatabaseHas('auditorias',['referencia_fuente'=>'gestor · R-25']);
        $this->get(self::URL)->assertOk()->assertSee('Sesiones de tarde')->assertSee('Condición inicial')->assertSee('Confirmar instructor');
        $this->post(self::URL,$datos)->assertStatus(409);
        $this->assertDatabaseCount('revisiones_plan_acta_local_58',1);
    }

    public function test_auditoria_incompleta_revierte_cabecera_y_revision(): void
    {
        $sello=$this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->viewData('sello');
        DB::table('tipos')->where('codigo','0118000001')->update(['activo'=>0]);
        $this->post(self::URL,['nombre'=>'Cambio','sello'=>$sello])->assertStatus(409);
        $this->assertDatabaseHas('actas',['id'=>3,'nombre'=>'Curso inicial']);
        $this->assertDatabaseCount('revisiones_plan_acta_local_58',0);
    }

    public function test_asigna_instructor_muestra_alumnado_y_admite_fuentes_opcionales(): void
    {
        DB::statement("INSERT INTO v_alumnado_acta_local_60 VALUES (3,10,'Alumna A'),(4,20,'Alumna B')");
        $pagina=$this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->assertSee('Alumna A')->assertDontSee('Alumna B')->assertSee('Centro A');
        $datos=['sello'=>$pagina->viewData('sello'),'nombre'=>'Ensayo','instructor_id'=>8];
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('actas_instructores',['instructor_id'=>8,'activo'=>1]);
        $this->assertDatabaseHas('revisiones_plan_acta_local_58',['revision'=>1,'fuente'=>null]);
        $datos['sello']=$this->get(self::URL)->viewData('sello');
        $datos['instructor_id']=9;
        $this->post(self::URL,$datos)->assertSessionHasErrors('instructor_id');
        $this->assertDatabaseCount('revisiones_plan_acta_local_58',1);
    }

    public function test_guarda_varias_fuentes_del_catalogo_por_revision(): void
    {
        DB::statement("INSERT INTO v_fuentes_local_60 VALUES(7,'BOE','2306000001',1),(8,'Resolución oficial','2306000002',2)");
        $sello=$this->withSession(['acceso.usuario'=>2])->get(self::URL)->viewData('sello');
        $datos=['nombre'=>'Ensayo','sello'=>$sello,'fuentes'=>[7,99]];
        $this->post(self::URL,$datos)->assertSessionHasErrors('fuentes');
        $datos['fuentes']=[7,8];
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseCount('fuentes_revision_plan_local_60',2);
    }
}
