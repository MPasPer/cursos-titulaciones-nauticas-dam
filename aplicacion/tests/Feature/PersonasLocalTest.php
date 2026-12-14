<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

final class PersonasLocalTest extends TestCase
{
    private const A = '/empresas/prueba_ambito_a/personas';
    private const B = '/empresas/prueba_ambito_b/personas';

    protected function setUp(): void
    {
        parent::setUp();
        $this->directorioTemporal=sys_get_temp_dir().'/favm-doc-'.Str::uuid();
        config(['archivo_documental.raiz'=>$this->directorioTemporal]);
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>':memory:',
            'session.driver'=>'array','cache.default'=>'array']);
        DB::purge('sqlite');
        self::assertSame(':memory:',DB::connection()->getDatabaseName());
        foreach ([
            'v_fechas_persona_local_62'=>'id INTEGER PRIMARY KEY,entidad_id INTEGER,entidad_type,tipo_fecha_id INTEGER,anio INTEGER,mes INTEGER,dia INTEGER,activo INTEGER DEFAULT 1,deleted_at,rectificada_id INTEGER,referencia_contexto',
            'alumnos'=>'id INTEGER PRIMARY KEY,codigo_alumno UNIQUE,observaciones_academicas,activo INTEGER DEFAULT 1,deleted_at',
            'direcciones_persona_tipos_local_70'=>'tipo_id INTEGER PRIMARY KEY',
            'evidencias_persona_local_70'=>'id INTEGER PRIMARY KEY,empresa_id INTEGER,persona_id INTEGER,alumno_id INTEGER,instructor_id INTEGER,titulo_id INTEGER,metodo_id INTEGER,referencia,contenido_id INTEGER,actor_id INTEGER,token,UNIQUE(empresa_id,persona_id,token)',
            'instructores'=>'id INTEGER PRIMARY KEY,codigo_instructor,observaciones_docentes,activo INTEGER DEFAULT 1,deleted_at',
            'canales_persona_local_69'=>'persona_id INTEGER,empresa_id INTEGER,canal_id INTEGER,observaciones,PRIMARY KEY(persona_id,empresa_id)',
            'datos_previos_alumno_local_62'=>'persona_id INTEGER PRIMARY KEY,codigo_alumno,observaciones_academicas',
            'prioridades_persona_local_62'=>'persona_id INTEGER,empresa_id INTEGER,prioridad_id INTEGER,PRIMARY KEY(persona_id,empresa_id)',
            'vinculos_consultas_local_73'=>'consulta_id INTEGER PRIMARY KEY,ficha_id INTEGER NOT NULL,CHECK(consulta_id<>ficha_id)',
            'empresas'=>'id INTEGER PRIMARY KEY,codigo,activo,deleted_at',
            'v_perfiles_escritorio_local_52'=>'usuario_id INTEGER,empresa,perfil',
            'v_borradores_actas_local_41'=>'usuario_id INTEGER,empresa,acta_id INTEGER,referencia,nombre',
            'usuarios'=>'id INTEGER PRIMARY KEY,username',
            'titulos'=>'id INTEGER PRIMARY KEY,nombre,activo INTEGER,deleted_at',
            'tipos'=>'id INTEGER PRIMARY KEY,codigo TEXT,nombre,padre_id INTEGER,orden INTEGER,activo INTEGER DEFAULT 1,deleted_at',
            'personas'=>'id INTEGER PRIMARY KEY,nombre,primer_apellido,segundo_apellido,observaciones,sin_segundo_apellido INTEGER,numero_documento,tipo_documento_id INTEGER,sexo_id INTEGER,activo INTEGER DEFAULT 1,deleted_at, UNIQUE(tipo_documento_id,numero_documento)',
            'solicitudes_persona_local_53'=>'id INTEGER PRIMARY KEY,empresa_id INTEGER,persona_id INTEGER,titulo_id INTEGER,token_alta,nombre_contacto,primer_apellido,segundo_apellido,tipo_documento_id INTEGER,numero_documento,sexo_id INTEGER,contacto_solicitud,pendiente,revision INTEGER,fecha_solicitud,UNIQUE(empresa_id,token_alta),UNIQUE(empresa_id,persona_id)',
            'auditorias'=>'id INTEGER PRIMARY KEY,accion_auditoria_id,origen_auditoria_id,resultado_auditoria_id,actor_id,referencia_actor,referencia_elemento,contexto_actuacion,referencia_origen,referencia_fuente,referencia_correlacion,referencia_condiciones,fundamento_registro,created_at',
        ] as $tabla=>$columnas) DB::statement("CREATE TABLE $tabla ($columnas)");
        foreach (['telefonos'=>'numero,tipo_telefono_id,extension,observaciones','emails'=>'email,tipo_email_id,observaciones',
            'direcciones'=>'via,tipo_direccion_id,numero,bloque,portal,piso,puerta,codigo_postal,localidad,provincia,pais,referencia_localizacion,observaciones'] as $tabla=>$campos) {
            DB::statement("CREATE TABLE $tabla(id INTEGER PRIMARY KEY,entidad_type,entidad_id INTEGER,activo INTEGER DEFAULT 1,deleted_at,$campos)");
            DB::statement("CREATE TABLE versiones_$tabla(id INTEGER PRIMARY KEY,entidad_type,entidad_id INTEGER,registro_id,numero_version,version_anterior_id,actor_usuario_id,referencia_actuacion,origen_actuacion,fundamento_actuacion,contenido_contexto_id,activo_registro,$campos)");
        }
        DB::statement('CREATE TABLE seguimiento_consultas_local_57(solicitud_id INTEGER PRIMARY KEY,estado TEXT,resultado TEXT,resuelta_at TEXT)');
        DB::statement('CREATE TABLE destinos_persona_local_56(persona_id INTEGER,empresa_id INTEGER,modalidad TEXT,sin_opcionales INTEGER,telefono_id INTEGER,email_id INTEGER,PRIMARY KEY(persona_id,empresa_id,modalidad))');
        DB::statement('CREATE TABLE preferencias_comunicacion(id INTEGER PRIMARY KEY,persona_id INTEGER UNIQUE,contexto_preferencias,reglas,referencia_condiciones,referencia_fuente,fundamento_registro)');
        DB::statement('CREATE TABLE contenidos_conservados(id INTEGER PRIMARY KEY,referencia,tipo_medio,codificacion,contenido,longitud_bytes,algoritmo_huella,huella,referencia_fuente,fundamento_conservacion)');
        DB::statement(<<<'SQL'
CREATE VIEW v_fichas_persona_local_53 AS
SELECT s.id, e.codigo empresa,s.persona_id,s.revision,s.titulo_id,t.nombre titulo,s.fecha_solicitud,
 COALESCE(p.nombre,s.nombre_contacto) nombre, COALESCE(p.primer_apellido,s.primer_apellido) primer_apellido,
 COALESCE(p.segundo_apellido,s.segundo_apellido) segundo_apellido,COALESCE(p.numero_documento,s.numero_documento) numero_documento,
 COALESCE(p.tipo_documento_id,s.tipo_documento_id) tipo_documento_id,COALESCE(p.sexo_id,s.sexo_id) sexo_id,
 s.contacto_solicitud,s.pendiente
FROM solicitudes_persona_local_53 s JOIN empresas e ON e.id=s.empresa_id
LEFT JOIN personas p ON p.id=s.persona_id LEFT JOIN titulos t ON t.id=s.titulo_id
WHERE e.activo=1 AND e.deleted_at IS NULL AND (s.persona_id IS NULL OR (p.activo=1 AND p.deleted_at IS NULL))
SQL);
        DB::statement('CREATE TABLE documentos(id INTEGER PRIMARY KEY,nombre,contexto_documental,tipo_documento_id INTEGER,referencia_documental,activo INTEGER DEFAULT 1,deleted_at)');
        DB::statement('CREATE TABLE archivo_vinculos_local_71(empresa_id INTEGER,entidad_type,entidad_id INTEGER,documento_id INTEGER,contenido_id INTEGER,actor_id INTEGER,token,UNIQUE(empresa_id,entidad_type,entidad_id,token))');
        DB::statement('CREATE VIEW v_archivo_documental_71 AS SELECT v.*,d.nombre,d.tipo_documento_id,t.nombre clase,d.referencia_documental ruta_relativa,c.tipo_medio,c.contenido,c.huella FROM archivo_vinculos_local_71 v JOIN documentos d ON d.id=v.documento_id JOIN contenidos_conservados c ON c.id=v.contenido_id JOIN tipos t ON t.id=d.tipo_documento_id WHERE d.activo=1 AND d.deleted_at IS NULL');
        DB::statement("INSERT INTO empresas VALUES(1,'prueba_ambito_a',1,NULL),(2,'prueba_ambito_b',1,NULL)");
        DB::statement("INSERT INTO usuarios VALUES(7,'gestor')");
        DB::statement("INSERT INTO v_perfiles_escritorio_local_52 VALUES(7,'prueba_ambito_a','gestor'),(8,'prueba_ambito_a','usuario_basico')");
        DB::statement("INSERT INTO v_borradores_actas_local_41 VALUES(7,'prueba_ambito_a',4,'ENSAYO','Acta de ensayo')");
        DB::statement("INSERT INTO titulos VALUES(3,'Título de ensayo',1,NULL)");
        foreach (['120000','110100','011000','011300','011800','130000','130100','140000','222200','511200','712500','712100'] as $codigo) {
            $grupo=DB::table('tipos')->insertGetId(['codigo'=>$codigo,'nombre'=>'Grupo']);
            DB::table('tipos')->insert(['codigo'=>$codigo.'0001','padre_id'=>$grupo,'nombre'=>'Opción']);
            if ($codigo==='011000') DB::table('tipos')->insert(['codigo'=>$codigo.'0002','padre_id'=>$grupo,'nombre'=>'Modificar']);
        }
        DB::statement("INSERT INTO direcciones_persona_tipos_local_70 SELECT id FROM tipos WHERE codigo='1400000001'");
        DB::statement('CREATE VIEW v_adjuntos_persona_local_70 AS SELECT e.id,e.empresa_id,e.persona_id,c.tipo_medio,c.contenido FROM evidencias_persona_local_70 e JOIN contenidos_conservados c ON c.id=e.contenido_id');
    }

    private function prepararActasDeAlumno(): void
    {
        DB::statement('ALTER TABLE titulos ADD COLUMN abreviatura TEXT');
        DB::statement('CREATE TABLE v_actas_alumnado_local_61(usuario_id INTEGER,empresa TEXT,acta_id INTEGER,nombre TEXT,referencia TEXT,ejercicio_referencia INTEGER,estado TEXT)');
        DB::statement('CREATE TABLE alumnos_acta(id INTEGER PRIMARY KEY,acta_id INTEGER,alumno_id INTEGER,codigo_expediente TEXT,activo INTEGER,deleted_at TEXT)');
    }

    private function datos(): array
    {
        return ['nombre'=>'Mar de Ensayo','primer_apellido'=>'Demostración','accion'=>'guardar','token_alta'=>(string)Str::uuid(),'titulo_id'=>3,
            'tipo_documento_id'=>DB::table('tipos')->where('codigo','1200000001')->value('id'),
            'sexo_id'=>DB::table('tipos')->where('codigo','1101000001')->value('id'),'numero_documento'=>'00000000T'];
    }

    private function completa(): array
    {
        return array_merge($this->datos(),['accion'=>'identificar','primer_apellido'=>'Demostración','sin_segundo_apellido'=>1,
            'correo'=>'ensayo@example.org','tipo_email_id'=>DB::table('tipos')->where('codigo','1300000001')->value('id'),
            'automatico'=>'nuevo_correo','manual'=>'sin_opcionales',
            'tipo_documento_id'=>DB::table('tipos')->where('codigo','1200000001')->value('id'),
            'sexo_id'=>DB::table('tipos')->where('codigo','1101000001')->value('id'),'numero_documento'=>'00000000T']);
    }

    public function test_consulta_solo_nombre_sin_persona_y_sin_notificaciones(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $datos = ['accion'=>'guardar','token_alta'=>(string) Str::uuid()];
        $this->post(self::A,$datos)->assertSessionHasErrors('nombre');
        $this->post(self::A,$datos+['nombre'=>'Mar'])->assertRedirect();
        $this->assertDatabaseHas('solicitudes_persona_local_53',['nombre_contacto'=>'Mar','persona_id'=>null]);
        $this->assertDatabaseCount('preferencias_comunicacion',0);
    }

    public function test_persona_exige_apellidos_contacto_y_ambas_decisiones(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $base=$this->completa();
        foreach (['primer_apellido','tipo_documento_id','numero_documento','sexo_id','automatico','manual'] as $campo) {
            $d=$base; unset($d[$campo]);
            $this->post(self::A,$d)->assertSessionHasErrors($campo);
        }
        $d=$base; unset($d['sin_segundo_apellido']);
        $this->post(self::A,$d)->assertSessionHasErrors('segundo_apellido');
        $this->post(self::A,$base+['segundo_apellido'=>'Prueba'])->assertSessionHasErrors('segundo_apellido');
        unset($base['correo']);
        $this->post(self::A,$base)->assertSessionHasErrors('telefono');
        $this->assertDatabaseCount('personas',0);
    }

    public function test_alta_directa_con_direccion_y_preferencias_independientes(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $this->get(self::A.'/nueva?modo=persona')->assertOk()->assertSee('Preferencias de notificación');
        $d=$this->completa(); unset($d['sin_segundo_apellido']);
        $d['manual']='nuevo_telefono';
        $this->post(self::A,$d+['segundo_apellido'=>'Ensayo','telefono'=>'+34 600 000 000','direccion'=>'Calle de ensayo',
            'tipo_telefono_id'=>DB::table('tipos')->where('codigo','1301000001')->value('id'),
            'tipo_direccion_id'=>DB::table('tipos')->where('codigo','1400000001')->value('id')])->assertRedirect();
        $this->assertDatabaseHas('personas',['sin_segundo_apellido'=>0,'segundo_apellido'=>'Ensayo']);
        $this->assertDatabaseHas('destinos_persona_local_56',['modalidad'=>'automatico','email_id'=>1]);
        $this->assertDatabaseHas('destinos_persona_local_56',['modalidad'=>'manual','telefono_id'=>1]);
        foreach (['emails','telefonos','direcciones'] as $tabla) $this->assertDatabaseCount('versiones_'.$tabla,1);
    }

    public function test_destino_ajeno_revierte_el_conjunto_y_conserva_consulta(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->datos())->assertRedirect();
        $d=$this->completa(); $d['manual']='correo:999';
        $this->post(self::A.'/1',$d+['revision'=>1])->assertSessionHasErrors('manual');
        $this->assertDatabaseHas('solicitudes_persona_local_53',['revision'=>1,'persona_id'=>null]);
        foreach (['personas','emails','versiones_emails','destinos_persona_local_56'] as $tabla) $this->assertDatabaseCount($tabla,0);
    }

    public function test_pendientes_propuesta_resolucion_y_reapertura(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $d = $this->datos()+['pendiente'=>'Fecha de la práctica','resultado'=>'Sábado por confirmar'];
        $this->post(self::A,$d)->assertRedirect();
        $this->get(self::A.'?estado=pendiente')->assertOk()->assertSee('Fecha de la práctica')->assertSee('Sábado por confirmar');
        $d['estado']='resuelta'; $d['revision']=1; $d['resultado']=' ';
        $this->post(self::A.'/1',$d)->assertSessionHasErrors('resultado');
        $d['resultado']='Fecha confirmada con la interesada.';
        $this->post(self::A.'/1',$d)->assertRedirect();
        $this->get(self::A.'?estado=pendiente')->assertOk()->assertDontSee('Fecha de la práctica');
        $this->get(self::A.'?estado=resuelta')->assertOk()->assertSee($d['resultado']);
        $this->post(self::A.'/1/consulta',['estado'=>'pendiente','revision'=>2,'pendiente'=>$d['pendiente'],'resultado'=>$d['resultado']])->assertRedirect();
        $this->assertDatabaseHas('seguimiento_consultas_local_57',['estado'=>'pendiente','resuelta_at'=>null,'resultado'=>$d['resultado']]);
    }

    public function test_la_identificacion_conserva_la_consulta_y_el_alta_directa_no_la_crea(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertRedirect();
        $this->assertDatabaseCount('seguimiento_consultas_local_57',0);
        $this->post(self::A,$this->datos())->assertRedirect();
        $d=$this->completa(); $d['numero_documento']='12345678Z';
        $this->post(self::A.'/2',$d+['revision'=>1])->assertRedirect();
        $this->assertDatabaseHas('seguimiento_consultas_local_57',['solicitud_id'=>2,'estado'=>'pendiente']);
        $this->post(self::A.'/2/consulta',['revision'=>2,'estado'=>'resuelta','resultado'=>'Atendida'])->assertRedirect();
        $this->assertDatabaseHas('seguimiento_consultas_local_57',['solicitud_id'=>2,'estado'=>'resuelta','resultado'=>'Atendida']);
        $this->post(self::A.'/2/consulta',['revision'=>2,'estado'=>'pendiente'])->assertStatus(409);
    }

    public function test_formato_indica_un_ejemplo_del_tipo_de_documento(): void
    {
        $d = $this->datos();
        $grupo = DB::table('tipos')->where('codigo','120000')->value('id');
        $nie = DB::table('tipos')->insertGetId(['padre_id'=>$grupo,'codigo'=>'1200000002','nombre'=>'NIE']);
        $this->withSession(['acceso.usuario'=>7]);
        foreach ([$d['tipo_documento_id']=>'DNI: 12345678Z',$nie=>'NIE: X1234567L'] as $tipo=>$ejemplo) {
            $d['tipo_documento_id'] = $tipo;
            $d['numero_documento'] = '0';
            $this->post(self::A,$d)->assertSessionHasErrors(['numero_documento'=>'Revisa el formato y la letra. Ejemplo de '.$ejemplo.'.']);
        }
        $this->assertDatabaseCount('solicitudes_persona_local_53',0);
    }

    public function test_acceso_por_empresa_perfil_y_sesion(): void
    {
        $this->get(self::A)->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>8])->post(self::A,$this->datos())->assertForbidden();
        $this->withSession(['acceso.usuario'=>7])->get(self::B)->assertForbidden();
        $this->get(self::A.'/nueva')->assertOk()->assertSee('Guardar solicitud');
    }

    public function test_solicitud_previa_busqueda_y_recuperacion(): void
    {
        $d=$this->datos();
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$d)->assertRedirect();
        $this->post(self::A,$d)->assertRedirect();
        $this->assertDatabaseCount('personas',0);
        $this->assertDatabaseCount('solicitudes_persona_local_53',1);
        $this->assertDatabaseCount('auditorias',1);
        $this->get(self::A.'?buscar=Ensayo&pendientes=1')->assertOk()->assertSee('Mar de Ensayo');
        $this->get(self::A.'?buscar=Inexistente')->assertOk()->assertDontSee('Mar de Ensayo');
        $this->get(self::A.'/1')->assertOk()->assertSee('Imprimir resumen guardado');
    }

    public function test_completa_la_misma_ficha_y_detecta_revision_antigua(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->datos())->assertRedirect();
        $d=$this->completa()+['revision'=>1];
        $this->post(self::A.'/1',$d)->assertRedirect();
        $this->assertDatabaseHas('solicitudes_persona_local_53',['id'=>1,'revision'=>2,'persona_id'=>1]);
        $this->post(self::A.'/1',$d)->assertStatus(409);
        $this->get(self::A.'/1')->assertOk()->assertSee('Persona identificada');
        $this->assertDatabaseCount('personas',1);
    }

    public function test_documento_invalido_duplicado_y_tipo_ajeno(): void
    {
        $d=$this->completa();
        $this->withSession(['acceso.usuario'=>7])->post(self::A,array_merge($d,['numero_documento'=>'00000000A']))->assertSessionHasErrors('numero_documento');
        $this->post(self::A,array_merge($d,['sexo_id'=>$d['tipo_documento_id']]))->assertSessionHasErrors('sexo_id');
        $this->post(self::A,$d)->assertRedirect();
        $this->post(self::A,$this->completa())->assertSessionHasErrors('numero_documento');
        $this->assertDatabaseCount('solicitudes_persona_local_53',1);
        $this->assertDatabaseCount('personas',1);
    }

    public function test_conserva_el_acta_de_origen_y_rechaza_un_origen_ajeno(): void
    {
        $this->withSession(['acceso.usuario'=>7])->get(self::A.'/nueva?acta=4')->assertOk()->assertSee('ENSAYO');
        $this->post(self::A.'?acta=77',$this->datos())->assertNotFound();
        $this->post(self::A.'?acta=4',$this->datos())->assertRedirect(route('personas.ficha',['empresa'=>'prueba_ambito_a','id'=>1,'acta'=>4]));
        $this->assertDatabaseHas('auditorias',['referencia_fuente'=>'gestor ENSAYO']);
    }

    public function test_la_ausencia_de_auditoria_revierte_el_alta(): void
    {
        DB::table('tipos')->where('codigo','0118000001')->update(['activo'=>0]);
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertStatus(409);
        $this->assertDatabaseCount('personas',0);
        $this->assertDatabaseCount('solicitudes_persona_local_53',0);
    }

    public function test_varios_medios_y_destino_adicional_en_el_alta(): void
    {
        $d=$this->completa();
        $d['manual']='extra_correo_0';
        $dir=DB::table('tipos')->where('codigo','1400000001')->value('id');
        $d['direccion']='Calle del Puerto';
        $d['tipo_direccion_id']=$dir;
        $d['adicionales']=['correo'=>[['valor'=>'dos@example.org','tipo'=>$d['tipo_email_id']]],
            'direccion'=>[['valor'=>'Plaza del Mar','tipo'=>$dir,'piso'=>'2']]];
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$d)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('versiones_emails',2);
        $this->assertDatabaseCount('direcciones',2);
        $this->assertDatabaseHas('destinos_persona_local_56',['modalidad'=>'manual','email_id'=>2]);
    }

    public function test_fechas_prioridad_y_datos_academicos_preparados(): void
    {
        $tipo=DB::table('tipos')->where('codigo','2222000001')->value('id');
        $prioridad=DB::table('tipos')->where('codigo','5112000001')->value('id');
        $d=$this->completa()+['codigo_alumno'=>'AL-62','observaciones_academicas'=>'Curso anterior',
            'fechas_personales'=>[$tipo=>'2001-04-15'],'prioridad_id'=>$prioridad];
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$d)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('alumnos',0);
        $this->assertDatabaseHas('datos_previos_alumno_local_62',['persona_id'=>1,'codigo_alumno'=>'AL-62']);
        $this->assertDatabaseHas('prioridades_persona_local_62',['persona_id'=>1,'prioridad_id'=>$prioridad]);
        $this->get(self::A.'/1')->assertOk()->assertSee('AL-62')->assertSee('2001');
        $d['fechas_personales']=[$tipo=>'2001-04-16'];
        $this->post(self::A.'/1',$d+['revision'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('v_fechas_persona_local_62',['dia'=>16,'rectificada_id'=>1,'activo'=>1]);
        $this->assertDatabaseHas('v_fechas_persona_local_62',['dia'=>15,'activo'=>0]);
    }

    public function test_edita_correo_y_conserva_destino_e_historial(): void
    {
        $datos=$this->completa();
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$datos)->assertSessionHasNoErrors();
        $entrada=$this->get(self::A.'/1')->assertOk()->viewData('mediosEditables')['correo'][0];
        unset($datos['correo'],$datos['tipo_email_id']);
        $datos['automatico']='correo:1';
        $datos['guardados']=['correo'=>[1=>['sello'=>$entrada['sello'],'email'=>'otro@example.org']]];
        $this->post(self::A.'/1',$datos+['revision'=>1])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('emails',1);
        $this->assertDatabaseHas('emails',['id'=>1,'email'=>'otro@example.org']);
        $this->assertDatabaseHas('versiones_emails',['registro_id'=>1,'numero_version'=>2,'version_anterior_id'=>1]);
        $this->assertDatabaseHas('destinos_persona_local_56',['modalidad'=>'automatico','email_id'=>1]);
    }

    public function test_directorio_busca_por_palabras_y_prefiere_el_telefono_principal(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $principal=DB::table('tipos')->where('codigo','1301000001')->value('id');
        foreach (['600000001'=>null,'600000002'=>$principal] as $numero=>$tipo) {
            DB::table('telefonos')->insert(['entidad_type'=>'persona','entidad_id'=>1,'numero'=>(string)$numero,'tipo_telefono_id'=>$tipo]);
        }
        $this->get(self::A.'?buscar=Demostraci%20Mar')->assertOk()->assertSee('600000002')->assertDontSee('Registrar consulta');
        $this->get(self::A.'?buscar=Mar%20Inexistente')->assertOk()->assertDontSee('600000002');
        DB::table('telefonos')->where('tipo_telefono_id',$principal)->update(['activo'=>0]);
        $this->get(self::A)->assertOk()->assertSee('600000001');
    }

    public function test_retirar_contacto_versiona_y_exige_otro_destino(): void
    {
        $d=$this->completa();
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$d)->assertSessionHasNoErrors();
        $sello=$this->get(self::A.'/1')->viewData('mediosEditables')['correo'][0]['sello'];
        unset($d['correo'],$d['tipo_email_id']);
        $d+=['guardados'=>['correo'=>[1=>['sello'=>$sello,'retirar'=>1]]],'revision'=>1];
        $this->post(self::A.'/1',$d)->assertSessionHasErrors('telefono');
        $this->assertDatabaseHas('emails',['id'=>1,'activo'=>1]);
        $d['telefono']='600000003';
        $d['tipo_telefono_id']=DB::table('tipos')->where('codigo','1301000001')->value('id');
        $d['automatico']='nuevo_telefono';
        $this->post(self::A.'/1',$d)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('emails',['id'=>1,'activo'=>0]);
        $this->assertDatabaseHas('versiones_emails',['registro_id'=>1,'activo_registro'=>0,'numero_version'=>2]);
    }

    public function test_otro_canal_exige_descripcion_y_conserva_la_consulta_al_editar(): void
    {
        $consulta=$this->datos()+['pendiente'=>'Solicitud previa'];
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$consulta)->assertSessionHasNoErrors();
        $d=$this->completa()+['revision'=>1,'canal_preferido'=>'otro'];
        unset($d['titulo_id']);
        $this->post(self::A.'/1',$d)->assertSessionHasErrors('otro_canal');
        $this->post(self::A.'/1',$d+['otro_canal'=>'Atención concertada'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('canales_persona_local_69',['persona_id'=>1,'empresa_id'=>1,'observaciones'=>'Atención concertada']);
        $this->assertDatabaseHas('solicitudes_persona_local_53',['id'=>1,'titulo_id'=>3,'pendiente'=>'Solicitud previa']);
    }

    public function test_formato_internacional_y_numero_historico(): void
    {
        foreach (['600 123 456'=>'+34 600123456','0033 612345678'=>'+33 612345678','+1 (202) 555-0111'=>'+1 2025550111','12345'=>'12345'] as $dato=>$esperado) {
            $this->assertSame($esperado,\App\Services\TelefonoPresentacion::mostrar((string)$dato));
        }
    }

    public function test_puerto_de_amarre_se_excluye_en_consulta_y_guardado(): void
    {
        $padre=DB::table('tipos')->where('codigo','140000')->value('id');
        $puerto=DB::table('tipos')->insertGetId(['codigo'=>'1400000007','nombre'=>'Puerto de amarre','padre_id'=>$padre]);
        $this->withSession(['acceso.usuario'=>7])->get(self::A.'/nueva?modo=persona')->assertOk()->assertDontSee('Puerto de amarre');
        $this->post(self::A,$this->completa()+['direccion'=>'Calle de ensayo','tipo_direccion_id'=>$puerto])->assertSessionHasErrors('tipo_direccion_id');
    }

    public function test_fecha_personal_por_tipo_y_rectificacion_de_nacimiento(): void
    {
        $tipo=DB::table('tipos')->where('codigo','2222000001')->value('id');
        $d=$this->completa()+['fecha_tipo'=>$tipo,'fecha_valor'=>'1990-01-03'];
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$d)->assertSessionHasNoErrors();
        $d['fecha_valor']='1990-01-04';
        $this->post(self::A.'/1',$d+['revision'=>1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('v_fechas_persona_local_62',['dia'=>4,'activo'=>1,'rectificada_id'=>1]);
    }

    public function test_titulacion_exige_papel_academico_y_conserva_un_solo_registro_al_reintentar(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $d=['titulo_id'=>3,'metodo_id'=>DB::table('tipos')->where('codigo','7125000001')->value('id'),'referencia'=>'Título presentado','token'=>(string)Str::uuid()];
        $url=self::A.'/1/evidencias';
        $this->post($url,$d)->assertForbidden();
        DB::table('alumnos')->insert(['id'=>1]);
        $this->post($url,$d)->assertSessionHasNoErrors()->assertRedirect();
        $this->post($url,$d)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('evidencias_persona_local_70',1);
        $this->get(self::A.'/1')->assertOk()->assertSee('Título presentado');
    }

    public function test_documento_privado_en_ficha_docente(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        DB::table('instructores')->insert(['id'=>1]);
        $bytes="%PDF-1.4\nDocumento de ensayo\n%%EOF";
        $archivo=\Illuminate\Http\UploadedFile::fake()->createWithContent('copia.pdf',$bytes);
        $this->post(self::A.'/1/evidencias',['referencia'=>'Copia aportada','token'=>(string)Str::uuid(),'archivo'=>$archivo])->assertSessionHasNoErrors();
        $this->assertSame($bytes,$this->get(self::A.'/1/evidencias/1')->assertOk()->getContent());
        $this->get(self::B.'/1/evidencias/1')->assertForbidden();
        $this->get(self::A.'/99/evidencias/1')->assertNotFound();
    }

    protected function tearDown(): void
    {
        if (isset($this->directorioTemporal)) \Illuminate\Support\Facades\File::deleteDirectory($this->directorioTemporal);
        parent::tearDown();
    }

    private string $directorioTemporal;

    private function archivoPersona(): array
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        return ['nombre'=>'Autorización de ensayo','clase'=>DB::table('tipos')->where('codigo','7121000001')->value('id'),
            'token'=>(string)Str::uuid(),'archivo'=>\Illuminate\Http\UploadedFile::fake()->createWithContent('copia.pdf',"%PDF-1.4\nCopia de ensayo\n%%EOF")];
    }

    public function test_resumen_antes_de_identificacion_y_docencia_en_su_directorio(): void
    {
        $this->archivoPersona();
        $this->get(self::A.'/1')->assertOk()->assertSeeInOrder(['Resumen','Modificar identificación','Modificar notificaciones'])
            ->assertSee('id="guardar-persona" form="ficha-persona"',false)
            ->assertSee('id="cancelar-persona" data-icono="cancelar"',false)
            ->assertDontSee('Dar de alta como instructor')->assertSee('Documentos de la Persona');
    }

    public function test_archivo_personal_con_copia_privada_y_reintento(): void
    {
        $d=$this->archivoPersona();
        $url='/empresas/prueba_ambito_a/documentos/persona/1';
        $this->get($url)->assertOk()->assertSee('Clase de documento');
        $this->post($url,$d)->assertSessionHasNoErrors()->assertRedirect();
        $this->post($url,$d)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('documentos',1);
        $ruta=DB::table('documentos')->value('referencia_documental');
        $this->assertSame($d['archivo']->getContent(),file_get_contents($this->directorioTemporal.'/'.$ruta));
        $this->assertSame($d['archivo']->getContent(),$this->get($url.'/1')->assertOk()->getContent());
        $this->get(str_replace('ambito_a','ambito_b',$url).'/1')->assertForbidden();
        $this->get(str_replace('persona','instructor',$url).'/1')->assertNotFound();
    }

    public function test_adjunta_documento_al_acta_y_confirma_la_descarga_sin_salir_de_la_pagina(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $url='/empresas/prueba_ambito_a/documentos/acta/4';
        $bytes="%PDF-1.4\nActa de ensayo\n%%EOF";
        $datos=['token'=>(string)Str::uuid(),'clase'=>DB::table('tipos')->where('codigo','7121000001')->value('id'),
            'nombre'=>'Anexo de ensayo','archivo'=>\Illuminate\Http\UploadedFile::fake()->createWithContent('anexo.pdf',$bytes)];
        $cabeceras=['Accept'=>'application/json','X-FAVM-Adjunto'=>'1'];
        $res=$this->post($url,$datos,$cabeceras)->assertOk()->assertJsonStructure(['id','registro','siguiente_token']);
        $this->assertStringContainsString('Anexo de ensayo',$res->json('registro'));
        $this->assertNotSame($datos['token'],$res->json('siguiente_token'));
        $this->post($url,$datos,$cabeceras)->assertOk()->assertJsonPath('id',$res->json('id'));
        $this->assertDatabaseCount('archivo_vinculos_local_71',1);
        $this->assertDatabaseHas('archivo_vinculos_local_71',['empresa_id'=>1,'entidad_type'=>'acta','entidad_id'=>4,'documento_id'=>$res->json('id')]);
        $this->assertSame($bytes,$this->get($url.'/'.$res->json('id').'?descargar=1')->assertOk()->getContent());
    }

    public function test_archivo_rechaza_clase_de_identificacion_y_papel_ausente(): void
    {
        $d=$this->archivoPersona();
        $d['clase']=DB::table('tipos')->where('codigo','1200000001')->value('id');
        $this->post('/empresas/prueba_ambito_a/documentos/persona/1',$d)->assertSessionHasErrors('clase');
        $this->post('/empresas/prueba_ambito_a/documentos/alumno/1',$d)->assertNotFound();
        $this->assertDatabaseCount('documentos',0);
    }

    public function test_alta_de_persona_desde_instructores_continua_en_docencia(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $this->get(self::A.'/nueva?modo=persona&origen=docencia')->assertOk()->assertSee('Volver a Instructores');
        $this->post(self::A.'?origen=docencia',$this->completa())->assertSessionHasNoErrors()
            ->assertRedirect('/empresas/prueba_ambito_a/docencia/1?vista=alta');
        $this->assertDatabaseCount('personas',1);
        $this->assertDatabaseCount('instructores',0);
    }

    public function test_consultas_sucesivas_se_conservan_al_identificar(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $this->post(self::A,$this->datos()+['pendiente'=>'Fechas de vela'])->assertSessionHasNoErrors();
        $otro=['accion'=>'guardar','titular'=>1,'nombre'=>'Mar de Ensayo','pendiente'=>'Prácticas nocturnas','token_alta'=>(string)Str::uuid()];
        $this->post(self::A,$otro)->assertSessionHasNoErrors();
        $this->post(self::A,$otro)->assertRedirect();
        $this->assertDatabaseCount('vinculos_consultas_local_73',1);
        $this->get(self::A.'/2')->assertOk()->assertSee('Fechas de vela')->assertSee('Prácticas nocturnas');
        $this->post(self::A.'/1',$this->completa()+['revision'=>1])->assertSessionHasNoErrors();
        $this->get(self::A.'/1')->assertOk()->assertSee('Prácticas nocturnas');
        $this->get(self::A.'/1?modo=consulta')->assertOk()->assertSee('Abrir Persona')->assertDontSee('Modificar identificación');
        $this->post(self::A.'/2',$this->completa()+['revision'=>1])->assertConflict();
        $this->assertDatabaseCount('personas',1);
    }

    public function test_historial_no_agrupa_homonimos_y_busca_asunto_y_respuesta(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $this->post(self::A,$this->datos()+['pendiente'=>'Consulta original'])->assertSessionHasNoErrors();
        $this->post(self::A,$this->datos()+['pendiente'=>'Homónimo independiente'])->assertSessionHasNoErrors();
        $this->post(self::A,['accion'=>'guardar','titular'=>1,'nombre'=>'Mar','pendiente'=>'Horarios de motor','estado'=>'resuelta','resultado'=>'Turno vespertino','token_alta'=>(string)Str::uuid()])->assertSessionHasNoErrors();
        $this->get(self::A.'/1')->assertOk()->assertSee('Turno vespertino')->assertDontSee('Homónimo independiente');
        $this->get(self::A.'?seccion=consultas&estado=resuelta&buscar=motor%20vespertino')->assertOk()->assertSee('Horarios de motor')->assertDontSee('Homónimo independiente');
        $this->get(self::A.'?estado=pendiente')->assertOk()->assertDontSee('Turno vespertino');
    }

    public function test_consulta_de_persona_existente_y_ambito_autorizado(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $this->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $otro=['accion'=>'guardar','titular'=>1,'nombre'=>'Mar','pendiente'=>'Traslado','token_alta'=>(string)Str::uuid()];
        $this->post(self::B,$otro)->assertForbidden();
        $this->post(self::A,array_replace($otro,['titular'=>999]))->assertNotFound();
        $this->post(self::A,$otro)->assertSessionHasNoErrors();
        $this->get(self::A.'/1')->assertOk()->assertSee('Traslado');
        $this->get(self::A.'/2?modo=consulta')->assertOk()->assertSee('Abrir Persona');
        $this->assertDatabaseCount('seguimiento_consultas_local_57',1);
    }

    public function test_reintentar_alta_y_guardar_cambio_conservan_la_misma_consulta(): void
    {
        $this->withSession(['acceso.usuario'=>7]);
        $d=['accion'=>'guardar','token_alta'=>(string)Str::uuid(),'nombre'=>'Mar','pendiente'=>'Fechas'];
        $this->post(self::A,$d)->assertSessionHasNoErrors();
        $this->post(self::A,$d)->assertSessionHasNoErrors();
        $this->get(self::A.'/1?modo=consulta')->assertOk()->assertSee('data-consulta-guardada',false)->assertDontSee('name="token_alta"',false);
        unset($d['token_alta']);
        $this->post(self::A.'/1?modo=consulta',$d+['revision'=>1,'estado'=>'resuelta','resultado'=>'Fecha confirmada'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('solicitudes_persona_local_53',1);
        $this->assertDatabaseCount('seguimiento_consultas_local_57',1);
        $this->assertDatabaseHas('seguimiento_consultas_local_57',['solicitud_id'=>1,'estado'=>'resuelta']);
    }

    public function test_directorio_academico_busca_por_codigo_y_conserva_el_filtro(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $url=self::A.'?seccion=alumnos&buscar=AL-75';
        $this->get($url)->assertOk()->assertDontSee('Mar de Ensayo');
        DB::table('alumnos')->insert(['id'=>1,'codigo_alumno'=>'AL-75']);
        $this->get($url)->assertOk()->assertSee('Mar de Ensayo')->assertSee(self::A.'/1/alumno?buscar=AL-75');
        $this->prepararActasDeAlumno();
        $this->get(self::A.'/1/alumno?buscar=AL-75')->assertOk()->assertSee('Volver a Alumnos')->assertSee('buscar=AL-75');
    }

    public function test_ficha_academica_limita_actas_y_evidencias_al_alumno_y_empresa(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        DB::table('alumnos')->insert(['id'=>1,'codigo_alumno'=>'AL-75','observaciones_academicas'=>'Preferencia de tarde']);
        $this->prepararActasDeAlumno();
        DB::statement("INSERT INTO v_actas_alumnado_local_61 VALUES (7,'prueba_ambito_a',8,'Curso','ACTA-75',2025,'Borrador'),(7,'prueba_ambito_b',9,'Otro','AJENA-75',2026,'Activa'),(8,'prueba_ambito_a',10,'Otro','PRIVADA-75',2026,'Borrador')");
        DB::statement("INSERT INTO alumnos_acta VALUES(1,8,1,'EXP-75',0,NULL),(2,9,1,NULL,1,NULL),(3,10,1,NULL,1,NULL),(4,8,2,'AJENO',1,NULL)");
        foreach ([1=>'Prueba visible',2=>'Evidencia ajena'] as $empresa=>$texto) {
            DB::table('evidencias_persona_local_70')->insert(['empresa_id'=>$empresa,'persona_id'=>1,'alumno_id'=>1,'titulo_id'=>3,'referencia'=>$texto,'token'=>(string)Str::uuid()]);
        }
        $this->get(self::A.'/1/alumno')->assertOk()->assertSee('Preferencia de tarde')->assertSee('ACTA-75')->assertSee('EXP-75')->assertSee('Retirada')
            ->assertDontSee('AJENA-75')->assertDontSee('PRIVADA-75')->assertDontSee('AJENO')->assertSee('Prueba visible')->assertDontSee('Evidencia ajena');
    }

    public function test_abrir_ficha_academica_exige_papel_activo_y_empresa_autorizada(): void
    {
        $this->get(self::A.'/1/alumno')->assertRedirect('/acceso');
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $this->get(self::A.'/1/alumno')->assertNotFound();
        DB::table('alumnos')->insert(['id'=>1,'activo'=>0]);
        $this->get(self::A.'/1/alumno')->assertNotFound();
        $this->get(self::B.'/1/alumno')->assertForbidden();
        $this->assertDatabaseHas('alumnos',['id'=>1,'activo'=>0]);
    }

    public function test_persona_muestra_datos_academicos_en_lectura_y_guarda_los_otros_datos(): void
    {
        $datos=$this->completa();
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$datos)->assertSessionHasNoErrors();
        DB::table('alumnos')->insert(['id'=>1,'codigo_alumno'=>'AL-76','observaciones_academicas'=>'Prácticas de vela']);
        $this->get(self::A.'/1')->assertOk()->assertSee('AL-76')->assertSee('Prácticas de vela')
            ->assertDontSee('name="codigo_alumno"',false)->assertDontSee('name="observaciones_academicas"',false);
        unset($datos['correo'],$datos['tipo_email_id']);
        $datos['automatico']='correo:1';
        $this->post(self::A.'/1',$datos+['revision'=>1,'observaciones'=>'Nota de Persona'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('alumnos',['id'=>1,'codigo_alumno'=>'AL-76','observaciones_academicas'=>'Prácticas de vela']);
    }

    public function test_edicion_explicita_desde_alumno_y_preparacion_antes_del_alta(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        $this->get(self::A.'/1')->assertOk()->assertSee('Preparar datos académicos');
        $this->get(self::A.'/1?editar=academico')->assertOk()->assertSee('name="codigo_alumno"',false);
        DB::table('alumnos')->insert(['id'=>1]);
        $this->get(self::A.'/1?origen=alumno')->assertOk()->assertDontSee('name="codigo_alumno"',false);
        $this->get(self::A.'/1?origen=alumno&editar=academico')->assertOk()
            ->assertSee('name="codigo_alumno"',false)->assertSee('name="observaciones_academicas"',false);
    }
    public function test_editores_de_alumno_separan_los_campos_y_la_empresa(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        DB::table('alumnos')->insert(['id'=>1,'codigo_alumno'=>'AL-01']);
        $url=self::A.'/1/alumno';
        $this->get($url.'?editar=academico')->assertOk()->assertSee('name="codigo_alumno"',false)
            ->assertDontSee('name="primer_apellido"',false)->assertDontSee('name="titulo_id"',false);
        $academicos=['revision'=>1,'codigo_alumno'=>'AL-02','observaciones_academicas'=>'Turno de tarde'];
        $this->post($url.'/academico',$academicos)->assertSessionHasNoErrors()->assertRedirect($url);
        $this->post($url.'/academico',$academicos)->assertConflict();
        $evidencia=['empresa_id'=>1,'persona_id'=>1,'alumno_id'=>1,'titulo_id'=>3,'referencia'=>'Anterior','token'=>(string)Str::uuid()];
        $id=DB::table('evidencias_persona_local_70')->insertGetId($evidencia);
        $ajeno=DB::table('evidencias_persona_local_70')->insertGetId(array_replace($evidencia,['empresa_id'=>2]));
        $this->get($url.'?editar=titulaciones')->assertOk()->assertSee('Anterior');
        $this->get($url.'?editar=titulaciones&evidencia='.$id)->assertOk()->assertSee('name="referencia"',false)
            ->assertDontSee('name="codigo_alumno"',false)->assertDontSee('name="primer_apellido"',false);
        $datos=['revision'=>2,'titulo_id'=>3,'metodo_id'=>DB::table('tipos')->where('codigo','7125000001')->value('id'),'referencia'=>'Corregida'];
        $this->post($url.'/titulaciones/'.$ajeno,$datos)->assertNotFound();
        $this->post($url.'/titulaciones/'.$id,$datos+['codigo_alumno'=>'OTRO'])->assertSessionHasNoErrors()->assertRedirect($url);
        $this->assertDatabaseHas('evidencias_persona_local_70',['id'=>$id,'referencia'=>'Corregida']);
        $this->assertDatabaseHas('alumnos',['id'=>1,'codigo_alumno'=>'AL-02']);
    }


    public function test_titulaciones_del_instructor_desde_persona(): void
    {
        $this->withSession(['acceso.usuario'=>7])->post(self::A,$this->completa())->assertSessionHasNoErrors();
        DB::table('instructores')->insert(['id'=>1,'codigo_instructor'=>'INS-01']);
        $this->get(self::A.'/1')->assertOk()->assertSee('Abrir ficha de Instructor');
        $url=self::A.'/1/instructor/titulaciones';
        $vuelta='/empresas/prueba_ambito_a/docencia/1';
        $this->get($url.'?nueva=1')->assertOk()->assertSee('name="titulo_id"',false)->assertDontSee('name="codigo_instructor"',false);
        $datos=['titulo_id'=>3,'metodo_id'=>DB::table('tipos')->where('codigo','7125000001')->value('id'),'referencia'=>'Inicial'];
        $this->post(self::A.'/1/evidencias',$datos+['origen'=>'instructor','token'=>(string)Str::uuid()])->assertRedirect($vuelta);
        $id=DB::table('evidencias_persona_local_70')->where('instructor_id',1)->value('id');
        $this->get($url)->assertOk()->assertSee('Inicial');
        $this->get($url.'?evidencia='.$id)->assertOk()->assertSee('Inicial')->assertDontSee('name="codigo_alumno"',false);
        $datos['referencia']='Referencia corregida';
        $this->post($url.'/'.$id,$datos+['revision'=>1])->assertRedirect($vuelta);
        $this->assertDatabaseHas('evidencias_persona_local_70',['id'=>$id,'referencia'=>'Referencia corregida']);
        $this->post($url.'/'.$id,$datos+['revision'=>1])->assertConflict();
        DB::table('evidencias_persona_local_70')->where('id',$id)->update(['instructor_id'=>null]);
        $this->post($url.'/'.$id,$datos+['revision'=>2])->assertNotFound();
    }
}
