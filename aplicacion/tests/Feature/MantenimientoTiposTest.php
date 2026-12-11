<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class MantenimientoTiposTest extends TestCase
{
    private const URL='/mi-cuenta/tipos/1/mantenimiento';
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'usuarios'=>'id INTEGER PRIMARY KEY,username',
            'v_empresas_usuario_64'=>'usuario_id INTEGER,codigo,principal INTEGER',
            'v_perfiles_escritorio_local_52'=>'usuario_id INTEGER,empresa,perfil',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo TEXT UNIQUE,nombre TEXT COLLATE NOCASE,descripcion,orden INTEGER DEFAULT 0,padre_id INTEGER,politica_id INTEGER,activo INTEGER DEFAULT 1,deleted_at',
            'politicas_tipo'=>'id INTEGER PRIMARY KEY,clave TEXT,activo INTEGER DEFAULT 1,deleted_at',
            'procedencias_tipo'=>'tipo_id,autor_id,modalidad_incorporacion,referencia_fuente,codigo_en_fuente,fundamento',
            'historial_config_local_64'=>'actor_id,destino_id,accion,detalle',
            'auditorias'=>'actor_id,referencia_actor,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        DB::statement("CREATE VIEW v_operaciones_admin_tipo_68 AS SELECT t.id AS tipo_id, op.operacion FROM tipos t CROSS JOIN (SELECT 'crear_hijo' AS operacion UNION ALL SELECT 'editar_nombre' AS operacion UNION ALL SELECT 'editar_descripcion' AS operacion UNION ALL SELECT 'reordenar' AS operacion UNION ALL SELECT 'cambiar_vigencia' AS operacion) op WHERE t.deleted_at IS NULL");
        foreach ([1=>'administrador_sistema',2=>'gestor'] as $id=>$rol) {
            DB::table('usuarios')->insert(['id'=>$id,'username'=>$rol]);
            DB::table('v_empresas_usuario_64')->insert(['usuario_id'=>$id,'codigo'=>'prueba_ambito_a','principal'=>1]);
            DB::table('v_perfiles_escritorio_local_52')->insert(['usuario_id'=>$id,'empresa'=>'prueba_ambito_a','perfil'=>$rol]);
        }
        DB::table('tipos')->insert(['id'=>1,'codigo'=>'211120','nombre'=>'Naturaleza']);
        DB::table('tipos')->insert(['id'=>2,'codigo'=>'2111200001','nombre'=>'Título','padre_id'=>1]);
        DB::table('tipos')->insert(['id'=>3,'codigo'=>'2111200002','nombre'=>'Licencia','padre_id'=>1,'activo'=>0]);
        foreach (['0110000001','0110000002','0113000001','0118000001'] as $c) DB::table('tipos')->insert(['nombre'=>'Auditoría','codigo'=>$c]);
        DB::table('politicas_tipo')->insert(['clave'=>'local_67_opcion']);
        $this->withSession(['acceso.usuario'=>1]);
    }
    private function datos(): array
    {
        return ['nombre'=>'Ejemplo de prueba','orden'=>5,'fundamento'=>'Verificación automatizada'];
    }
    public function test_alta_con_codigo_sin_reutilizar_y_procedencia(): void
    {
        $this->get(self::URL)->assertOk()->assertSee('Añadir tipo al grupo');
        $this->post(self::URL,$this->datos())->assertRedirect(self::URL);
        $this->assertDatabaseHas('tipos',['codigo'=>'2111200003','padre_id'=>1]);
        $this->assertDatabaseCount('procedencias_tipo',1);
        $this->assertDatabaseCount('historial_config_local_64',1);
        $this->assertDatabaseCount('auditorias',1);
        $this->post(self::URL,$this->datos())->assertSessionHasErrors('nombre');
    }
    public function test_edicion_conserva_identidad_y_detecta_pestana_antigua(): void
    {
        $opcion=$this->get(self::URL)->viewData('hijos')->first();
        $datos=['tipo'=>2,'nombre'=>'Título','revision'=>$opcion->revision]+$this->datos();
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('tipos',['id'=>2,'codigo'=>'2111200001','padre_id'=>1,'orden'=>5]);
        $this->post(self::URL,$datos)->assertConflict();
    }
    public function test_gestor_denegado_y_administrador_amplia_una_hoja(): void
    {
        $url='/mi-cuenta/tipos/2/mantenimiento';
        $this->withSession(['acceso.usuario'=>2])->post($url,$this->datos())->assertForbidden();
        $this->withSession(['acceso.usuario'=>1])->post($url,$this->datos())->assertRedirect($url);
        $this->assertDatabaseHas('tipos',['padre_id'=>2,'nombre'=>'Ejemplo de prueba']);
    }

    public function test_baja_y_reactivacion_conservan_identidad_e_historial(): void
    {
        foreach ([0,1] as $activo) {
            $fila=$this->get(self::URL)->viewData('hijos')->firstWhere('id',2);
            $datos=['tipo'=>2,'nombre'=>'Título','orden'=>0,'activo'=>$activo,'revision'=>$fila->revision]+$this->datos();
            $this->post(self::URL,$datos)->assertRedirect(self::URL);
            $this->assertDatabaseHas('tipos',['id'=>2,'codigo'=>'2111200001','activo'=>$activo,'deleted_at'=>null]);
            $this->post(self::URL,$datos)->assertConflict();
        }
        $this->assertDatabaseCount('auditorias',2);
    }

    public function test_fallo_de_auditoria_revierte_el_alta(): void
    {
        DB::table('tipos')->where('codigo','0118000001')->delete();
        $this->post(self::URL,$this->datos())->assertConflict();
        $this->assertDatabaseMissing('tipos',['codigo'=>'2111200003']);
        $this->assertDatabaseCount('procedencias_tipo',0);
        $this->assertDatabaseCount('historial_config_local_64',0);
    }

    public function test_nombre_y_descripcion_solo_cambian_en_la_opcion_elegida(): void
    {
        DB::table('tipos')->insert(['id'=>20,'nombre'=>'Otro grupo','codigo'=>'999000']);
        DB::table('tipos')->insert(['nombre'=>'Nombre revisado','codigo'=>'9990000001','padre_id'=>20]);
        $opcion=$this->get(self::URL)->viewData('hijos')->first();
        $datos=['tipo'=>2,'revision'=>$opcion->revision,'nombre'=>'Nombre revisado','descripcion'=>'Descripción revisada']+$this->datos();
        $this->post('/mi-cuenta/tipos/20/mantenimiento',$datos)->assertNotFound();
        $this->post(self::URL,$datos)->assertRedirect(self::URL);
        $this->assertDatabaseHas('tipos',['id'=>2,'padre_id'=>1,'codigo'=>'2111200001','nombre'=>'Nombre revisado','descripcion'=>'Descripción revisada']);
        $this->assertDatabaseCount('auditorias',1);
    }
}
