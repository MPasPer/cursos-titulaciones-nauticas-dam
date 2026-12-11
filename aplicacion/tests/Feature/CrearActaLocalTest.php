<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CrearActaLocalTest extends TestCase
{
    private const URL = '/empresas/prueba_ambito_a/actas';
    private const DATOS = ['fechas'=>[21=>'2026-12-04'],'solicitud'=>'00000000-0000-4000-8000-000000000001','codigo'=>'MI / PER','tipo_acta_id'=>12,'titulo_id'=>8, 'motivo'=>'Ensayo', 'nombre'=>'Acta de ensayo', 'referencia'=>'R01', 'ejercicio'=>2026];

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        self::assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement("CREATE TABLE v_plantillas_acta_local_51(empresa TEXT,id INTEGER,nombre TEXT,titulo_id INTEGER,titulo TEXT,contexto_reutilizacion TEXT,condiciones_materializacion TEXT,referencia_fuente TEXT)");
        DB::statement("INSERT INTO v_plantillas_acta_local_51 VALUES ('prueba_ambito_a',7,'Plantilla de ensayo',8,'Título de ensayo','Curso local','Revisar los datos','Fuente de ensayo')");
        DB::statement("CREATE TABLE usuarios(id INTEGER,username TEXT)");
        DB::statement("INSERT INTO usuarios VALUES(2,'gestor')");
        DB::statement("CREATE TABLE v_tipos_alta_acta(id INTEGER,estado_inicial_id INTEGER)");
        DB::statement("INSERT INTO v_tipos_alta_acta VALUES(12,2)");
        DB::statement("CREATE TABLE empresas (id INTEGER PRIMARY KEY,codigo TEXT,activo INTEGER,deleted_at TEXT)");
        DB::statement("CREATE TABLE titulos (id INTEGER PRIMARY KEY,activo INTEGER,deleted_at TEXT)");
        DB::statement("CREATE TABLE tipos (id INTEGER PRIMARY KEY,codigo TEXT,padre_id INTEGER,activo INTEGER,deleted_at TEXT)");
        DB::statement("CREATE TABLE v_preparacion_acta_local_39 (usuario_id INTEGER,empresa TEXT)");
        DB::statement("CREATE TABLE actas (id INTEGER PRIMARY KEY,solicitud_alta TEXT UNIQUE,descripcion TEXT,observaciones TEXT,codigo TEXT,tipo_acta_id INTEGER,empresa_id INTEGER,titulo_id INTEGER,estado_acta_id INTEGER,ejercicio_referencia INTEGER,referencia TEXT,nombre TEXT,motivo_iniciativa TEXT,plantilla_origen_id INTEGER,procedencia_iniciativa TEXT,contexto_condiciones TEXT,decision_realizacion INTEGER,preparacion_consolidada INTEGER DEFAULT 0,UNIQUE (empresa_id,ejercicio_referencia,referencia))");
        DB::statement("CREATE TABLE auditorias (actor_id INTEGER,referencia_actor TEXT,referencia_elemento TEXT,contexto_actuacion TEXT,referencia_origen TEXT,referencia_fuente TEXT,referencia_correlacion TEXT,referencia_condiciones TEXT,fundamento_registro TEXT,accion_auditoria_id INTEGER,origen_auditoria_id INTEGER,resultado_auditoria_id INTEGER,created_at TEXT)");
        DB::statement("INSERT INTO empresas VALUES (1,'prueba_ambito_a',1,NULL)");
        DB::statement("INSERT INTO titulos VALUES (8,1,NULL)");
        DB::statement("INSERT INTO v_preparacion_acta_local_39 VALUES (2,'prueba_ambito_a')");
        DB::statement("INSERT INTO tipos VALUES (1,'200000',NULL,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (2,'2000000001',1,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (3,'011000',NULL,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (4,'0110000001',3,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (5,'011300',NULL,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (6,'0113000001',5,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (7,'011800',NULL,1,NULL)");
        DB::statement("INSERT INTO tipos VALUES (8,'0118000001',7,1,NULL)");
        DB::statement("CREATE VIEW v_identificadores_acta_90 AS SELECT p.usuario_id,p.empresa,a.codigo,a.referencia FROM v_preparacion_acta_local_39 p JOIN empresas e ON e.codigo=p.empresa JOIN actas a ON a.empresa_id=e.id");
        $this->catalogoFechas();
    }

    public function test_crea_un_borrador_y_su_traza(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,self::DATOS)->assertSessionHas('acta_creada');
        $this->assertDatabaseHas('actas',['empresa_id'=>1,'referencia'=>'R01','estado_acta_id'=>2,'decision_realizacion'=>null,'preparacion_consolidada'=>0]);
        $this->assertDatabaseHas('auditorias',['actor_id'=>2,'referencia_elemento'=>'acta:1','contexto_actuacion'=>'crear_acta']);
    }

    public function test_el_titulo_es_obligatorio(): void
    {
        $datos = self::DATOS;
        unset($datos['titulo_id']);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHasErrors('titulo_id');
        $this->assertDatabaseCount('actas',0);
        $this->assertDatabaseCount('auditorias',0);
    }

    private function desdePlantilla(): array
    {
        $plantilla = DB::table('v_plantillas_acta_local_51')->first();
        return self::DATOS + ['plantilla_id'=>7,'huella'=>\App\Support\PlantillaActaLocal::huella($plantilla)];
    }

    public function test_plantilla_copia_procedencia_y_condiciones_en_el_acta(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$this->desdePlantilla())->assertSessionHas('acta_creada');
        DB::table('v_plantillas_acta_local_51')->update(['condiciones_materializacion'=>'Condiciones nuevas']);
        $this->assertDatabaseHas('actas',['nombre'=>'Acta de ensayo','plantilla_origen_id'=>7,
            'procedencia_iniciativa'=>'Plantilla de ensayo · Fuente de ensayo','contexto_condiciones'=>'Revisar los datos']);
        $this->assertDatabaseCount('auditorias',1);
    }

    public function test_una_plantilla_modificada_requiere_revisar_de_nuevo(): void
    {
        $datos = $this->desdePlantilla();
        DB::table('v_plantillas_acta_local_51')->update(['nombre'=>'Nombre nuevo']);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHasErrors('plantilla_id');
        $this->assertDatabaseCount('actas',0);
        $this->assertDatabaseCount('auditorias',0);
    }

    public function test_la_plantilla_no_exime_de_indicar_titulo(): void
    {
        $datos = $this->desdePlantilla();
        $datos['titulo_id'] = null;
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHasErrors('titulo_id');
        $this->assertDatabaseCount('actas',0);
    }

    public function test_repetir_la_confirmacion_conserva_un_solo_registro(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,self::DATOS);
        $this->post(self::URL,self::DATOS)->assertRedirect();
        $this->assertDatabaseCount('actas',1);
        $this->assertDatabaseCount('auditorias',1);
    }

    public function test_rechaza_empresa_b_y_usuario_basico(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post('/empresas/prueba_ambito_b/actas',self::DATOS)->assertForbidden();
        $this->withSession(['acceso.usuario'=>1])->post(self::URL,self::DATOS)->assertForbidden();
        $this->assertDatabaseCount('actas',0);
    }

    public function test_titulo_retirado_impide_el_alta(): void
    {
        DB::table('titulos')->update(['activo'=>0]);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,self::DATOS)->assertStatus(409);
        $this->assertDatabaseCount('actas',0);
    }

    public function test_fallo_de_auditoria_revierte_el_acta(): void
    {
        DB::statement('DROP TABLE auditorias');
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,self::DATOS)->assertStatus(500);
        $this->assertDatabaseCount('actas',0);
    }

    public function test_codigo_y_referencia_repetidos_en_otro_ejercicio(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,self::DATOS)->assertSessionHas('acta_creada');
        $this->getJson(self::URL.'/comprobar-identificadores?referencia=R01')->assertOk()->assertJsonStructure(['errores'=>['referencia']]);
        $this->post(self::URL,array_replace(self::DATOS,['ejercicio'=>2027,'solicitud'=>(string)\Illuminate\Support\Str::uuid()]))
            ->assertSessionHasErrors(['codigo','referencia']);
        $this->assertDatabaseCount('actas',1);
    }

    public function test_guarda_varias_fechas_y_sus_descripciones(): void
    {
        DB::statement("INSERT INTO v_fechas_planificables_acta VALUES(22,'Fin',2,'2220000002')");
        $datos=self::DATOS+['descripcion_inicio'=>'Primera sesión','hitos'=>[['tipo'=>22,'fecha'=>'2027-01-21','descripcion'=>'Última sesión']]];
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $this->assertDatabaseHas('fechas',['tipo_fecha_id'=>21,'descripcion'=>'Primera sesión']);
        $this->assertDatabaseHas('fechas',['tipo_fecha_id'=>22,'descripcion'=>'Última sesión']);
    }

    public function test_fin_elegido_exige_valor_y_una_fecha_opcional_vacia_se_omite(): void
    {
        DB::statement("INSERT INTO v_fechas_planificables_acta VALUES(22,'Fin',2,'2220000002'),(23,'Examen',3,'2220000003')");
        $datos=self::DATOS;
        unset($datos['fechas']);
        $datos['hitos']=[['tipo'=>22,'fecha'=>null]];
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHasErrors('fechas');
        $this->assertDatabaseCount('actas',0);
        $datos['hitos']=[['tipo'=>23,'fecha'=>null]];
        $this->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $this->assertDatabaseCount('fechas',0);
    }

    private function catalogoFechas(): void
    {
        DB::statement("CREATE TABLE v_fechas_planificables_acta(id INTEGER, nombre TEXT, orden INTEGER,codigo TEXT)");
        DB::statement("INSERT INTO v_fechas_planificables_acta VALUES(21,'Inicio',1,'2220000001')");
        DB::statement('ALTER TABLE tipos ADD nombre TEXT');
        DB::statement('ALTER TABLE tipos ADD orden INTEGER');
        DB::statement("INSERT INTO tipos(id,codigo,padre_id,activo) VALUES(20,'222000',NULL,1),(21,'2220000001',20,1)");
        DB::statement('CREATE TABLE fechas(entidad_type TEXT,entidad_id INTEGER,tipo_fecha_id INTEGER,anio INTEGER,mes INTEGER,dia INTEGER,origen_oficial INTEGER,referencia_contexto TEXT,descripcion TEXT)');
    }

    public function test_alta_sin_motivo_con_inicio(): void
    {
        $datos=self::DATOS;
        unset($datos['motivo']);
        $datos['fechas']=[21=>'2026-12-04'];
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $this->assertDatabaseHas('actas',['motivo_iniciativa'=>null]);
        $this->assertDatabaseHas('fechas',['entidad_type'=>'acta','entidad_id'=>1,'dia'=>4,'tipo_fecha_id'=>21]);
    }

    public function test_fecha_fuera_de_contexto_revierte_el_alta(): void
    {
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,array_replace(self::DATOS,['fechas'=>[21=>'2026-12-04',2=>'2026-12-05']]))->assertSessionHasErrors('fechas');
        $this->assertDatabaseCount('actas',0);
        $this->assertDatabaseCount('fechas',0);
        $this->assertDatabaseCount('auditorias',0);
    }

    public function test_fecha_imposible_identifica_el_campo_y_no_crea_el_acta(): void
    {
        $datos = array_replace(self::DATOS,['fechas'=>[21=>'2026-02-30']]);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHasErrors('fechas.21');
        $this->assertDatabaseCount('actas',0);
        $this->assertDatabaseCount('fechas',0);
    }

    public function test_referencia_pendiente_y_textos_en_dos_actas(): void
    {
        $datos=self::DATOS;
        unset($datos['referencia']);
        $datos+=['descripcion'=>'Salida de diciembre','observaciones'=>'Llamar antes'];
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $datos['solicitud']=(string)\Illuminate\Support\Str::uuid();
        $datos['codigo']='Segundo curso';
        $this->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $this->assertDatabaseCount('actas',2);
        $this->assertDatabaseHas('actas',['referencia'=>null,'descripcion'=>'Salida de diciembre','observaciones'=>'Llamar antes','estado_acta_id'=>2]);
    }

    public function test_alta_sin_inicio_conserva_titulo_y_no_inventa_fecha(): void
    {
        $datos=self::DATOS;
        unset($datos['fechas']);
        $this->withSession(['acceso.usuario'=>2])->post(self::URL,$datos)->assertSessionHas('acta_creada');
        $this->assertDatabaseHas('actas',['titulo_id'=>8,'estado_acta_id'=>2]);
        $this->assertDatabaseCount('fechas',0);
    }
}
