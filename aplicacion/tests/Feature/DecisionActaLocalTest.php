<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class DecisionActaLocalTest extends TestCase
{
    private const URL = '/empresas/prueba_ambito_a/actas/decision/5';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:','session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
          'actas'=>'id INTEGER PRIMARY KEY,nombre,referencia,ejercicio_referencia,estado_acta_id INTEGER,decision_realizacion INTEGER,fundamento_decision,preparacion_consolidada INTEGER,referencia_condiciones',
          'usuarios'=>'id INTEGER,username',
          'tipos'=>'id INTEGER PRIMARY KEY,codigo,padre_id INTEGER,activo INTEGER DEFAULT 1,deleted_at',
          'decisiones_preparacion_local_59'=>'id INTEGER PRIMARY KEY,acta_id INTEGER,usuario_id INTEGER,realizar INTEGER,fundamento,contexto',
          'revisiones_plan_acta_local_58'=>'acta_id INTEGER,revision INTEGER,condiciones,fuente,teoria,examen,practicas',
          'auditorias'=>'actor_id,referencia_actor,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        foreach (['2000000002','0110000002','0113000001','0118000001'] as $codigo) {
            $grupo=DB::table('tipos')->insertGetId(['codigo'=>substr($codigo,0,6)]);
            DB::table('tipos')->insert(['codigo'=>$codigo,'padre_id'=>$grupo]);
        }
        DB::statement("INSERT INTO usuarios VALUES (2,'gestor')");
        DB::statement("INSERT INTO actas VALUES (5,'Ensayo','ENS-25',2025,0,NULL,NULL,0,NULL)");
        DB::statement("ALTER TABLE actas ADD codigo TEXT");
        DB::statement("CREATE VIEW v_preparacion_acta_local_39 AS SELECT 2 usuario_id,'prueba_ambito_a' empresa");
        DB::statement("CREATE VIEW v_decision_acta_local_59 AS SELECT p.*,a.*,a.id acta_id, CASE WHEN preparacion_consolidada=1 THEN '2000000002' ELSE '2000000001' END estado_codigo,'Ensayo' titulo,'ensayo_cu009_40' titulo_codigo,1 principales,'Centro A' centro FROM actas a CROSS JOIN v_preparacion_acta_local_39 p");
        DB::statement("CREATE TABLE v_equipo_acta_local_60 (acta_id INTEGER,asignacion INTEGER,instructor_id INTEGER,instructor)");
        DB::statement("INSERT INTO v_equipo_acta_local_60 VALUES(5,1,8,'Docente A')");
        DB::statement("CREATE TABLE v_alumnado_acta_local_60 (acta_id INTEGER,id INTEGER,nombre)");
    }

    private function formulario(): array
    {
        return ['sello'=>$this->withSession(['acceso.usuario'=>2])->get(self::URL)->assertOk()->viewData('sello'),
            'fundamento'=>'Revisión del ensayo','decision'=>'realizar','impedimentos'=>'revisados'];
    }

    public function test_sesion_y_ambito(): void
    {
        $this->get(self::URL)->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>7])->get(self::URL)->assertNotFound();
        $this->withSession(['acceso.usuario'=>2])->get(str_replace('ambito_a','ambito_b',self::URL))->assertNotFound();
    }

    public function test_decision_negativa_conserva_el_borrador(): void
    {
        $datos=$this->formulario();
        $datos['decision']='no_realizar';
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('actas',['id'=>5,'decision_realizacion'=>0,'preparacion_consolidada'=>0]);
    }

    public function test_abre_desde_ficha_sin_revision_de_planificacion(): void
    {
        DB::table('actas')->where('id',5)->update(['codigo'=>'CURSO-103','referencia_condiciones'=>'Condiciones propias']);
        $datos=$this->formulario();
        $this->get(self::URL)->assertSeeText('CURSO-103')->assertDontSeeText('Planificación guardada');
        $this->post(self::URL,$datos)->assertRedirect(self::URL)->assertSessionHas('estado','Acta activa.');
        $this->assertDatabaseHas('actas',['id'=>5,'preparacion_consolidada'=>1,'referencia_condiciones'=>'Condiciones propias']);
        $this->assertDatabaseHas('auditorias',['referencia_fuente'=>'gestor · CURSO-103']);
        $this->assertDatabaseCount('revisiones_plan_acta_local_58',0);
        $this->assertDatabaseCount('decisiones_preparacion_local_59',1);
    }

    public function test_sin_confirmacion_de_impedimentos_sigue_en_borrador(): void
    {
        $datos=$this->formulario();
        unset($datos['impedimentos']);
        $this->post(self::URL,$datos)->assertSessionHasErrors('decision');
        $this->assertDatabaseHas('actas',['id'=>5,'preparacion_consolidada'=>0]);
        $this->assertDatabaseCount('decisiones_preparacion_local_59',0);
    }

    public function test_apertura_historico_y_reenvio(): void
    {
        DB::statement("INSERT INTO revisiones_plan_acta_local_58 VALUES (5,1,NULL,NULL,NULL,NULL,NULL)");
        $datos=$this->formulario();
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('actas',['id'=>5,'decision_realizacion'=>1,'preparacion_consolidada'=>1]);
        $this->assertDatabaseHas('auditorias',['referencia_fuente'=>'gestor · ENS-25']);
        $this->get('/empresas/prueba_ambito_a/actas/abiertas')->assertOk()->assertSee('ENS-25');
        $this->post(self::URL,$datos)->assertStatus(409);
        $this->assertDatabaseCount('decisiones_preparacion_local_59',1);
    }

    public function test_cambio_de_plan_y_auditoria_incompleta(): void
    {
        $datos=$this->formulario();
        DB::statement("INSERT INTO revisiones_plan_acta_local_58 VALUES (5,1,'Programa previsto','Guía','Mañanas','Junio','Motor')");
        $this->post(self::URL,$datos)->assertStatus(409);
        $datos=$this->formulario();
        DB::table('tipos')->where('codigo','0118000001')->update(['activo'=>0]);
        $this->post(self::URL,$datos)->assertStatus(409);
        $this->assertDatabaseCount('decisiones_preparacion_local_59',0);
        $this->assertDatabaseHas('actas',['id'=>5,'preparacion_consolidada'=>0]);
    }

    public function test_no_abre_sin_instructor_principal(): void
    {
        DB::statement("DELETE FROM v_equipo_acta_local_60");
        DB::statement("INSERT INTO revisiones_plan_acta_local_58 VALUES(5,1,NULL,NULL,NULL,NULL,NULL)");
        $this->post(self::URL,$this->formulario())->assertSessionHasErrors('decision');
        $this->assertDatabaseCount('decisiones_preparacion_local_59',0);
    }
}
