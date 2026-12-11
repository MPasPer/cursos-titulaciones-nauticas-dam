<?php

namespace Tests\Feature;

use App\Services\AccesoCursos;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class AccesoCursosTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','hashing.bcrypt.rounds'=>4]);
        DB::purge('sqlite');
        $db = DB::connection();
        self::assertSame(':memory:', $db->getDatabaseName());
        foreach ([
            'v_empresas_usuario_64'=>'usuario_id INTEGER,codigo TEXT',
            'empresas'=>'codigo TEXT,nombre_comercial TEXT,razon_social TEXT,logotipo TEXT,activo INTEGER,deleted_at TEXT',
            'usuarios'=>'id INTEGER PRIMARY KEY,username TEXT,password_hash TEXT,activo INTEGER,deleted_at TEXT,situacion_acceso_id INTEGER,bloqueado_hasta TEXT,intentos_fallidos INTEGER,ultimo_acceso_at TEXT',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo TEXT,padre_id INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT',
            'configuraciones'=>'id INTEGER PRIMARY KEY,codigo TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT',
            'parametros_configuracion'=>'id INTEGER PRIMARY KEY,clave TEXT,tipo_valor_id INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT',
            'valores_configuracion'=>'configuracion_id INTEGER,parametro_id INTEGER,valor_entero INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT',
            'fallos_acceso_ventana'=>'usuario_id INTEGER,instante TEXT',
            'auditorias'=>'referencia_elemento TEXT,contexto_actuacion TEXT,referencia_origen TEXT,referencia_actor TEXT,actor_id INTEGER,referencia_correlacion TEXT,referencia_condiciones TEXT,referencia_fuente TEXT,referencia_politica TEXT,fundamento_registro TEXT,created_at TEXT,accion_auditoria_id INTEGER,origen_auditoria_id INTEGER,resultado_auditoria_id INTEGER',
        ] as $tabla=>$columnas) {
            $db->statement("CREATE TABLE $tabla ($columnas)");
        }
        foreach ([['011000',null],['011300',null],['011800',null],['0114000010',null],
            ['0110000005',1],['0110000006',1],['0110000007',1],['0113000001',2],
            ['0118000001',3],['0118000002',3]] as [$codigo,$padre]) {
            DB::table('tipos')->insert(['codigo'=>$codigo,'padre_id'=>$padre]);
        }
        DB::table('configuraciones')->insert(['codigo'=>'1']);
        foreach (['intentos_fallidos_maximos'=>5,'ventana_intentos_minutos'=>15,'duracion_bloqueo_minutos'=>15] as $k=>$n) {
            $id=DB::table('parametros_configuracion')->insertGetId(['clave'=>'seguridad.'.$k,'tipo_valor_id'=>4]);
            DB::table('valores_configuracion')->insert(['configuracion_id'=>1,'parametro_id'=>$id,'valor_entero'=>$n]);
        }
        DB::table('usuarios')->insert(['username'=>'ensayo','password_hash'=>Hash::make('solo-fixture'),'activo'=>1,'intentos_fallidos'=>0]);
        DB::table('empresas')->insert(['codigo'=>'prueba_ambito_a','nombre_comercial'=>'Escuela del Sur','razon_social'=>'Escuela del Sur','logotipo'=>'sur.png','activo'=>1]);
        DB::table('v_empresas_usuario_64')->insert(['usuario_id'=>1,'codigo'=>'prueba_ambito_a']);
        CarbonImmutable::setTestNow('2026-01-01 12:00:00 UTC');
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    public function test_quinto_fallo_bloquea_y_expira(): void
    {
        $acceso=app(AccesoCursos::class);
        for ($i=0;$i<4;$i++) self::assertNull($acceso->autenticar('ensayo','otra'));
        self::assertNull(DB::table('usuarios')->value('bloqueado_hasta'));
        $acceso->autenticar('ensayo','otra');
        self::assertNotNull(DB::table('usuarios')->value('bloqueado_hasta'));
        self::assertNull($acceso->autenticar('ensayo','solo-fixture'));
        CarbonImmutable::setTestNow('2026-01-01 12:15:00 UTC');
        self::assertSame(1,$acceso->autenticar('ensayo','solo-fixture'));
        self::assertSame(0,DB::table('fallos_acceso_ventana')->count());
        self::assertSame(7,DB::table('auditorias')->count());
    }

    public function test_fallo_antiguo_se_excluye(): void
    {
        $acceso=app(AccesoCursos::class);
        $acceso->autenticar('ensayo','otra');
        CarbonImmutable::setTestNow('2026-01-01 12:16:00 UTC');
        for ($i=0;$i<4;$i++) $acceso->autenticar('ensayo','otra');
        self::assertNull(DB::table('usuarios')->value('bloqueado_hasta'));
        self::assertEquals(4,DB::table('usuarios')->value('intentos_fallidos'));
    }

    public function test_fallo_de_auditoria_impide_sesion(): void
    {
        DB::statement('DROP TABLE auditorias');
        $this->post('/acceso',['empresa'=>'prueba_ambito_a','username'=>'ensayo','password'=>'solo-fixture'])
            ->assertSessionHasErrors('acceso')->assertSessionMissing('acceso.usuario');
        self::assertNull(DB::table('usuarios')->value('ultimo_acceso_at'));
    }

    public function test_acceso_y_cierre(): void
    {
        $this->get('/mi-cuenta')->assertRedirect('/acceso');
        $this->post('/acceso',['empresa'=>'prueba_ambito_a','username'=>'ensayo','password'=>'solo-fixture'])->assertRedirect('/mi-cuenta');
        $this->post('/salir')->assertRedirect('/acceso?empresa=prueba_ambito_a')->assertSessionMissing('acceso.usuario');
        $this->get('/mi-cuenta')->assertRedirect('/acceso');
        $this->get('/acceso?empresa=prueba_ambito_a')->assertOk()->assertSee('Contraseña');
        self::assertEquals(['login','logout'],DB::table('auditorias')->pluck('contexto_actuacion')->all());
    }

    public function test_desconocido_o_restringido(): void
    {
        $acceso=app(AccesoCursos::class);
        self::assertNull($acceso->autenticar('inexistente','otra'));
        DB::table('usuarios')->update(['situacion_acceso_id'=>100]);
        self::assertNull($acceso->autenticar('ensayo','solo-fixture'));
        self::assertSame(2,DB::table('auditorias')->whereNull('actor_id')->count());
    }

    public function test_portada_generica_y_acceso_con_identidad_de_la_empresa(): void
    {
        $this->get('/')->assertOk()->assertSee('Formación náutica deportiva')->assertDontSee('federacion-vela.png');
        $this->getJson('/empresas-de-acceso')->assertOk()->assertJsonPath('0.nombre','Escuela del Sur');
        $this->get('/acceso')->assertRedirect('/');
        $this->get('/acceso?empresa=prueba_ambito_a')->assertOk()->assertSee('Escuela del Sur')->assertSee('sur.png')->assertSee('Contraseña');
    }

    public function test_empresa_sin_designacion_rechaza_acceso_y_audita(): void
    {
        DB::table('empresas')->insert(['codigo'=>'prueba_ambito_b','razon_social'=>'Bahía Clara','activo'=>1]);
        $this->post('/acceso',['username'=>'ensayo','password'=>'solo-fixture','empresa'=>'prueba_ambito_b'])
            ->assertSessionHasErrors('acceso')->assertSessionMissing('acceso.usuario');
        $this->assertDatabaseHas('auditorias',['contexto_actuacion'=>'failed_login']);
        $this->assertDatabaseMissing('auditorias',['contexto_actuacion'=>'login']);
        $this->assertNull(DB::table('usuarios')->value('ultimo_acceso_at'));
    }

    public function test_empresa_recordada_solo_se_actualiza_tras_un_acceso_correcto(): void
    {
        $datos=['empresa'=>'prueba_ambito_a','username'=>'ensayo','password'=>'otra'];
        $this->post('/acceso',$datos)->assertCookieMissing('formacion_empresa');
        $datos['password']='solo-fixture';
        $this->post('/acceso',$datos)->assertRedirect('/mi-cuenta')->assertCookie('formacion_empresa','prueba_ambito_a');
    }

    public function test_selector_recuerda_empresa_activa_y_ofrece_acceso_sin_javascript(): void
    {
        DB::table('empresas')->insert(['codigo'=>'prueba_ambito_b','razon_social'=>'Bahía Clara','activo'=>1]);
        $this->withCookie('formacion_empresa','prueba_ambito_b')->get('/empresas-de-acceso')
            ->assertOk()->assertSee('value="prueba_ambito_b" selected',false)->assertDontSee('Consultar empresas disponibles');
        DB::table('empresas')->where('codigo','prueba_ambito_b')->update(['activo'=>0]);
        $this->get('/empresas-de-acceso')->assertOk()->assertDontSee('Bahía Clara')->assertSee('value="prueba_ambito_a" selected',false);
    }


    public function test_autorizacion_documental_exige_administrador_de_la_empresa(): void
    {
        DB::statement('CREATE TABLE v_perfiles_escritorio_local_52(usuario_id INTEGER,empresa TEXT,perfil TEXT)');
        $acceso=app(AccesoCursos::class);
        $empresa='prueba_ambito_a';
        self::assertNull($acceso->confirmarAdministrador('ensayo','solo-fixture',$empresa));
        DB::table('v_perfiles_escritorio_local_52')->insert(['usuario_id'=>1,'empresa'=>$empresa,'perfil'=>'administrador_sistema']);
        self::assertNull($acceso->confirmarAdministrador('ensayo','incorrecta',$empresa));
        self::assertNull($acceso->confirmarAdministrador('ensayo','solo-fixture','prueba_ambito_b'));
        self::assertSame(1,$acceso->confirmarAdministrador('ensayo','solo-fixture',$empresa));
        self::assertNull(DB::table('usuarios')->value('ultimo_acceso_at'));
        self::assertSame(0,DB::table('auditorias')->where('contexto_actuacion','login')->count());
    }
}
