<?php
namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class DocenciaEmpresaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'cache.default'=>'array','session.driver'=>'array','personas_local.gestionar_ficha'=>['prueba_ambito_a'=>['gestor']]]);
        DB::purge('sqlite');
        foreach ([
            'usuarios'=>'id INTEGER PRIMARY KEY,username',
            'empresas'=>'id INTEGER PRIMARY KEY,codigo',
            'v_perfiles_escritorio_local_52'=>'usuario_id INTEGER,empresa,perfil',
            'v_fichas_persona_local_53'=>'id INTEGER,persona_id INTEGER,empresa,nombre,primer_apellido,segundo_apellido',
            'solicitudes_persona_local_53'=>'id INTEGER,persona_id INTEGER,empresa_id INTEGER',
            'instructores'=>'id INTEGER PRIMARY KEY,codigo_instructor UNIQUE,observaciones_docentes,activo,deleted_at',
            'actas_instructores'=>'instructor_id INTEGER,activo INTEGER,deleted_at',
            'titulos'=>'id INTEGER PRIMARY KEY,nombre',
            'evidencias_persona_local_70'=>'id INTEGER PRIMARY KEY,empresa_id INTEGER,persona_id INTEGER,instructor_id INTEGER,titulo_id INTEGER,metodo_id INTEGER,referencia,contenido_id INTEGER',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo,nombre,activo,deleted_at',
            'auditorias'=>'actor_id,referencia_actor,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at',
        ] as $tabla=>$campos) DB::statement("CREATE TABLE $tabla ($campos)");
        DB::statement("INSERT INTO usuarios VALUES(1,'gestor')");
        DB::statement("INSERT INTO empresas VALUES(1,'prueba_ambito_a')");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(1,'prueba_ambito_a','gestor')");
        DB::statement("INSERT INTO v_fichas_persona_local_53 VALUES(12,7,'prueba_ambito_a','Eva','Mar','Ensayo')");
        DB::statement("INSERT INTO solicitudes_persona_local_53 VALUES(12,7,1)");
        foreach (['0110000001','0110000002','0113000001','0118000001'] as $tipo) DB::table('tipos')->insert(['codigo'=>$tipo,'activo'=>1]);
    }

    private const URL='/empresas/prueba_ambito_a/docencia';

    public function test_alta_modificacion_y_retirada_preservan_la_persona(): void
    {
        $url=self::URL.'/7';
        $this->withSession(['acceso.usuario'=>1]);
        $datos=['accion'=>'guardar','codigo_instructor'=>'INS-1','observaciones_docentes'=>'Teoría'];
        $revision=fn ()=>$this->get($url)->assertOk()->viewData('revision');
        $this->post($url,$datos+['revision'=>$revision()])->assertRedirect();
        $datos['observaciones_docentes']='Teoría y prácticas';
        $this->post($url,$datos+['revision'=>$revision()])->assertRedirect();
        $this->assertDatabaseHas('instructores',['id'=>7,'observaciones_docentes'=>'Teoría y prácticas']);
        DB::table('actas_instructores')->insert(['instructor_id'=>7,'activo'=>1]);
        $this->post($url,['accion'=>'retirar','revision'=>$revision()])->assertConflict();
        DB::table('actas_instructores')->update(['activo'=>0]);
        $this->post($url,['accion'=>'retirar','revision'=>$revision()])->assertRedirect();
        $this->assertDatabaseHas('instructores',['id'=>7,'activo'=>0]);
        $this->assertDatabaseCount('auditorias',3);
    }

    public function test_directorio_distingue_activos_retirados_y_personas_disponibles(): void
    {
        DB::statement("INSERT INTO v_fichas_persona_local_53 VALUES(13,8,'prueba_ambito_a','Ana','Vega','Mar'),(14,9,'prueba_ambito_a','Sol','Norte','Mar'),(15,10,'prueba_ambito_b','Inés','Sur','Luz')");
        DB::statement("INSERT INTO instructores VALUES(8,'INST-72','',1,NULL),(9,'ANT-72','',0,NULL)");
        $this->withSession(['acceso.usuario'=>1]);
        $this->get(self::URL.'?buscar=vega%20INST')->assertOk()->assertSee('Ana Vega Mar')->assertDontSee('Sol Norte Mar');
        $this->get(self::URL.'?vista=retirados')->assertOk()->assertSee('Sol Norte Mar')->assertDontSee('Ana Vega Mar');
        $this->get(self::URL.'?vista=alta')->assertOk()->assertSee('Eva Mar Ensayo')->assertDontSee('Ana Vega Mar')->assertDontSee('Inés Sur Luz');
        $this->get(self::URL.'?buscar=%25')->assertOk()->assertSee('Sin coincidencias.');
    }

    public function test_reactivacion_conserva_identidad_y_detecta_edicion_antigua(): void
    {
        DB::statement("INSERT INTO instructores VALUES(7,'DOC-7','Motor',0,NULL)");
        $url=self::URL.'/7?vista=retirados';
        $this->withSession(['acceso.usuario'=>1]);
        $revision=$this->get($url)->assertOk()->assertSee('Reactivar instructor')->viewData('revision');
        $d=['accion'=>'guardar','codigo_instructor'=>'DOC-7','observaciones_docentes'=>'Motor y vela','revision'=>$revision];
        $this->post($url,$d)->assertRedirect($url);
        $this->post($url,$d)->assertConflict();
        $this->assertDatabaseCount('instructores',1);
        $this->assertDatabaseHas('instructores',['id'=>7,'activo'=>1,'observaciones_docentes'=>'Motor y vela']);
        $this->assertDatabaseCount('auditorias',1);
    }

    public function test_directorio_y_ficha_respetan_sesion_empresa_y_codigo_unico(): void
    {
        $this->get(self::URL)->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>1]);
        $this->get('/empresas/prueba_ambito_b/docencia')->assertForbidden();
        $this->get(self::URL.'/8')->assertNotFound();
        DB::statement("INSERT INTO instructores VALUES(8,'OCUPADO','',0,NULL)");
        $revision=$this->get(self::URL.'/7')->assertOk()->viewData('revision');
        $this->post(self::URL.'/7',['accion'=>'guardar','codigo_instructor'=>'OCUPADO','revision'=>$revision])->assertSessionHasErrors('codigo_instructor');
        $this->assertDatabaseMissing('instructores',['id'=>7]);
        $this->assertDatabaseCount('auditorias',0);
    }

    public function test_ficha_separa_datos_docentes_y_titulaciones_de_la_empresa(): void
    {
        DB::statement("INSERT INTO instructores VALUES(7,'DOC-7','Motor',1,NULL)");
        DB::statement("INSERT INTO titulos VALUES(3,'Capitán de yate')");
        DB::statement("INSERT INTO evidencias_persona_local_70 VALUES(1,1,7,7,3,NULL,'Documento visible',NULL),(2,2,7,7,3,NULL,'Otra empresa',NULL),(3,1,7,NULL,3,NULL,'Solo alumno',NULL)");
        $url=self::URL.'/7';
        $this->withSession(['acceso.usuario'=>1])->get($url)->assertOk()
            ->assertSeeInOrder(['Datos personales y contactos','Datos docentes','Titulaciones obtenidas'])
            ->assertSee('Documento visible')->assertDontSee('Otra empresa')->assertDontSee('Solo alumno')
            ->assertDontSee('name="codigo_instructor"',false);
        $this->get($url.'?editar=docencia')->assertOk()->assertSee('name="codigo_instructor"',false)
            ->assertSee('name="observaciones_docentes"',false)->assertSee('id="cancelar-persona"',false)
            ->assertDontSee('name="titulo_id"',false)->assertDontSee('name="primer_apellido"',false);
    }
}
