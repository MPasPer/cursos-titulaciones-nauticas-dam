<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class FichaActaTest extends TestCase
{
    private const URL='/empresas/prueba_ambito_a/actas/5/fechas';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        foreach ([
            'CREATE TABLE titulos(id INTEGER,nombre TEXT,abreviatura TEXT,activo INTEGER,deleted_at TEXT)',
            'CREATE TABLE v_tipos_alta_acta(id INTEGER,orden INTEGER,nombre TEXT)',
            'CREATE TABLE v_perfiles_escritorio_local_52(usuario_id INTEGER,empresa TEXT,perfil TEXT)',
            "CREATE VIEW v_ficha_estado_93 AS SELECT d.*,coalesce(t.nombre,'Borrador') estado FROM v_decision_acta_local_59 d LEFT JOIN tipos t ON t.codigo=d.estado_codigo",
            'CREATE TABLE centros_actividad_teorica(actividad_id INTEGER PRIMARY KEY,centro_acta_id INTEGER)',
            'CREATE TABLE horarios_ficha_acta(id INTEGER PRIMARY KEY,acta_id INTEGER,grupo TEXT,registro INTEGER,dia TEXT,inicio TEXT,fin TEXT,titulo TEXT,lugar TEXT)',
            'CREATE TABLE v_datos_actividad_ficha(acta_id INTEGER,grupo TEXT,registro INTEGER,Condiciones TEXT)',
            'CREATE TABLE centros_acta(id INTEGER PRIMARY KEY,acta_id INTEGER,funcion_id INTEGER,contexto_participacion TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'CREATE TABLE alumnos_acta(id INTEGER PRIMARY KEY,acta_id INTEGER,alumno_id INTEGER)',
            'CREATE TABLE personas(id INTEGER PRIMARY KEY,numero_documento TEXT)',
            'CREATE TABLE actividades_teoricas_instructores(id INTEGER PRIMARY KEY,actividad_teorica_id INTEGER,instructor_id INTEGER,contexto_intervencion TEXT,referencia_condiciones TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT,intervencion_efectiva INTEGER,duracion_intervencion_horas REAL)',
            'CREATE TABLE alumnos_acta_practicas(id INTEGER PRIMARY KEY,activo INTEGER,deleted_at TEXT,duracion_realizada_horas REAL,resultado_id INTEGER)',
            'CREATE TABLE v_documentos_editables_acta_93(acta_id INTEGER,documento_id INTEGER)',
            'CREATE TABLE v_opciones_centro_acta_93(acta_id INTEGER,centro_id INTEGER,centro TEXT,funcion_id INTEGER,funcion TEXT,codigo TEXT,orden INTEGER)',
            'CREATE TABLE v_resumen_ficha_acta_94(usuario_id INTEGER,empresa TEXT,acta_id INTEGER,grupo TEXT,registro INTEGER,apartado TEXT,nombre TEXT,detalle TEXT,recurso_id INTEGER)',
            'CREATE TABLE v_buques_datos_95(id INTEGER,acta_id INTEGER,acta_practica_id INTEGER,buque_id INTEGER,nombre_buque TEXT)',
            'CREATE TABLE v_recursos_buque_local_63(id INTEGER,empresa TEXT,nombre TEXT)',
            'CREATE TABLE v_asignaciones_buque_practica_95(acta_id INTEGER,acta_practica_id INTEGER,buque_id INTEGER,contexto_asignacion TEXT,referencia_condiciones TEXT,contexto_compromiso TEXT,referencia_fuente TEXT,fundamento_asignacion TEXT)',
            'CREATE TABLE v_lugares_practica_93(id INTEGER,nombre TEXT)',
            'CREATE TABLE v_instructores_empresa_local_60(empresa TEXT,id INTEGER,nombre TEXT)',
            'CREATE TABLE v_bajas_composicion_93(acta_id INTEGER,grupo TEXT,registro INTEGER)',
            'CREATE TABLE v_retiro_participantes_93(acta_id INTEGER,grupo TEXT,registro INTEGER,vinculo INTEGER,alumno_acta_id INTEGER)',
            'CREATE TABLE v_composicion_acta_93(acta_id INTEGER,grupo TEXT,registro INTEGER,nombre TEXT,detalle TEXT,notas TEXT)',
            'CREATE TABLE v_catalogo_practicas_acta_93(acta_id INTEGER,requisito_id INTEGER,nombre TEXT)',
            'CREATE TABLE v_grupos_acta_93(acta_id INTEGER,teoria INTEGER,practica INTEGER)',
            'CREATE TABLE v_docentes_sesion_93(acta_id INTEGER,grupo TEXT,registro INTEGER,docente TEXT)',
            'CREATE TABLE v_alumnos_sesion_93(acta_id INTEGER,grupo TEXT,registro INTEGER,alumno_acta_id INTEGER)',
            'CREATE TABLE v_actas_alumnado_local_61(acta_id INTEGER,usuario_id INTEGER,empresa TEXT)',
            'CREATE TABLE v_equipo_acta_local_60(acta_id INTEGER,asignacion INTEGER,instructor TEXT)',
            'CREATE TABLE v_alumnado_acta_local_60(acta_id INTEGER)',
            'CREATE TABLE v_elementos_acta_82(acta_id INTEGER,entidad TEXT,registro INTEGER,nombre TEXT)',
            'CREATE TABLE actas(id INTEGER PRIMARY KEY,nombre TEXT,ejercicio_referencia INTEGER,titulo_id INTEGER,estado_acta_id INTEGER,preparacion_consolidada INTEGER,decision_realizacion INTEGER,fundamento_decision TEXT,codigo TEXT,tipo_acta_id INTEGER,referencia TEXT,descripcion TEXT,observaciones TEXT)',
            'CREATE TABLE tipos(id INTEGER PRIMARY KEY,nombre TEXT,codigo TEXT,activo INTEGER,deleted_at TEXT,padre_id INTEGER,orden INTEGER)',
            'CREATE TABLE v_decision_acta_local_59(usuario_id INTEGER,empresa TEXT,acta_id INTEGER,nombre TEXT,referencia TEXT,ejercicio_referencia INTEGER,titulo TEXT,estado_codigo TEXT,centro TEXT)',
            'CREATE TABLE v_preparacion_acta_local_39(usuario_id INTEGER,empresa TEXT)',
            'CREATE TABLE v_fechas_planificables_acta(id INTEGER,nombre TEXT,orden INTEGER,codigo TEXT)',
            'CREATE TABLE fechas(id INTEGER PRIMARY KEY,entidad_id INTEGER,entidad_type TEXT,tipo_fecha_id INTEGER,anio INTEGER,mes INTEGER,dia INTEGER,hora INTEGER,minuto INTEGER,origen_oficial INTEGER,referencia_origen TEXT,referencia_contexto TEXT,rectificada_id INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            "CREATE VIEW v_directorio_actas_88 AS SELECT d.*,a.codigo,CASE d.estado_codigo WHEN '2000000001' THEN 'Borrador' ELSE 'Activa' END estado FROM v_decision_acta_local_59 d JOIN actas a ON a.id=d.acta_id",
            "CREATE VIEW v_fechas_organizativas_88 AS SELECT * FROM fechas WHERE entidad_type='acta' AND origen_oficial=0 AND hora IS NULL",
            'CREATE TRIGGER retirar88 INSTEAD OF UPDATE ON v_fechas_organizativas_88 BEGIN UPDATE fechas SET activo=NEW.activo,deleted_at=NEW.deleted_at WHERE id=OLD.id; END',
            'CREATE TABLE referencias_fecha_acta(fecha_id INTEGER PRIMARY KEY,tipo_referencia_id INTEGER)',
            'CREATE TABLE v_tipos_referencia_fecha_acta(id INTEGER, nombre TEXT, orden INTEGER)',
            'CREATE TABLE usuarios(id INTEGER,username TEXT)',
            'CREATE TABLE auditorias(actor_id INTEGER, referencia_actor TEXT, referencia_elemento TEXT,contexto_actuacion TEXT, referencia_origen TEXT, referencia_fuente TEXT, referencia_correlacion TEXT,referencia_condiciones TEXT,fundamento_registro TEXT,created_at TEXT,accion_auditoria_id INTEGER,origen_auditoria_id INTEGER,resultado_auditoria_id INTEGER)',
            'CREATE TABLE practicas(id INTEGER PRIMARY KEY,nombre TEXT,tipo_practica_id INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'CREATE TABLE titulos_convocatorias_examen(id INTEGER PRIMARY KEY,nombre TEXT,titulo_id INTEGER,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'CREATE TABLE lugares_examen(id INTEGER PRIMARY KEY,nombre TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'CREATE TABLE normativas(id INTEGER PRIMARY KEY,denominacion TEXT,referencia_oficial TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'CREATE TABLE actas_normativas(acta_id INTEGER,normativa_id INTEGER,PRIMARY KEY(acta_id,normativa_id))',
            'CREATE TABLE actas_practicas(id INTEGER PRIMARY KEY,acta_id INTEGER,practica_id INTEGER,lugar_practica_id INTEGER,centro_acta_id INTEGER,nombre TEXT,contexto_condiciones TEXT,referencia_condiciones TEXT)',
            'CREATE TABLE actividades_teoricas(id INTEGER PRIMARY KEY,acta_id INTEGER,nombre TEXT,contexto_condiciones TEXT,referencia_condiciones TEXT)',
            'CREATE TABLE actas_instructores(id INTEGER PRIMARY KEY,acta_id INTEGER,instructor_id INTEGER,funcion_id INTEGER,es_responsable INTEGER,contexto_participacion TEXT,referencia_condiciones TEXT,referencia_fuente TEXT,fundamento_registro TEXT,activo INTEGER DEFAULT 1,deleted_at TEXT)',
            'ALTER TABLE actas ADD convocatoria_prevista_id INTEGER',
            'ALTER TABLE actas ADD lugar_examen_previsto_id INTEGER',
        ] as $sql) DB::statement($sql);
        DB::statement("INSERT INTO actas(id,codigo,tipo_acta_id) VALUES(5,'X_11',1),(6,'XA11',1)");
        DB::statement("INSERT INTO v_decision_acta_local_59 VALUES(2,'prueba_ambito_a',5,'Curso A','A',2026,'PER','2000000001',NULL),(2,'prueba_ambito_a',6,'Curso B','B',2026,'PER','2000000002',NULL)");
        DB::statement("INSERT INTO v_preparacion_acta_local_39 VALUES(2,'prueba_ambito_a')");
        DB::statement("INSERT INTO tipos(id,nombre,codigo,activo,deleted_at) VALUES(1,'Curso','2111300001',1,NULL),(2,'Inicio','2220000001',1,NULL),(3,'Modificar','0110000002',1,NULL),(4,'Web','0113000001',1,NULL),(5,'Correcto','0118000001',1,NULL)");
        DB::statement("INSERT INTO usuarios VALUES(2,'gestor')");
        DB::statement("INSERT INTO v_fechas_planificables_acta VALUES(2,'Inicio',1,'2220000001')");
        DB::statement("CREATE VIEW v_inicio_acta_82 AS SELECT entidad_id acta_id,mes,dia FROM fechas WHERE entidad_type='acta' AND tipo_fecha_id=2");
        DB::statement("INSERT INTO tipos VALUES(20,'Relaciones','222900',1,NULL,NULL,1),(21,'Inicio del vínculo','2229000001',1,NULL,20,1)");
        DB::statement("INSERT INTO v_elementos_acta_82 VALUES(5,'acta_centro',9,'Centro A')");
        $this->withSession(['acceso.usuario'=>2]);
    }

    public function test_normativas_vacias_y_vinculadas_antes_del_calendario(): void
    {
        $this->get(self::URL)->assertOk()
            ->assertSeeTextInOrder(['Sin normativas vinculadas.', 'Calendario del Acta']);

        DB::table('v_resumen_ficha_acta_94')->insert([
            'usuario_id' => 2, 'empresa' => 'prueba_ambito_a', 'acta_id' => 5,
            'grupo' => 'normativas', 'registro' => 7, 'apartado' => 'Directa del Acta',
            'nombre' => 'Normativa de navegación local', 'detalle' => 'REF-NAV-07',
        ]);

        $this->get(self::URL)->assertOk()
            ->assertSeeTextInOrder(['Normativa de navegación local', 'REF-NAV-07', 'Calendario del Acta'])
            ->assertDontSeeText('Sin normativas vinculadas.');
    }

    public function test_directorio_ordena_por_nombre_y_limita_la_pagina(): void
    {
        $url='/empresas/prueba_ambito_a/actas/buscar-codigo?estado=todos&campo=nombre&orden=desc';
        $this->get($url)->assertOk()->assertSeeTextInOrder(['Curso B','Curso A'])
            ->assertViewHas('actas',fn($actas)=>$actas->perPage()===15);
    }

    public function test_teoria_sin_condiciones_confirma_el_guardado_antes_de_salir(): void
    {
        $this->withHeaders(['X-FAVM-Guardar-Salida'=>'1','Accept'=>'application/json'])->post(self::URL,[
            'accion'=>'composicion','operacion'=>'alta','grupo'=>'teoria','nombre'=>'Clase inicial','sello'=>$this->sello(),
        ])->assertOk()->assertJson(['guardado'=>true]);
        $this->assertDatabaseHas('actividades_teoricas',['acta_id'=>5,'nombre'=>'Clase inicial','contexto_condiciones'=>null,'referencia_condiciones'=>null]);
    }

    public function test_practica_admite_centro_del_acta_y_rechaza_un_vinculo_ajeno(): void
    {
        DB::statement("INSERT INTO v_composicion_acta_93 VALUES(5,'centros',34,'Centro auxiliar','Impartidor',NULL),(6,'centros',35,'Otro centro','Principal',NULL)");
        DB::table('practicas')->insert(['id'=>7,'nombre'=>'Vela']);
        $datos=['accion'=>'composicion','operacion'=>'alta','grupo'=>'practicas','eleccion_practica'=>'general-7',
            'condiciones'=>'Plan','fuente'=>'Programa','sello'=>$this->sello()];
        $this->post(self::URL,$datos+['ubicacion'=>'centro-35'])->assertSessionHasErrors('ubicacion');
        $this->get(self::URL)->assertOk();
        $this->post(self::URL,$datos+['ubicacion'=>'centro-34'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('actas_practicas',['acta_id'=>5,'centro_acta_id'=>34,'lugar_practica_id'=>null]);
    }

    public function test_documento_tiene_formulario_de_archivo_en_la_ficha(): void
    {
        $this->get(self::URL)->assertOk()->assertSee('id="adjuntar-documento"',false)
            ->assertSee('enctype="multipart/form-data"',false)->assertSee('id="principal101"',false);
    }

    public function test_teoria_y_practica_general_sin_programa_previo(): void
    {
        DB::table('practicas')->insert(['id'=>7,'nombre'=>'Sesión de vela']);
        foreach(['teoria','practicas'] as $grupo){
            $datos=['accion'=>'composicion','operacion'=>'alta','grupo'=>$grupo,'nombre'=>'Sesión de prueba',
                'condiciones'=>'Plan del Gestor','fuente'=>'Programa local','sello'=>$this->sello()];
            if($grupo==='practicas')$datos['eleccion_practica']='general-7';
            $this->post(self::URL,$datos)->assertSessionHasNoErrors()->assertRedirect();
        }
        $this->assertDatabaseHas('actas_practicas',['acta_id'=>5,'practica_id'=>7]);
        $this->assertDatabaseHas('actividades_teoricas',['acta_id'=>5,'nombre'=>'Sesión de prueba']);
    }

    public function test_examen_restringe_la_convocatoria_al_titulo(): void
    {
        DB::table('actas')->where('id',5)->update(['titulo_id'=>8]);
        DB::table('titulos_convocatorias_examen')->insert(['id'=>1,'nombre'=>'Otra convocatoria','titulo_id'=>9]);
        $datos=['accion'=>'examen_previsto','convocatoria_prevista_id'=>1,'lugar_examen_previsto_id'=>null,'sello'=>$this->sello()];
        $this->post(self::URL,$datos)->assertSessionHasErrors('convocatoria_prevista_id');
        DB::table('titulos_convocatorias_examen')->where('id',1)->update(['titulo_id'=>8]);
        $this->post(self::URL,$datos)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('actas',['id'=>5,'convocatoria_prevista_id'=>1]);
    }

    public function test_normativa_directa_se_vincula_una_vez(): void
    {
        DB::table('normativas')->insert(['id'=>4,'denominacion'=>'Normativa de ensayo','referencia_oficial'=>'Prueba']);
        $datos=['accion'=>'normativa_directa','normativa_id'=>4,'sello'=>$this->sello()];
        $this->post(self::URL,$datos)->assertSessionHasNoErrors()->assertRedirect();
        $this->post(self::URL,$datos)->assertSessionHasErrors('normativa_id');
        $this->assertDatabaseCount('actas_normativas',1);
    }

    public function test_instructor_adicional_pertenece_a_la_empresa(): void
    {
        DB::statement("INSERT INTO tipos(id,codigo,nombre,activo) VALUES(70,'211401','Funciones',1)");
        DB::statement("INSERT INTO tipos(id,codigo,nombre,activo,padre_id) VALUES(71,'2114010004','Auxiliar',1,70)");
        DB::statement("INSERT INTO v_instructores_empresa_local_60 VALUES('prueba_ambito_a',8,'Docente A'),('prueba_ambito_b',9,'Docente B')");
        $datos=['accion'=>'docente_acta','funcion_docente'=>71,'sello'=>$this->sello()];
        $this->post(self::URL,$datos+['docente_id'=>9])->assertStatus(422);
        $this->post(self::URL,$datos+['docente_id'=>8])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('actas_instructores',['acta_id'=>5,'instructor_id'=>8,'funcion_id'=>71,'contexto_participacion'=>null,'referencia_condiciones'=>null]);
    }

    public function test_directorio_abierta_por_defecto_y_catalogo_completo(): void
    {
        DB::statement("INSERT INTO tipos VALUES(30,'Estados','200000',1,NULL,NULL,1),(31,'Suspendida','2000000005',1,NULL,30,5)");
        $url='/empresas/prueba_ambito_a/actas/buscar-codigo';
        $this->get($url)->assertOk()->assertSeeText('Curso B')->assertDontSeeText('Curso A')->assertSeeText('Suspendida');
        $this->get($url.'?estado=todos&buscar=curso%202026')->assertOk()->assertSeeText('Curso A')->assertSeeText('Curso B');
        $this->get($url.'?estado=2000000005')->assertOk()->assertSeeText('Sin coincidencias');
    }

    public function test_fecha_organizativa_descarta_referencia_oficial(): void
    {
        $this->post(self::URL,['tipo'=>2,'fecha'=>'2027-01-08','sello'=>$this->sello(),'origen_oficial'=>'0','tipo_referencia_id'=>7])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('referencias_fecha_acta',0);
        $this->assertDatabaseHas('fechas',['entidad_id'=>5,'origen_oficial'=>0]);
    }

    public function test_editar_docencia_del_centro_solo_afecta_a_sus_sesiones(): void
    {
        DB::statement("INSERT INTO tipos(id,codigo,activo) VALUES(50,'2115100007',1)");
        DB::statement("INSERT INTO centros_acta(id,acta_id,funcion_id) VALUES(34,5,50)");
        DB::statement("INSERT INTO v_composicion_acta_93 VALUES(5,'centros',34,'Centro A','Principal','Aula'),(5,'teoria',8,'Radio',NULL,NULL)");
        DB::statement("INSERT INTO v_instructores_empresa_local_60 VALUES('prueba_ambito_a',8,'Docente A')");
        $datos=['accion'=>'composicion','operacion'=>'editar','grupo'=>'centros','registro'=>34,'texto'=>'Aula 2','sello'=>$this->sello()];
        $this->post(self::URL,$datos+['docencias'=>['teoria-99'=>['presente'=>1,'ids'=>[8]]]])->assertStatus(422);
        $this->post(self::URL,$datos+['docencias'=>['teoria-8'=>['presente'=>1,'ids'=>[8]]]])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('actividades_teoricas_instructores',['actividad_teorica_id'=>8,'instructor_id'=>8]);
    }

    public function test_seleccion_del_campo_de_busqueda_independiente_del_orden(): void
    {
        $url='/empresas/prueba_ambito_a/actas/buscar-codigo?estado=todos&campo=codigo&orden=desc&buscar=Curso';
        $this->get($url.'&buscar_en=nombre')->assertOk()->assertViewHas('actas',fn($a)=>$a->count()===2);
        $this->get($url.'&buscar_en=codigo')->assertOk()->assertViewHas('actas',fn($a)=>$a->isEmpty());
        $this->get($url.'&buscar_en=todos')->assertOk()->assertViewHas('actas',fn($a)=>$a->count()===2);
        $this->get($url.'&buscar_en=invalido')->assertSessionHasErrors('buscar_en');
    }

    public function test_reasigna_solo_la_actividad_del_acta_y_filtra_el_calendario(): void
    {
        DB::statement("INSERT INTO tipos(id,codigo,activo) VALUES(50,'2115100007',1)");
        DB::statement("INSERT INTO centros_acta(id,acta_id,funcion_id) VALUES(34,5,50),(35,5,NULL)");
        DB::statement("INSERT INTO v_composicion_acta_93 VALUES(5,'centros',34,'Aula A','Principal',NULL),(5,'centros',35,'Aula B','Auxiliar',NULL),(5,'teoria',8,'Radio',NULL,NULL),(5,'teoria',9,'Carta',NULL,NULL)");
        DB::statement("INSERT INTO horarios_ficha_acta VALUES(1,5,'teoria',8,'2026-12-03','16:00','21:00','Radio',NULL),(2,6,'general',NULL,'2026-12-03','11:00','12:00','Evento ajeno',NULL)");
        $this->get(self::URL)->assertOk()->assertSeeText('Detalle de la actividad')->assertSeeText('16:00–21:00')->assertDontSeeText('Evento ajeno');
        $datos=['accion'=>'asignacion_centro','sello'=>$this->sello(),'centro_origen'=>34,'actividad'=>'teoria-8'];
        $this->post(self::URL,$datos+['centro_destino'=>999])->assertStatus(422);
        $this->post(self::URL,$datos+['centro_destino'=>35])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('centros_actividad_teorica',['actividad_id'=>8,'centro_acta_id'=>35]);
        $this->assertDatabaseMissing('centros_actividad_teorica',['actividad_id'=>9]);
        $this->post(self::URL,$datos+['centro_destino'=>34])->assertConflict();
    }

    private function sello(): string
    {
        return $this->get(self::URL)->assertOk()->viewData('sello');
    }

    public function test_codigo_visible_y_modificable_sin_cambiar_referencia(): void
    {
        $this->post(self::URL,['accion'=>'codigo','codigo'=>'PER / dic.','sello'=>$this->sello()])->assertRedirect();
        $this->assertDatabaseHas('actas',['id'=>5,'codigo'=>'PER / dic.']);
        $this->assertDatabaseHas('auditorias',['referencia_fuente'=>'gestor · PER / dic.']);
    }

    public function test_rechaza_una_edicion_desactualizada(): void
    {
        $sello=$this->sello();
        DB::table('actas')->where('id',5)->update(['codigo'=>'Más reciente']);
        $this->post(self::URL,['accion'=>'codigo','codigo'=>'Otro','sello'=>$sello])->assertStatus(409);
    }

    public function test_busqueda_trata_el_guion_bajo_como_texto(): void
    {
        $this->get('/empresas/prueba_ambito_a/actas/buscar-codigo?estado=todos&buscar=X_')->assertOk()->assertSeeText('Curso A')->assertDontSeeText('Curso B');
    }

    public function test_orden_descendente_de_codigo(): void
    {
        $this->get('/empresas/prueba_ambito_a/actas/buscar-codigo?estado=todos&orden=desc')->assertOk()->assertSeeTextInOrder(['Curso A','Curso B']);
    }

    public function test_fecha_rectificada_conserva_antecedente(): void
    {
        $this->post(self::URL,['tipo'=>2,'fecha'=>'2026-12-03','sello'=>$this->sello()])->assertRedirect();
        $this->post(self::URL,['tipo'=>2,'antecedente'=>1,'fecha'=>'2026-12-05','sello'=>$this->sello()])->assertRedirect();
        $this->assertDatabaseHas('fechas',['id'=>1,'dia'=>3]);
        $this->assertDatabaseHas('fechas',['rectificada_id'=>1,'dia'=>5]);
        self::assertCount(1,$this->get(self::URL)->viewData('filas'));
    }

    public function test_retirar_fecha_rectificada_conserva_los_registros(): void
    {
        $this->post(self::URL,['tipo'=>2,'fecha'=>'2026-12-03','sello'=>$this->sello()]);
        $this->post(self::URL,['tipo'=>2,'antecedente'=>1,'fecha'=>'2026-12-04','sello'=>$this->sello()]);
        $this->post(self::URL,['accion'=>'retirar_fecha','fecha_id'=>2,'sello'=>$this->sello()])->assertRedirect();
        self::assertCount(0,$this->get(self::URL)->viewData('filas'));
        self::assertSame(2,DB::table('fechas')->where('activo',0)->whereNotNull('deleted_at')->count());
    }

    public function test_acta_ajena_inaccesible(): void
    {
        $this->get(str_replace('ambito_a','ambito_b',self::URL))->assertNotFound();
    }

    public function test_curso_activo_admite_consultar_su_ficha(): void
    {
        $this->get(str_replace('/5/','/6/',self::URL))->assertOk()->assertSeeText('Activa')->assertSeeText('XA11');
    }

    public function test_referencia_posterior_y_observaciones(): void
    {
        $this->post(self::URL,['accion'=>'cabecera','sello'=>$this->sello(),'referencia'=>'EXP-31',
            'descripcion'=>'Curso de primavera','observaciones'=>'Revisar el aula'])->assertRedirect();
        $this->assertDatabaseHas('actas',['id'=>5,'referencia'=>'EXP-31','codigo'=>'X_11']);
        $this->get(self::URL)->assertSeeText('Revisar el aula')->assertSeeText('EXP-31');
    }

    public function test_fecha_oficial_exige_y_muestra_la_fuente(): void
    {
        $datos=['tipo'=>2,'fecha'=>'2027-01-08','sello'=>$this->sello(),'origen_oficial'=>'1'];
        $this->post(self::URL,$datos)->assertSessionHasErrors('referencia_origen');
        DB::statement("INSERT INTO tipos(id,nombre,codigo,activo,deleted_at) VALUES(7,'Resolución oficial','2306000002',1,NULL)");
        DB::statement("INSERT INTO v_tipos_referencia_fecha_acta VALUES(7,'Resolución oficial',2)");
        $this->post(self::URL,$datos+['referencia_origen'=>'Resolución de prueba','tipo_referencia_id'=>7])->assertRedirect();
        $this->assertDatabaseHas('referencias_fecha_acta',['fecha_id'=>1,'tipo_referencia_id'=>7]);
        $this->get(self::URL)->assertSeeText('Resolución de prueba');
    }

    public function test_fecha_de_uso_permanece_en_formulario_y_se_guarda_con_inicio(): void
    {
        $this->get(self::URL)->assertOk()->assertSee('name="inicio_acta"',false);
        $datos=['accion'=>'uso','elemento'=>'acta_centro:9','tipo_uso'=>21,'fecha_uso'=>'2027-01-19','sello'=>$this->sello()];
        $this->from(self::URL)->post(self::URL,$datos)->assertSessionHasErrors('inicio_acta')->assertSessionHasInput('elemento','acta_centro:9');
        $this->assertDatabaseCount('fechas',0);
        $this->get(self::URL)->assertSee('value="2027-01-19"',false)->assertSee('name="inicio_acta"',false);
        $this->post(self::URL,$datos+['inicio_acta'=>'2027-01-10'])->assertRedirect();
        $this->assertDatabaseHas('fechas',['entidad_type'=>'acta','entidad_id'=>5,'dia'=>10,'tipo_fecha_id'=>2]);
        $this->assertDatabaseHas('fechas',['entidad_type'=>'acta_centro','entidad_id'=>9,'dia'=>19,'tipo_fecha_id'=>21]);
        $this->get(self::URL)->assertSeeText('19/1/2027')->assertDontSee('name="inicio_acta"',false);
    }

    public function test_uso_ajeno_no_crea_inicio(): void
    {
        $this->post(self::URL,['accion'=>'uso','elemento'=>'acta_centro:10','tipo_uso'=>21,
            'fecha_uso'=>'2027-01-19','inicio_acta'=>'2027-01-10','sello'=>$this->sello()])->assertSessionHasErrors('elemento');
        $this->assertDatabaseCount('fechas',0);
    }

    public function test_baja_logica_de_practica_conserva_horas_y_resultado(): void
    {
        DB::statement("INSERT INTO v_actas_alumnado_local_61 VALUES(5,2,'prueba_ambito_a')");
        DB::statement("INSERT INTO v_composicion_acta_93 VALUES(5,'practicas',8,'Motor',NULL,NULL),(5,'alumnos',17,'Alumno A',NULL,NULL)");
        DB::statement("INSERT INTO v_alumnos_sesion_93 VALUES(5,'practicas',8,17)");
        DB::statement("INSERT INTO v_retiro_participantes_93 VALUES(5,'practicas',8,3,17)");
        DB::statement("INSERT INTO alumnos_acta_practicas VALUES(3,1,NULL,4.5,23)");
        $this->post(self::URL,['accion'=>'composicion','operacion'=>'retirar','grupo'=>'practicas','registro'=>8,'alumnos'=>[17],'sello'=>$this->sello()])->assertSessionHasNoErrors()->assertRedirect()->assertSessionHas('estado','Composición guardada.');
        $this->assertDatabaseHas('alumnos_acta_practicas',['id'=>3,'activo'=>0,'duracion_realizada_horas'=>4.5,'resultado_id'=>23]);
        $this->assertDatabaseHas('auditorias',['actor_id'=>2,'contexto_actuacion'=>'composicion_acta']);
    }

    public function test_excepcion_requiere_administrador_y_motivo(): void
    {
        DB::statement("INSERT INTO tipos VALUES(41,'Estados','200000',1,NULL,NULL,0),(42,'Abierta','2000000002',1,NULL,41,2)");
        $datos=['accion'=>'estado_excepcional','estado_id'=>42,'sello'=>$this->sello()];
        $this->post(self::URL,$datos)->assertForbidden();
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(2,'prueba_ambito_a','administrador_sistema')");
        $this->post(self::URL,$datos)->assertSessionHasErrors('motivo');
        $this->post(self::URL,$datos+['motivo'=>'Autorización de apertura anticipada'])->assertRedirect();
        $this->assertDatabaseHas('actas',['id'=>5,'estado_acta_id'=>42]);
        $this->assertDatabaseHas('auditorias',['actor_id'=>2,'contexto_actuacion'=>'excepcion_estado_acta','fundamento_registro'=>'2000000001 → 2000000002 · Autorización de apertura anticipada']);
    }
    public function test_excepcion_sin_auditoria_revierte_el_estado(): void
    {
        DB::statement("INSERT INTO tipos VALUES(41,'Estados','200000',1,NULL,NULL,0),(42,'Cerrada','2000000003',1,NULL,41,3)");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(2,'prueba_ambito_a','administrador_sistema')");
        DB::table('tipos')->where('codigo','0118000001')->update(['activo'=>0]);
        $this->post(self::URL,['accion'=>'estado_excepcional','estado_id'=>42,'motivo'=>'Revisión administrativa','sello'=>$this->sello()])->assertStatus(409);
        $this->assertDatabaseHas('actas',['id'=>5,'estado_acta_id'=>null]);
        $this->assertDatabaseCount('auditorias',0);
    }


    public function test_buques_y_recursos_solo_del_acta_consultada(): void
    {
        DB::statement("INSERT INTO v_resumen_ficha_acta_94 VALUES(2,'prueba_ambito_a',5,'buques',1,'Buque del Acta','Lancha Alba','Apoyo',7),(2,'prueba_ambito_a',6,'buques',2,'Buque del Acta','Lancha ajena',NULL,8)");
        $this->get(self::URL)->assertOk()->assertSeeText('Lancha Alba')->assertSeeText('Apoyo')
            ->assertDontSeeText('Lancha ajena')->assertSee('id="grupo-desplazamientos"',false);
    }

    public function test_buque_se_asigna_a_la_practica_de_la_empresa(): void
    {
        DB::statement("INSERT INTO v_composicion_acta_93 VALUES(5,'practicas',8,'Motor',NULL,NULL)");
        DB::statement("INSERT INTO v_recursos_buque_local_63 VALUES(7,'prueba_ambito_a','Alba'),(9,'prueba_ambito_b','Ajeno')");
        $datos=['accion'=>'buque_practica','registro'=>8,'buque_id'=>7,'contexto'=>'Maniobras','condiciones'=>'Programa','compromiso'=>'Reserva','fundamento'=>'Sesión de motor','sello'=>$this->sello()];
        $this->post(self::URL,array_replace($datos,['buque_id'=>9]))->assertStatus(422);
        $this->post(self::URL,$datos)->assertSessionHasNoErrors()->assertSessionHas('estado','Buque asignado a la práctica.');
        $this->assertDatabaseHas('v_asignaciones_buque_practica_95',['acta_id'=>5,'acta_practica_id'=>8,'buque_id'=>7]);
        $this->assertDatabaseHas('auditorias',['actor_id'=>2,'contexto_actuacion'=>'asignar_buque_practica']);
    }
}
