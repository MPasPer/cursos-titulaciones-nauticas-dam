<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class EscritorioCursosTest extends TestCase
{
    private const A = 'prueba_ambito_a';
    private const B = 'prueba_ambito_b';
    private const GUARDAR = '/mi-cuenta/configurar-escritorio';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'session.driver' => 'array']);
        DB::purge('sqlite');
        foreach ([
            'v_fichas_persona_local_53'=>'id INTEGER PRIMARY KEY,empresa TEXT,nombre TEXT,primer_apellido TEXT,segundo_apellido TEXT',
            'seguimiento_consultas_local_57'=>'solicitud_id INTEGER PRIMARY KEY,estado TEXT,resultado TEXT,resuelta_at TEXT',
            'vinculos_consultas_local_73'=>'consulta_id INTEGER PRIMARY KEY,ficha_id INTEGER',
            'usuarios' => 'id INTEGER PRIMARY KEY, username TEXT, activo INTEGER, deleted_at TEXT, situacion_acceso_id INTEGER, bloqueado_hasta TEXT',
            'v_perfiles_escritorio_local_52' => 'usuario_id INTEGER, empresa TEXT, perfil TEXT',
            'v_preparacion_acta_local_39' => 'usuario_id INTEGER, empresa TEXT',
            'v_empresas_usuario_64' => 'usuario_id INTEGER,id INTEGER,codigo TEXT,nombre TEXT,logotipo TEXT,principal INTEGER,preferencias TEXT',
            'ajustes_usuario_local_64'=>'usuario_id INTEGER PRIMARY KEY, tema TEXT, orden TEXT',
            'orden_selector_local_64'=>'usuario_id INTEGER,pantalla TEXT,selector TEXT,orden TEXT,PRIMARY KEY(usuario_id,pantalla,selector)',
            'v_auditoria_local_38' => 'usuario_id INTEGER',
            'presentacion_escritorio_local_52' => 'empresa TEXT, perfil TEXT, revision INTEGER, accesos TEXT, actor_id INTEGER, UNIQUE(empresa,perfil,revision)',
        ] as $tabla => $columnas) {
            DB::statement("CREATE TABLE $tabla ($columnas)");
        }
        foreach ([1=>'administrador_sistema',2=>'gestor',3=>'usuario_basico'] as $id=>$perfil) {
            DB::table('v_empresas_usuario_64')->insert(['usuario_id'=>$id,'id'=>1,'codigo'=>self::A,'nombre'=>'Empresa A','logotipo'=>'federacion-vela.png','principal'=>1,'preferencias'=>$id===3?'lectura':'modificacion']);
            DB::table('usuarios')->insert(['id'=>$id,'username'=>'persona'.$id,'activo'=>1]);
            DB::table('v_perfiles_escritorio_local_52')->insert(['usuario_id'=>$id,'empresa'=>self::A,'perfil'=>$perfil]);
        }
        DB::table('v_preparacion_acta_local_39')->insert(['usuario_id'=>2,'empresa'=>self::A]);
        DB::table('v_auditoria_local_38')->insert(['usuario_id'=>1]);
    }

    private function datos(): array
    {
        return ['empresa'=>self::A,'objetivo'=>'gestor','revision'=>0,'accesos'=>['borradores','auditoria']];
    }

    public function test_el_visitante_debe_identificarse(): void
    {
        $this->get('/mi-cuenta')->assertRedirect('/acceso');
        $this->post(self::GUARDAR,$this->datos())->assertRedirect('/acceso');
    }

    public function test_el_gestor_ve_actas_solo_en_su_empresa(): void
    {
        $this->withSession(['acceso.usuario'=>2])->get('/mi-cuenta')->assertOk()->assertSee('Abrir borradores')->assertDontSee('Consultar auditoría');
        $this->get('/mi-cuenta?empresa='.self::B)->assertForbidden();
        $this->get('/mi-cuenta')->assertOk()->assertSee('Abrir borradores')->assertDontSee('Cambiar empresa');
    }

    public function test_usuario_basico_y_gestor_carecen_de_edicion_administrativa(): void
    {
        $this->withSession(['acceso.usuario'=>3])->get('/mi-cuenta')->assertOk()->assertDontSee('Guardar configuración')->assertDontSee('Preparar un Acta');
        foreach ([2,3] as $id) {
            $this->withSession(['acceso.usuario'=>$id])->post(self::GUARDAR,$this->datos())->assertForbidden();
        }
        $this->assertDatabaseCount('presentacion_escritorio_local_52',0);
    }

    public function test_el_administrador_personaliza_sin_conceder_permisos(): void
    {
        $this->withSession(['acceso.usuario'=>1])->get('/mi-cuenta')->assertOk()->assertSee('Guardar configuración')->assertSee('Consultar auditoría');
        $this->post(self::GUARDAR,$this->datos())->assertRedirect();
        $this->assertDatabaseHas('presentacion_escritorio_local_52',['actor_id'=>1,'revision'=>1,'perfil'=>'gestor']);
        $this->withSession(['acceso.usuario'=>2])->get('/mi-cuenta')->assertOk()->assertSee('Abrir borradores')->assertDontSee('Preparar un Acta')->assertDontSee('Consultar auditoría');
    }

    public function test_dos_ediciones_de_la_misma_revision_conservan_la_primera(): void
    {
        $this->withSession(['acceso.usuario'=>1])->post(self::GUARDAR,$this->datos())->assertRedirect();
        $this->post(self::GUARDAR,$this->datos())->assertStatus(409);
        $this->assertDatabaseCount('presentacion_escritorio_local_52',1);
    }

    public function test_la_cabecera_cambia_junto_a_la_empresa_autorizada(): void
    {
        DB::table('v_empresas_usuario_64')->insert(['usuario_id'=>2,'id'=>2,'codigo'=>self::B,'nombre'=>'Bahía Clara','logotipo'=>'bahia-clara.png','principal'=>0,'preferencias'=>'modificacion']);
        $this->withSession(['acceso.usuario'=>2])->get('/mi-cuenta')->assertOk()->assertSee('Cambiar empresa')->assertSee('federacion-vela.png');
        $this->get('/mi-cuenta?empresa='.self::B)->assertOk()->assertSee('Bahía Clara')->assertSee('bahia-clara.png')->assertDontSee('federacion-vela.png');
    }

    public function test_orden_individual_por_pantalla_y_selector(): void
    {
        $datos=['pantalla'=>'actas.preparar.local','selector'=>'titulo_id','orden'=>'nombre'];
        $this->withSession(['acceso.usuario'=>2])->post('/mi-cuenta/orden-selector',$datos)->assertNoContent();
        $this->getJson('/mi-cuenta/orden-selector?pantalla=actas.preparar.local')->assertJsonPath('selectores.titulo_id','nombre');
        $this->assertDatabaseHas('orden_selector_local_64',$datos+['usuario_id'=>2]);
        $this->getJson('/mi-cuenta/orden-selector?pantalla=otra')->assertJsonMissing(['titulo_id'=>'nombre']);
        $this->withSession(['acceso.usuario'=>1])->getJson('/mi-cuenta/orden-selector?pantalla=actas.preparar.local')->assertJsonMissing(['titulo_id'=>'nombre']);
    }

    public function test_preferencias_de_solo_lectura_rechazan_escritura(): void
    {
        $this->withSession(['acceso.usuario'=>3])->get('/mi-cuenta/preferencias')->assertOk()->assertSee('solo lectura');
        $this->post('/mi-cuenta/preferencias',['tema'=>'arena','orden'=>'codigo'])->assertForbidden();
        $this->post('/mi-cuenta/orden-selector',['pantalla'=>'persona','selector'=>'sexo','orden'=>'grupo'])->assertForbidden();
        $this->get('/administracion/empresas')->assertForbidden();
    }

    public function test_grupos_de_calendario_solo_en_el_ambito_administrativo(): void
    {
        DB::statement('CREATE TABLE tipos(id INTEGER PRIMARY KEY,padre_id INTEGER,nombre TEXT,codigo TEXT,orden INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT)');
        DB::table('tipos')->insert(['id'=>1,'codigo'=>'222929','nombre'=>'Fechas del evento','orden'=>1]);
        DB::table('tipos')->insert(['id'=>2,'codigo'=>'2229290001','nombre'=>'Inicio previsto','padre_id'=>1,'orden'=>1]);
        DB::table('tipos')->insert(['id'=>3,'codigo'=>'100','nombre'=>'Personas','orden'=>1]);
        $this->withSession(['acceso.usuario'=>1])->get('/mi-cuenta/catalogos/calendario?grupo=1')->assertOk()->assertSee('Inicio previsto')->assertSee('Mantener este grupo')->assertSee('/mi-cuenta/tipos/2/mantenimiento');
        $this->get('/mi-cuenta/catalogos/calendario?grupo=3')->assertNotFound();
        $this->withSession(['acceso.usuario'=>2])->get('/mi-cuenta/catalogos/tipos')->assertForbidden();
    }

    public function test_plantillas_visibles_solo_para_la_empresa_autorizada(): void
    {
        DB::statement('CREATE TABLE v_plantillas_empresa_77(id INTEGER,empresa TEXT,nombre TEXT,titulo TEXT,contexto_reutilizacion TEXT,condiciones_materializacion TEXT,activo INTEGER DEFAULT 1)');
        DB::table('v_plantillas_empresa_77')->insert(['id'=>1,'empresa'=>self::A,'nombre'=>'Ensayo A','titulo'=>'Título A']);
        DB::table('v_plantillas_empresa_77')->insert(['id'=>2,'empresa'=>self::B,'nombre'=>'Ensayo B','titulo'=>'Título B']);
        $this->withSession(['acceso.usuario'=>2])->get('/empresas/'.self::A.'/plantillas')->assertOk()->assertSee('Ensayo A')->assertDontSee('Ensayo B');
        $this->get('/empresas/'.self::B.'/plantillas')->assertForbidden();
    }


    public function test_recuadro_del_gestor_cuenta_consultas_pendientes_de_su_empresa(): void
    {
        $url='/mi-cuenta';
        $this->withSession(['acceso.usuario'=>2])->get($url)->assertOk()->assertViewHas('consultasPendientes',0);
        foreach ([1=>self::A,2=>self::A,3=>self::A,4=>self::B] as $id=>$empresa) {
            DB::table('v_fichas_persona_local_53')->insert(compact('id','empresa'));
            DB::table('seguimiento_consultas_local_57')->insert(['solicitud_id'=>$id,'estado'=>$id===3?'resuelta':'pendiente']);
        }
        DB::table('vinculos_consultas_local_73')->insert(['consulta_id'=>2,'ficha_id'=>1]);
        $this->get($url)->assertOk()->assertViewHas('consultasPendientes',2)
            ->assertSee(route('personas.indice',['empresa'=>self::A,'seccion'=>'consultas','estado'=>'pendiente']));
        DB::table('seguimiento_consultas_local_57')->where('solicitud_id',2)->update(['estado'=>'resuelta']);
        $this->get($url)->assertOk()->assertViewHas('consultasPendientes',1);
        $this->withSession(['acceso.usuario'=>3])->get($url)->assertOk()->assertDontSee('Ver consultas pendientes');
    }

    private function entornoPlantillas(): void
    {
        DB::statement("CREATE TABLE empresas(id INTEGER PRIMARY KEY,codigo TEXT,activo INTEGER,deleted_at TEXT)");
        DB::statement("INSERT INTO empresas VALUES(1,'prueba_ambito_a',1,NULL)");
        DB::statement("CREATE TABLE titulos(id INTEGER PRIMARY KEY,nombre TEXT,abreviatura TEXT,activo INTEGER,deleted_at TEXT)");
        DB::statement("INSERT INTO titulos VALUES(1,'Ensayo','ENS',1,NULL)");
        DB::statement("CREATE TABLE plantillas_acta(id INTEGER PRIMARY KEY,nombre TEXT,titulo_id INTEGER,contexto_reutilizacion TEXT,referencia_condiciones TEXT,referencia_fuente TEXT,condiciones_materializacion TEXT,descripcion TEXT,contexto_planificacion TEXT,condiciones_adaptacion TEXT,observaciones TEXT,activo INTEGER DEFAULT 1)");
        DB::statement("CREATE TABLE ambitos_plantilla_local_77(plantilla_id INTEGER PRIMARY KEY,empresa_id INTEGER,token TEXT,UNIQUE(empresa_id,token))");
        DB::statement("CREATE VIEW v_plantillas_empresa_77 AS SELECT e.codigo empresa,p.*,t.nombre titulo,t.abreviatura,t.activo titulo_activo,t.deleted_at titulo_baja FROM ambitos_plantilla_local_77 m JOIN empresas e ON e.id=m.empresa_id JOIN plantillas_acta p ON p.id=m.plantilla_id LEFT JOIN titulos t ON t.id=p.titulo_id");
        DB::statement("CREATE TABLE v_origen_plantilla_77(usuario_id INTEGER,empresa TEXT,acta_id INTEGER,nombre TEXT,referencia TEXT,titulo_id INTEGER,motivo_iniciativa TEXT,referencia_condiciones TEXT,contexto_condiciones TEXT)");
        DB::statement("CREATE TABLE tipos(id INTEGER PRIMARY KEY,codigo TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT)");
        foreach (['0110000001','0110000002','0113000001','0118000001'] as $codigo) DB::table('tipos')->insert(compact('codigo'));
        DB::statement("CREATE TABLE auditorias(actor_id INTEGER,referencia_actor TEXT,referencia_elemento TEXT,contexto_actuacion TEXT,referencia_origen TEXT,referencia_fuente TEXT,referencia_correlacion TEXT,referencia_condiciones TEXT,fundamento_registro TEXT,created_at TEXT,accion_auditoria_id INTEGER,origen_auditoria_id INTEGER,resultado_auditoria_id INTEGER)");
        DB::table('v_preparacion_acta_local_39')->insert(['usuario_id'=>1,'empresa'=>self::A]);
    }

    private function propuestaPlantilla(): array
    {
        return ['accion'=>'guardar','token'=>(string)\Illuminate\Support\Str::uuid(),'titulo_id'=>1,'nombre'=>'Ensayo de plantilla',
            'contexto_reutilizacion'=>'Curso de prueba','referencia_condiciones'=>'Programa','referencia_fuente'=>'Escuela',
            'condiciones_materializacion'=>'Confirmar fechas'];
    }

    public function test_alta_edicion_retirada_y_reactivacion_de_plantilla(): void
    {
        $this->entornoPlantillas();
        $url='/empresas/'.self::A.'/plantillas';
        $this->withSession(['acceso.usuario'=>1]);
        $d=$this->propuestaPlantilla();
        $this->post($url,$d)->assertSessionHasNoErrors()->assertRedirect($url.'/1');
        $this->post($url,$d)->assertRedirect($url.'/1');
        $this->assertDatabaseCount('plantillas_acta',1);
        $revision=fn()=>$this->get($url.'/1')->assertOk()->viewData('revision');
        $d['revision']=$revision();
        $d['nombre']='Plantilla revisada';
        $this->post($url.'/1',$d)->assertSessionHasNoErrors();
        $this->post($url.'/1',$d)->assertConflict();
        $this->post($url.'/1',['revision'=>$revision(),'accion'=>'retirar'])->assertRedirect();
        $this->get($url)->assertOk()->assertDontSee('Plantilla revisada');
        $this->get($url.'?vista=retiradas')->assertOk()->assertSee('Plantilla revisada');
        $this->post($url.'/1',['revision'=>$revision(),'accion'=>'reactivar'])->assertRedirect();
        $this->get($url.'/1')->assertOk()->assertSee('Preparar un Acta con esta plantilla');
        $this->assertDatabaseCount('auditorias',4);
    }

    public function test_el_origen_del_acta_se_propone_solo_dentro_del_ambito(): void
    {
        $this->entornoPlantillas();
        $url='/empresas/'.self::A.'/plantillas/nueva?acta=';
        DB::statement("INSERT INTO v_origen_plantilla_77 VALUES(1,'prueba_ambito_a',8,'Curso de motor','ACT-77',1,'Formación','Reglamento','Confirmar instructor')");
        $this->withSession(['acceso.usuario'=>1])->get($url.'8')->assertOk()->assertSee('ACT-77')->assertSee('Confirmar instructor');
        $this->get($url.'9')->assertNotFound();
        $this->withSession(['acceso.usuario'=>2])->get($url.'8')->assertNotFound();
        $this->assertDatabaseCount('plantillas_acta',0);
    }

    public function test_plantillas_exigen_autorizacion_para_escribir_y_titulo_vigente(): void
    {
        $this->entornoPlantillas();
        $url='/empresas/'.self::A.'/plantillas';
        $d=$this->propuestaPlantilla();
        $this->withSession(['acceso.usuario'=>3])->post($url,$d)->assertForbidden();
        $this->withSession(['acceso.usuario'=>2])->post($url,$d)->assertSessionHasErrors(['usuario_admin','password']);
        DB::table('titulos')->update(['activo'=>0]);
        $this->withSession(['acceso.usuario'=>1])->post($url,$d)->assertSessionHasErrors('titulo_id');
        $this->assertDatabaseCount('plantillas_acta',0);
        $this->assertDatabaseCount('auditorias',0);
    }
}
