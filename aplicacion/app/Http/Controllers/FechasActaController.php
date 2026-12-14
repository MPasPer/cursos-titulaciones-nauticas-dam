<?php

namespace App\Http\Controllers;

use App\Support\FechasPreparacionActa;
use App\Support\CatalogosFichaActa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class FechasActaController extends Controller
{
    public function __invoke(Request $request,string $empresa,int $acta)
    {
        abort_unless(app()->environment('local','testing'),404);
        abort_unless(app()->environment('testing') || config('session.driver')==='file',503);
        $actor=$request->session()->get('acceso.usuario');
        if (!$actor) return redirect()->route('acceso.formulario');
        $respuesta=DB::transaction(function () use ($request,$empresa,$acta,$actor) {
            $permiso=DB::table('v_ficha_estado_93')->where('usuario_id',$actor)
                ->where('empresa',$empresa)->where('acta_id',$acta);
            if ($request->isMethod('post')) {
                abort_unless(DB::table('actas')->where('id',$acta)->whereIn('id',(clone $permiso)->select('acta_id'))
                    ->lockForUpdate()->first(['id']),404);
            }
            $ficha=$permiso->first();
            abort_unless($ficha,404);
            $editable=in_array($ficha->estado_codigo,['2000000001','2000000002'],true);
            $admin=DB::table('v_perfiles_escritorio_local_52')->where('usuario_id',$actor)->where('empresa',$empresa)->where('perfil','administrador_sistema')->exists();
            $excepcion=$request->input('accion')==='estado_excepcional';
            if ($request->isMethod('post')) abort_unless($excepcion ? $admin : $editable,403);
            $estados=$admin ? DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')
                ->whereNotExists(fn($q)=>$q->selectRaw('1')->from('tipos as hijo')->whereColumn('hijo.padre_id','t.id'))->where('g.codigo','200000')->where('g.activo',1)->whereNull('g.deleted_at')->where('t.activo',1)->whereNull('t.deleted_at')
                ->where('t.codigo','<>',$ficha->estado_codigo)->orderBy('t.orden')->get(['t.id','t.nombre','t.codigo']) : collect();
            $cabecera=DB::table('actas as a')->leftJoin('tipos as t','t.id','=','a.tipo_acta_id')
                ->where('a.id',$acta)->first(['a.convocatoria_prevista_id','a.lugar_examen_previsto_id','a.titulo_id','a.tipo_acta_id','a.codigo','a.referencia','a.descripcion','a.observaciones','t.nombre as clase']);
            $opciones=FechasPreparacionActa::opciones();
            $fuentes=DB::table('v_tipos_referencia_fecha_acta')->orderBy('orden')->orderBy('id')->get();
            $filas=DB::table('fechas as f')->join('tipos as t','t.id','=','f.tipo_fecha_id')
                ->leftJoin('referencias_fecha_acta as rf','rf.fecha_id','=','f.id')
                ->leftJoin('tipos as tf','tf.id','=','rf.tipo_referencia_id')
                ->where('f.entidad_type','acta')->where('f.entidad_id',$acta)->where('f.activo',1)->whereNull('f.deleted_at')
                ->whereNotExists(function ($q) {
                    $q->selectRaw('1')->from('fechas as r')->whereColumn('r.rectificada_id','f.id')
                        ->where('r.activo',1)->whereNull('r.deleted_at');
                })->orderBy('f.id')->get(['f.*','t.nombre as tipo','rf.tipo_referencia_id','tf.nombre as clase_fuente']);
            $elementos=DB::table('v_elementos_acta_82')->where('acta_id',$acta)->orderBy('nombre')->get();
            $usos=DB::table('v_elementos_acta_82 as e')->join('fechas as f',function ($join) {
                $join->on('f.entidad_type','=','e.entidad')->on('f.entidad_id','=','e.registro');
            })->join('tipos as t','t.id','=','f.tipo_fecha_id')->where('e.acta_id',$acta)
                ->where('f.activo',1)->whereNull('f.deleted_at')->whereNotExists(function ($q) {
                    $q->selectRaw('1')->from('fechas as r')->whereColumn('r.rectificada_id','f.id')->where('r.activo',1)->whereNull('r.deleted_at');
                })->orderBy('f.id')->get(['f.id','e.nombre','t.nombre as tipo','f.anio','f.mes','f.dia','f.hora','f.minuto','e.entidad','e.registro']);
            $tiposUso=DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('g.codigo','222900')
                ->where('t.activo',1)->whereNull('t.deleted_at')->where('g.activo',1)->whereNull('g.deleted_at')
                ->whereNotExists(fn($q)=>$q->selectRaw('1')->from('tipos as h')->whereColumn('h.padre_id','t.id'))
                ->orderBy('t.orden')->orderBy('t.id')->get(['t.id','t.nombre','t.orden','t.codigo']);
            $composicion=DB::table('v_composicion_acta_93')->where('acta_id',$acta)->orderBy('grupo')->orderBy('registro')->get()->groupBy('grupo');
            $sesionesCentro=\App\Services\DocenciaCentroActa::sesiones($acta,$composicion);
            $grupos=DB::table('v_grupos_acta_93')->where('acta_id',$acta)->first();
            $catalogo=DB::table('v_catalogo_practicas_acta_93')->where('acta_id',$acta)->orderBy('nombre')->get();
            $lugares=DB::table('v_lugares_practica_93')->orderBy('nombre')->get();
            $docentes=DB::table('v_instructores_empresa_local_60')->where('empresa',$empresa)->orderBy('nombre')->get();
            $docencia=DB::table('v_docentes_sesion_93')->where('acta_id',$acta)->get()->groupBy(fn($f)=>$f->grupo.'-'.$f->registro);
            $matriculas=DB::table('v_alumnos_sesion_93')->where('acta_id',$acta)->orderBy('grupo')->orderBy('registro')->orderBy('alumno_acta_id')->get()->groupBy(fn($f)=>$f->grupo.'-'.$f->registro);
            $opcionesCentro=DB::table('v_opciones_centro_acta_93')->where('acta_id',$acta)->orderBy('centro')->orderBy('orden')->get();
            $documentosEditables=DB::table('v_documentos_editables_acta_93')->where('acta_id',$acta)->pluck('documento_id');
            $bajas=DB::table('v_bajas_composicion_93')->where('acta_id',$acta)->get()->map(fn($f)=>$f->grupo.'-'.$f->registro);
            $gestionaAlumnos=DB::table('v_actas_alumnado_local_61')->where('usuario_id',$actor)->where('acta_id',$acta)->where('empresa',$empresa)->exists();
            $equipo=DB::table('v_equipo_acta_local_60')->where('acta_id',$acta)->orderBy('asignacion')->get();
            $asignaciones=DB::table('v_buques_datos_95')->where('acta_id',$acta)->orderBy('id')->get();
            $sello=hash('sha256',json_encode([$sesionesCentro,$filas,$cabecera,$elementos,$usos,$composicion,$matriculas,$ficha,$docencia,$equipo,$asignaciones],JSON_THROW_ON_ERROR));
            $tieneInicio=DB::table('v_inicio_acta_82')->where('acta_id',$acta)->whereNotNull('mes')->whereNotNull('dia')->exists();
            $ruta=compact('empresa','acta');
            if ($request->isMethod('get')) {
                $clasesDocumento=$editable ? CatalogosFichaActa::tiposDelGrupo('712100')->orderBy('t.orden')->orderBy('t.codigo')->get(['t.id','t.nombre']) : collect();
                $catalogosFicha=$editable ? CatalogosFichaActa::listas($cabecera->titulo_id) : [];
                $tiposPractica=$editable ? CatalogosFichaActa::tiposDelGrupo('211300')->orderBy('t.orden')->get(['t.id','t.nombre']) : collect();
                $funcionesDocentes=$editable ? CatalogosFichaActa::tiposDelGrupo('211401')->where('t.codigo','<>','2114010001')->orderBy('t.orden')->get(['t.id','t.nombre']) : collect();
                $buques=$editable && $composicion->has('practicas') ? DB::table('v_recursos_buque_local_63')->where('empresa',$empresa)->orderBy('nombre')->get(['id','nombre']) : collect();
                $resumen=DB::table('v_resumen_ficha_acta_94')->where('acta_id',$acta)->where('usuario_id',$actor)->where('empresa',$empresa)
                    ->orderBy('grupo')->orderBy('registro')->orderBy('apartado')->orderBy('nombre')->get()->groupBy('grupo');
                $instructores=$equipo->pluck('instructor');
                $titulos=DB::table('titulos')->where('activo',1)->whereNull('deleted_at')->orderBy('nombre')->get(['id','nombre','abreviatura']);
                $clases=DB::table('v_tipos_alta_acta')->orderBy('orden')->get();
                $documentosAlumnos=collect();
                if ($composicion->has('alumnos')) {
                    $documentosAlumnos=DB::table('alumnos_acta as aa')->join('personas as p','p.id','=','aa.alumno_id')
                        ->where('aa.acta_id',$acta)->whereIn('aa.id',$composicion->get('alumnos')->pluck('registro'))
                        ->pluck('p.numero_documento','aa.id');
                }
                $alumnos=DB::table('v_alumnado_acta_local_60')->where('acta_id',$acta)->count();
                $elementosConFecha=[
                    'acta_practica'=>$composicion->get('practicas',collect())->pluck('nombre','registro'),
                    'actividad_teorica'=>$composicion->get('teoria',collect())->pluck('nombre','registro'),
                    'alumno_acta'=>$composicion->get('alumnos',collect())->pluck('nombre','registro'),
                    'acta_practica_buque'=>$asignaciones->pluck('nombre_buque','id'),
                ];
                $fechasActividad=collect();
                foreach ($elementosConFecha as $entidad=>$nombres) {
                    if ($nombres->isEmpty()) continue;
                    $fechadas=DB::table('fechas as f')->join('tipos as t','t.id','=','f.tipo_fecha_id')
                        ->where('f.entidad_type',$entidad)->whereIn('f.entidad_id',$nombres->keys())->where('f.activo',1)->whereNull('f.deleted_at')
                        ->whereNotExists(fn($q)=>$q->selectRaw('1')->from('fechas as r')->whereColumn('r.rectificada_id','f.id')->where('r.activo',1)->whereNull('r.deleted_at'))
                        ->orderBy('f.id')->get(['f.id','f.entidad_id as registro','f.entidad_type as entidad','f.anio','f.mes','f.dia','f.hora','f.minuto','t.nombre as tipo']);
                    foreach ($fechadas as $fechaElemento) {
                        $fechaElemento->nombre=$nombres->get($fechaElemento->registro);
                        $fechasActividad->push($fechaElemento);
                    }
                }
                $centrosTeoria=DB::table('centros_actividad_teorica')->whereIn('actividad_id',$composicion->get('teoria',collect())->pluck('registro'))->pluck('centro_acta_id','actividad_id');
                $fichasActividad=DB::table('v_datos_actividad_ficha')->where('acta_id',$acta)->get()->keyBy(fn($a)=>$a->grupo.'-'.$a->registro);
                $horarios=DB::table('horarios_ficha_acta')->where('acta_id',$acta)->orderBy('dia')->orderBy('inicio')->orderBy('id')->get()
                    ->filter(fn($h)=>!in_array($h->grupo,['practicas','teoria'],true) || $composicion->get($h->grupo,collect())->contains('registro',$h->registro));
                return response()->view($editable ? 'actas.fechas' : 'actas.lectura93',compact('editable','fechasActividad','centrosTeoria','fichasActividad','horarios','sesionesCentro','documentosAlumnos','clasesDocumento','funcionesDocentes','catalogosFicha','tiposPractica','buques','asignaciones','resumen','opcionesCentro','documentosEditables','admin','estados','equipo','clases','titulos','ruta','ficha','opciones','filas','sello','cabecera','fuentes','instructores','alumnos','elementos','tiposUso','usos','tieneInicio','composicion','grupos','docencia','catalogo','matriculas','gestionaAlumnos','bajas','lugares','docentes'))
                    ->header('Cache-Control','private, no-store');
            }
            $accion=$request->input('accion');
            if(in_array($accion,['catalogo_ficha','examen_previsto','normativa_directa','docente_acta'],true)){
                abort_unless(hash_equals($sello,(string)$request->input('sello')),409,'La ficha ha cambiado. Ábrela de nuevo.');
                if($accion==='catalogo_ficha'){
                    $clave=$request->validate(['catalogo'=>'required|in:practica,convocatoria,lugar,normativa'])['catalogo'];
                    $autorizacion='Administrador de la sesión';
                    if(!$admin){
                        $cred=$request->validate(['usuario_admin'=>'required|string|max:255','password'=>'required|string|max:1024']);
                        if(!app(\App\Services\AccesoCursos::class)->confirmarCatalogo($cred['usuario_admin'],$cred['password'],$empresa)){
                            return back()->withErrors(['usuario_admin'=>'La autorización administrativa no se ha confirmado.'])->withInput($request->except(['password']));
                        }
                        $autorizacion='Autorizado por '.$cred['usuario_admin'];
                    }
                    $id=CatalogosFichaActa::crear($request,$clave,$cabecera->titulo_id);
                    $grupo=match($clave){'practica'=>'practicas','normativa'=>'normativas',default=>'examen'};
                    $mensaje='Registro creado. Ya puedes seleccionarlo en el Acta.';
                    $fundamento=$clave.' · '.$id.' · '.$autorizacion;
                }elseif($accion==='docente_acta'){
                    $v=$request->validate(['docente_id'=>'required|integer','funcion_docente'=>'required|integer','participacion'=>'nullable|string|max:6000','condiciones_docentes'=>'nullable|string|max:6000']);
                    abort_unless($docentes->contains('id',$v['docente_id']),422);
                    abort_unless(CatalogosFichaActa::tiposDelGrupo('211401')->where('t.codigo','<>','2114010001')->where('t.id',$v['funcion_docente'])->exists(),422);
                    $vinculo=['acta_id'=>$acta,'instructor_id'=>$v['docente_id'],'funcion_id'=>$v['funcion_docente']];
                    if(DB::table('actas_instructores')->where($vinculo)->where('activo',1)->whereNull('deleted_at')->select('id')->exists()){
                        throw ValidationException::withMessages(['docente_id'=>'El instructor ya tiene esa función en el Acta.']);
                    }
                    $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                    DB::table('actas_instructores')->insert($vinculo+['es_responsable'=>0,'contexto_participacion'=>($v['participacion'] ?? null),
                        'referencia_condiciones'=>($v['condiciones_docentes'] ?? null),'referencia_fuente'=>$usuario.' · '.$cabecera->codigo,'fundamento_registro'=>'Asignación por '.$usuario.' en '.$cabecera->codigo]);
                    $grupo='instructores';$mensaje='Instructor asignado al Acta.';$fundamento='Instructor '.$v['docente_id'].' · Función '.$v['funcion_docente'];
                }elseif($accion==='examen_previsto'){
                    $datos=$request->validate(['convocatoria_prevista_id'=>'present|nullable|integer','lugar_examen_previsto_id'=>'present|nullable|integer']);
                    foreach(['convocatoria_prevista_id'=>'convocatoria','lugar_examen_previsto_id'=>'lugar'] as $campo=>$clave){
                        if($datos[$campo]!==null && (int)$datos[$campo] !== (int)$cabecera->$campo && !CatalogosFichaActa::disponibles($clave,$cabecera->titulo_id)->where('id',$datos[$campo])->select('id')->exists()){
                            throw ValidationException::withMessages([$campo=>'La selección ya no está disponible para este Acta.']);
                        }
                    }
                    DB::table('actas')->where('id',$acta)->update($datos);
                    $grupo='examen';$mensaje='Previsión de examen guardada.';
                    $fundamento='Convocatoria '.($datos['convocatoria_prevista_id'] ?? 'pendiente').' · Lugar '.($datos['lugar_examen_previsto_id'] ?? 'pendiente');
                }else{
                    $id=$request->validate(['normativa_id'=>'required|integer'])['normativa_id'];
                    if(!CatalogosFichaActa::disponibles('normativa',$cabecera->titulo_id)->where('id',$id)->select('id')->exists()){
                        throw ValidationException::withMessages(['normativa_id'=>'Selecciona una normativa vigente.']);
                    }
                    $vinculo=['acta_id'=>$acta,'normativa_id'=>$id];
                    if(DB::table('actas_normativas')->where($vinculo)->exists()){
                        throw ValidationException::withMessages(['normativa_id'=>'La normativa ya está vinculada directamente a esta Acta.']);
                    }
                    DB::table('actas_normativas')->insert($vinculo);
                    $grupo='normativas';$mensaje='Normativa vinculada al Acta.';$fundamento='Normativa '.$id;
                }
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,$accion,$fundamento);
                return redirect()->to(route('actas.fechas',$ruta).'#grupo-'.$grupo)->with('estado',$mensaje);
            }
            if ($excepcion) {
                $d=$request->validate(['sello'=>'required|string','estado_id'=>'required|integer','motivo'=>'required|string|max:4000']);
                abort_unless(hash_equals($sello,$d['sello']),409,'La ficha ha cambiado.');
                $destino=$estados->firstWhere('id',$d['estado_id']);
                if (!$destino || trim($d['motivo'])==='') throw ValidationException::withMessages(['motivo'=>'Selecciona otro estado vigente e indica el motivo de la excepción.']);
                $cambios=['estado_acta_id'=>$destino->id];
                if ($destino->codigo==='2000000002') $cambios+=['decision_realizacion'=>1,'fundamento_decision'=>$d['motivo']];
                if ($destino->codigo==='2000000001') $cambios+=['preparacion_consolidada'=>0,'decision_realizacion'=>null,'fundamento_decision'=>$d['motivo']];
                DB::table('actas')->where('id',$acta)->update($cambios);
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'excepcion_estado_acta',$ficha->estado_codigo.' → '.$destino->codigo.' · '.$d['motivo']);
                return redirect()->route('actas.fechas',$ruta)->with('estado','Cambio excepcional de estado guardado.');
            }
            if ($accion==='principal_acta') {
                $seleccion=$request->validate(['instructor_id'=>'present|nullable|integer','sello'=>'required|string']);
                abort_unless(hash_equals($sello,$seleccion['sello']),409,'La ficha ha cambiado.');
                $this->cambiarPrincipal($seleccion,$equipo,$docentes,$ficha,$acta,$actor,$cabecera);
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'editar_acta','Instructor principal: '.($seleccion['instructor_id'] ?? 'sin asignar'));
                return redirect()->to(route('actas.fechas',$ruta).'#grupo-instructores')->with('estado','Instructor principal guardado.');
            }
            if ($request->input('accion')==='identificacion') {
                $c=$request->validate(['sello'=>'required|string','codigo'=>'required|string|max:100','nombre'=>'required|string|max:255',
                    'ejercicio_referencia'=>'required|integer|between:1,9999','referencia'=>'nullable|string|max:100','descripcion'=>'nullable|string|max:6000','observaciones'=>'nullable|string|max:6000']);
                abort_unless(hash_equals($sello,$c['sello']),409,'La ficha ha cambiado. Ábrela de nuevo.');
                unset($c['sello']);
                $seleccion=$request->validate(['titulo_id'=>'sometimes|required|integer','tipo_acta_id'=>'sometimes|required|integer','instructor_id'=>'sometimes|nullable|integer']);
                if (isset($seleccion['titulo_id']) && (int)$seleccion['titulo_id']!==(int)$cabecera->titulo_id) {
                    if ($cabecera->convocatoria_prevista_id || $composicion->has('practicas') || $composicion->has('teoria') || $composicion->has('alumnos') || $ficha->estado_codigo!=='2000000001') {
                        throw ValidationException::withMessages(['titulo_id'=>'El cambio de titulación requiere revisar la participación y la formación ya asignadas.']);
                    }
                    if (!DB::table('titulos')->where('id',$seleccion['titulo_id'])->where('activo',1)->whereNull('deleted_at')->exists()) throw ValidationException::withMessages(['titulo_id'=>'Selecciona un título vigente.']);
                    $c['titulo_id']=$seleccion['titulo_id'];
                }
                if (isset($seleccion['tipo_acta_id']) && (int)$seleccion['tipo_acta_id']!==(int)$cabecera->tipo_acta_id) {
                    if (!DB::table('v_tipos_alta_acta')->where('id',$seleccion['tipo_acta_id'])->exists()) throw ValidationException::withMessages(['tipo_acta_id'=>'Selecciona un tipo vigente.']);
                    $c['tipo_acta_id']=$seleccion['tipo_acta_id'];
                }
                $this->cambiarPrincipal($seleccion,$equipo,$docentes,$ficha,$acta,$actor,$cabecera);
                try { DB::table('actas')->where('id',$acta)->update($c); }
                catch (\Illuminate\Database\UniqueConstraintViolationException $ex) {
                    throw ValidationException::withMessages(['codigo'=>'El código o la referencia ya pertenece a otra Acta de la empresa.']);
                }
                $this->auditar($actor,$acta,$empresa,$c['codigo'],'editar_acta','Modificación de identificación');
                return redirect()->route('actas.fechas',$ruta)->with('estado','Identificación guardada.');
            }
            if ($request->input('accion')==='buque_practica') {
                $d=$request->validate(['registro'=>'required|integer','buque_id'=>'required|integer','sello'=>'required|string','anterior'=>'nullable|integer',
                    'contexto'=>'required_without:anterior|nullable|string|max:2000','condiciones'=>'required_without:anterior|nullable|string|max:2000',
                    'compromiso'=>'required_without:anterior|nullable|string|max:2000','fundamento'=>'required_without:anterior|nullable|string|max:2000']);
                abort_unless(hash_equals($sello,$d['sello']),409);
                $practica=$composicion->get('practicas',collect())->firstWhere('registro',$d['registro']);
                abort_unless($practica,404);
                $anterior=isset($d['anterior']) ? $asignaciones->firstWhere('id',$d['anterior']) : null;
                if (isset($d['anterior'])) abort_unless($anterior && $anterior->acta_practica_id===null && (int)$anterior->buque_id===(int)$d['buque_id'],422);
                else abort_unless(DB::table('v_recursos_buque_local_63')->where('empresa',$empresa)->where('id',$d['buque_id'])->exists(),422);
                if ($asignaciones->where('buque_id',$d['buque_id'])->where('acta_practica_id',$d['registro'])->isNotEmpty()) {
                    throw ValidationException::withMessages(['buque_id'=>'El buque ya está asignado a esta práctica.']);
                }
                if ($anterior) {
                    $n=DB::table('v_buques_previos_95')->where('id',$anterior->id)->where('acta_id',$acta)->whereNull('acta_practica_id')->update(['acta_practica_id'=>$d['registro']]);
                    abort_unless($n===1,409);
                } else {
                    $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                    DB::table('v_asignaciones_buque_practica_95')->insert(['acta_id'=>$acta,'acta_practica_id'=>$d['registro'],'buque_id'=>$d['buque_id'],
                        'contexto_asignacion'=>$d['contexto'],'referencia_condiciones'=>$d['condiciones'],'contexto_compromiso'=>$d['compromiso'],
                        'referencia_fuente'=>$usuario.' · '.$cabecera->codigo,'fundamento_asignacion'=>$d['fundamento']]);
                }
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'asignar_buque_practica','Práctica '.$d['registro'].' · Buque '.$d['buque_id']);
                return redirect()->to(route('actas.fechas',$ruta).'#grupo-practicas')->with('estado','Buque asignado a la práctica.');
            }
            if ($request->input('accion')==='documento') {
                $d=$request->validate(['sello'=>'required|string','documento_id'=>'required|integer','operacion'=>'required|in:editar,baja','nombre'=>'required_if:operacion,editar|string|max:255']);
                abort_unless(hash_equals($sello,$d['sello']),409);
                abort_unless($documentosEditables->contains($d['documento_id']),403);
                $c=$d['operacion']==='editar' ? ['nombre'=>$d['nombre']] : ['activo'=>0,'deleted_at'=>now('UTC')];
                DB::table('documentos')->where('id',$d['documento_id'])->update($c);
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'documento_acta',$d['operacion'].' · documento '.$d['documento_id']);
                return redirect()->route('actas.fechas',$ruta)->with('estado','Ficha documental actualizada.');
            }
            if ($accion==='asignacion_centro') {
                $d=$request->validate(['sello'=>'required|string','centro_origen'=>'required|integer','centro_destino'=>'required|integer','actividad'=>'required|string',
                    'docentes'=>'sometimes|array','docentes.*'=>'integer|distinct']);
                abort_unless(hash_equals($sello,$d['sello']),409,'La ficha ha cambiado. Ábrela de nuevo.');
                $sesion=$sesionesCentro->where('centro',$d['centro_origen'])->firstWhere('clave',$d['actividad']);
                abort_unless($sesion && $composicion->get('centros',collect())->contains('registro',$d['centro_destino']),422);
                if ((int)$d['centro_destino']!==(int)$sesion->centro) {
                    if ($sesion->grupo==='teoria') {
                        DB::table('centros_actividad_teorica')->updateOrInsert(['actividad_id'=>$sesion->id],['centro_acta_id'=>$d['centro_destino']]);
                    } else {
                        DB::table('actas_practicas')->where('acta_id',$acta)->where('id',$sesion->id)
                            ->update(['centro_acta_id'=>$d['centro_destino'],'lugar_practica_id'=>null]);
                    }
                }
                \App\Services\DocenciaCentroActa::actualizar(collect([$sesion]),[$sesion->clave=>['ids'=>$d['docentes'] ?? []]],$docencia,$docentes,(string)$cabecera->codigo);
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'asignacion_centro',$sesion->clave.' · centro '.$d['centro_destino']);
                return redirect()->to(route('actas.fechas',$ruta).'#grupo-centros')->with('estado','Asignación guardada.');
            }
            if ($request->input('accion')==='composicion') {
                $d=$request->validate(['sello'=>'required|string','grupo'=>'required|in:centros,practicas,teoria','registro'=>'nullable|integer|min:1',
                    'operacion'=>'required|in:alta,editar,incorporar,retirar,baja','requisito'=>'nullable|integer','nombre'=>'nullable|string|max:255',
                    'texto'=>'nullable|string|max:6000','condiciones'=>'nullable|string|max:6000','fuente'=>'nullable|string|max:6000',
                    'docente'=>'nullable|integer','lugar'=>'nullable|integer','ubicacion'=>['nullable','regex:/^(centro|lugar)-[1-9][0-9]*$/D'],'cambiar_lugar'=>'sometimes|accepted','alumnos'=>'nullable|array','alumnos.*'=>'integer|distinct']);
                abort_unless(hash_equals($sello,$d['sello']),409,'La composición ha cambiado. Abre otra vez la ficha.');
                $grupo=$d['grupo'];
                $op=$d['operacion'];
                $fila=$composicion->get($grupo,collect())->firstWhere('registro',$d['registro'] ?? null);
                if ($op!=='alta') abort_unless($fila,404);
                $tabla=match($grupo){'centros'=>'centros_acta','teoria'=>'actividades_teoricas','practicas'=>'actas_practicas'};
                if (isset($d['docente'])) abort_unless($docentes->contains('id',$d['docente']),422,'Instructor no disponible.');
                $centroActa=null;
                if (isset($d['ubicacion'])) {
                    [$claseLugar,$idLugar]=explode('-',$d['ubicacion'],2);
                    if ($claseLugar==='centro') {
                        if (!$composicion->get('centros',collect())->contains('registro',$idLugar))
                            throw ValidationException::withMessages(['ubicacion'=>'Elige un centro vinculado a esta Acta.']);
                        $centroActa=(int)$idLugar;
                        unset($d['lugar']);
                    } else $d['lugar']=(int)$idLugar;
                }
                if (isset($d['lugar'])) abort_unless($lugares->contains('id',$d['lugar']),422,'Lugar no disponible.');
                $sesion=$fila->registro ?? null;
                if ($op==='alta') {
                    if ($grupo==='centros') {
                        $v=$request->validate(['centro_id'=>'required|integer','funcion_id'=>'required|integer','texto'=>'required|string|max:500']);
                        $opcion=$opcionesCentro->where('centro_id',$v['centro_id'])->firstWhere('funcion_id',$v['funcion_id']);
                        if (!$opcion) throw ValidationException::withMessages(['centro_id'=>'Revisa el centro y la función disponibles para este Acta.']);
                        $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                        $sesion=DB::table('centros_acta')->insertGetId(['acta_id'=>$acta,'centro_id'=>$opcion->centro_id,'funcion_id'=>$opcion->funcion_id,'contexto_participacion'=>$v['texto'],'referencia_fuente'=>$usuario.' · '.$cabecera->codigo]);
                    } elseif ($grupo==='practicas') {
                        $eleccion=$request->validate(['eleccion_practica'=>['sometimes','required','regex:/^(titulo|general)-[1-9][0-9]*$/D']]);
                        [$origen,$id]=isset($eleccion['eleccion_practica']) ? explode('-',$eleccion['eleccion_practica'],2) : ['titulo',$d['requisito'] ?? null];
                        if($origen==='titulo'){
                            $requisito=$catalogo->firstWhere('requisito_id',$id);
                            abort_unless($requisito,422,'Selecciona una práctica vigente del título.');
                            $valores=['practica_id'=>$requisito->practica_id,'modalidad_prevista_id'=>$requisito->modalidad_id,
                                'contexto_condiciones'=>$requisito->condiciones,'referencia_condiciones'=>$requisito->referencia_fuente];
                            $nombre=$requisito->nombre;
                        }else{
                            $p=CatalogosFichaActa::disponibles('practica',$cabecera->titulo_id)->where('id',$id)->first(['id','nombre']);
                            abort_unless($p,422,'Selecciona una práctica vigente del catálogo.');
                            $contexto=$request->validate(['condiciones'=>'required|string|max:6000','fuente'=>'required|string|max:6000']);
                            $valores=['practica_id'=>$p->id,'contexto_condiciones'=>$contexto['condiciones'],'referencia_condiciones'=>$contexto['fuente']];
                            $nombre=$p->nombre;
                        }
                        $sesion=DB::table($tabla)->insertGetId($valores+['acta_id'=>$acta,'centro_acta_id'=>$centroActa,'lugar_practica_id'=>$d['lugar'] ?? null,'nombre'=>$d['nombre'] ?? $nombre]);
                    } else {
                        $v=$request->validate(['nombre'=>'required|string|max:255','condiciones'=>'nullable|string|max:6000','fuente'=>'nullable|string|max:6000']);
                        $sesion=DB::table($tabla)->insertGetId(['acta_id'=>$acta,'nombre'=>$v['nombre'],'contexto_condiciones'=>($v['condiciones'] ?? null),'referencia_condiciones'=>($v['fuente'] ?? null)]);
                    }
                } elseif ($op==='baja') {
                    if ($grupo==='centros' && $sesionesCentro->contains('centro',$fila->registro)) throw ValidationException::withMessages(['registro'=>'Reasigna sus actividades antes de retirar este centro.']);
                    if ($grupo==='centros' && DB::table('actas_practicas')->where('acta_id',$acta)->where('centro_acta_id',$fila->registro)->where('activo',1)->whereNull('deleted_at')->select('id')->exists())
                        throw ValidationException::withMessages(['registro'=>'Cambia el lugar de las prácticas vinculadas antes de retirar este centro.']);
                    abort_if($grupo==='practicas' && $asignaciones->contains('acta_practica_id',$fila->registro),409,'Esta práctica tiene buques asignados.');
                    abort_unless($bajas->contains($grupo.'-'.$fila->registro),409,'Este registro ya tiene actividad vinculada.');
                    DB::table($tabla)->where('id',$fila->registro)->where('acta_id',$acta)->update(['activo'=>0,'deleted_at'=>now('UTC')]);
                } elseif ($op==='editar') {
                    if ($grupo==='centros' && $request->has('docencias')) {
                        $asignacion=$request->validate(['docencias'=>'array','docencias.*'=>'array:presente,ids','docencias.*.presente'=>'required|in:1',
                            'docencias.*.ids'=>'sometimes|array','docencias.*.ids.*'=>'integer|min:1']);
                        \App\Services\DocenciaCentroActa::actualizar($sesionesCentro->where('centro',$fila->registro),$asignacion['docencias'],$docencia,$docentes,(string)$cabecera->codigo);
                    }
                    $v=$grupo==='centros' ? ['contexto_participacion'=>$request->validate(['texto'=>'required|string|max:6000'])['texto']]
                        : ['nombre'=>$request->validate(['nombre'=>'required|string|max:255'])['nombre'],'descripcion'=>$d['texto'] ?? null];
                    if ($grupo==='practicas' && isset($d['cambiar_lugar'])) {
                        $v['centro_acta_id']=$centroActa;
                        $v['lugar_practica_id']=$d['lugar'] ?? null;
                    }
                    DB::table($tabla)->where('id',$fila->registro)->where('acta_id',$acta)->update($v);
                } else {
                    abort_unless($gestionaAlumnos && $grupo!=='centros',403);
                    $ids=collect($request->validate(['alumnos'=>'required|array|min:1'])['alumnos'])->map(fn($id)=>(int)$id);
                    $delActa=$composicion->get('alumnos',collect())->pluck('registro');
                    abort_unless($ids->diff($delActa)->isEmpty(),422,'Revisa el alumnado del Acta.');
                    $actuales=$matriculas->get($grupo.'-'.$fila->registro,collect())->pluck('alumno_acta_id');
                    $practica=$grupo==='practicas';
                    if ($op==='retirar') {
                        $vinculos=DB::table('v_retiro_participantes_93')->where('acta_id',$acta)->where('grupo',$grupo)
                            ->where('registro',$fila->registro)->whereIn('alumno_acta_id',$ids)->get();
                        if ($ids->diff($vinculos->pluck('alumno_acta_id'))->isNotEmpty()) {
                            throw ValidationException::withMessages(['alumnos'=>'Revisa la selección. Algún alumno ya no figura en esta sesión.']);
                        }
                        DB::table($practica?'alumnos_acta_practicas':'alumnos_acta_actividades_teoricas')->whereIn('id',$vinculos->pluck('vinculo'))
                            ->update(['activo'=>0,'deleted_at'=>now('UTC')]);
                    } else foreach ($ids->diff($actuales) as $id) {
                        $v=['alumno_acta_id'=>$id,'contexto_participacion'=>'Asignación expresa desde la ficha del Acta',
                            'referencia_condiciones'=>$cabecera->codigo.' · '.$fila->nombre];
                        if ($practica) $v['fundamento_registro']='Selección de alumnado de la práctica';
                        $v[$practica?'acta_practica_id':'actividad_teorica_id']=$fila->registro;
                        DB::table($practica?'alumnos_acta_practicas':'alumnos_acta_actividades_teoricas')->insert($v);
                    }
                }
                if ($grupo==='teoria' && in_array($op,['alta','editar'],true) && $request->has('centro_teoria')) {
                    $centro=$request->validate(['centro_teoria'=>'nullable|integer'])['centro_teoria'];
                    if ($centro===null) DB::table('centros_actividad_teorica')->where('actividad_id',$sesion)->delete();
                    else {
                        abort_unless($composicion->get('centros',collect())->contains('registro',$centro),422);
                        DB::table('centros_actividad_teorica')->updateOrInsert(['actividad_id'=>$sesion],['centro_acta_id'=>$centro]);
                    }
                }
                if ($sesion && in_array($op,['alta','editar'],true) && $grupo!=='centros' && isset($d['docente'])
                    && !$docencia->get($grupo.'-'.$sesion,collect())->contains('instructor_id',$d['docente'])) {
                    $practica=$grupo==='practicas';
                    DB::table($practica?'actas_practicas_instructores':'actividades_teoricas_instructores')->insert([
                        ($practica?'acta_practica_id':'actividad_teorica_id')=>$sesion,'instructor_id'=>$d['docente'],
                        'contexto_intervencion'=>'Docencia prevista en la sesión','referencia_condiciones'=>$cabecera->codigo.' · '.($fila->nombre ?? $d['nombre'] ?? $grupo)]);
                }
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'composicion_acta',$op.' · '.$grupo.' · '.($sesion ?? '').' · '.($fila->nombre ?? $d['nombre'] ?? '').(isset($ids) ? ' · alumnos_acta: '.$ids->implode(', ') : ''));
                return redirect()->route('actas.fechas',$ruta)->with('estado','Composición guardada.');
            }
            if ($request->input('accion')==='retirar_fecha') {
                $d=$request->validate(['sello'=>'required|string|size:64','fecha_id'=>'required|integer']);
                abort_unless(hash_equals($sello,$d['sello']),409,'La ficha ha cambiado.');
                $fila=$filas->firstWhere('id',$d['fecha_id']);
                abort_unless($fila && $fila->referencia_contexto==='Planificación inicial' && !$fila->origen_oficial && $fila->hora===null,403);
                if (DB::table('tipos')->where('id',$fila->tipo_fecha_id)->where('codigo','2220000001')->exists() && ($usos->isNotEmpty() || $ficha->estado_codigo!=='2000000001')) {
                    throw ValidationException::withMessages(['fecha_id'=>'El inicio es necesario para este Acta. Puedes rectificar su fecha.']);
                }
                $id=$fila->id;
                $visitadas=[];
                while ($id && !isset($visitadas[$id])) {
                    $visitadas[$id]=true;
                    $q=DB::table('fechas')->where('id',$id)->where('entidad_type','acta')->where('entidad_id',$acta)
                        ->where('tipo_fecha_id',$fila->tipo_fecha_id)->where('referencia_contexto','Planificación inicial');
                    $anterior=(clone $q)->first(['origen_oficial','rectificada_id']);
                    abort_unless($anterior && !$anterior->origen_oficial,409,'Esta fecha tiene un antecedente oficial.');
                    DB::table('v_fechas_organizativas_88')->where('id',$id)->where('entidad_id',$acta)
                        ->where('tipo_fecha_id',$fila->tipo_fecha_id)->update(['activo'=>0,'deleted_at'=>now('UTC')]);
                    abort_unless((clone $q)->where('activo',0)->whereNotNull('deleted_at')->exists(),409,'Esta fecha no admite baja desde planificación.');
                    $id=$anterior->rectificada_id;
                }
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'retirar_fecha_acta','Baja lógica de fecha '.$fila->id);
                return redirect()->route('actas.fechas',$ruta)->with('estado','Fecha retirada.');
            }
            if ($request->input('accion')==='uso') {
                $d=$request->validate(['sello'=>'required|string|size:64','elemento'=>'required|string',
                    'tipo_uso'=>'required|integer','fecha_uso'=>'required|date_format:Y-m-d|after_or_equal:0001-01-01',
                    'inicio_acta'=>'nullable|date_format:Y-m-d|after_or_equal:0001-01-01']);
                abort_unless(hash_equals($sello,$d['sello']),409,'La ficha ha cambiado. Vuelve a abrirla.');
                $elemento=$elementos->first(fn($e)=>$e->entidad.':'.$e->registro===$d['elemento']);
                if (!$elemento || !$tiposUso->contains('id',$d['tipo_uso'])) {
                    throw ValidationException::withMessages(['elemento'=>'Revisa el elemento y el tipo de fecha de su relación.']);
                }
                if (!$tieneInicio) {
                    if (empty($d['inicio_acta'])) {
                        throw ValidationException::withMessages(['inicio_acta'=>'Indica el inicio del Acta para guardar la fecha de uso.']);
                    }
                    $inicio=$opciones->firstWhere('codigo','2220000001');
                    abort_unless($inicio,409,'El tipo Inicio del Acta debe estar disponible.');
                    FechasPreparacionActa::guardar($acta,[$inicio->id=>$d['inicio_acta']]);
                }
                [$anio,$mes,$dia]=array_map('intval',explode('-',$d['fecha_uso']));
                DB::table('fechas')->insert(['entidad_type'=>$elemento->entidad,'entidad_id'=>$elemento->registro,
                    'tipo_fecha_id'=>$d['tipo_uso'],'anio'=>$anio,'mes'=>$mes,'dia'=>$dia,'origen_oficial'=>0,'referencia_contexto'=>'Utilización en el Acta']);
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'fecha_uso_acta','Fecha de utilización: '.$elemento->nombre);
                return redirect()->route('actas.fechas',$ruta)->with('estado','Fecha de utilización guardada.');
            }
            if ($request->input('accion')==='cabecera') {
                $c=$request->validate(['sello'=>'required|string|size:64','referencia'=>'present|nullable|string|max:100',
                    'descripcion'=>'present|nullable|string|max:6000','observaciones'=>'present|nullable|string|max:6000']);
                abort_unless(hash_equals($sello,$c['sello']),409,'La ficha ha cambiado. Ábrela de nuevo.');
                unset($c['sello']);
                try {
                    DB::table('actas')->where('id',$acta)->update($c);
                } catch (\Illuminate\Database\UniqueConstraintViolationException $ex) {
                    throw ValidationException::withMessages(['referencia'=>'Esta referencia ya figura en la empresa.']);
                }
                $this->auditar($actor,$acta,$empresa,$cabecera->codigo,'editar_acta','Actualización de la ficha del Acta');
                return redirect()->route('actas.fechas',$ruta)->with('estado','Ficha guardada.');
            }
            if ($request->input('accion')==='codigo') {
                $c=$request->validate(['sello'=>'required|string','codigo'=>'required|string|max:100']);
                abort_unless(hash_equals($sello,$c['sello']),409,'La ficha ha cambiado. Ábrela de nuevo.');
                try {
                    DB::table('actas')->where('id',$acta)->update(['codigo'=>$c['codigo']]);
                } catch (\Illuminate\Database\UniqueConstraintViolationException $ex) {
                    throw ValidationException::withMessages(['codigo'=>'Este código interno ya figura en la empresa.']);
                }
                $this->auditar($actor,$acta,$empresa,$c['codigo'],'codigo_acta','Código anterior: '.($cabecera->codigo ?? 'sin asignar'));
                return redirect()->route('actas.fechas',$ruta)->with('estado','Código guardado.');
            }
            $d=$request->validate(['sello'=>'required|string|size:64','fecha'=>'required|date_format:Y-m-d|after_or_equal:0001-01-01',
                'descripcion_fecha'=>'nullable|string|max:6000','origen_oficial'=>'nullable|in:0,1','referencia_origen'=>'nullable|required_if:origen_oficial,1|string|max:1000',
                'tipo_referencia_id'=>'exclude_unless:origen_oficial,1|nullable|integer','tipo'=>'required|integer','antecedente'=>'nullable|integer']);
            abort_unless(hash_equals($sello,$d['sello']),409,'Las fechas han cambiado. Vuelve a abrir la ficha.');
            $anterior=isset($d['antecedente']) ? $filas->firstWhere('id',$d['antecedente']) : null;
            if (!$opciones->contains('id',$d['tipo']) || (isset($d['antecedente']) &&
                (!$anterior || (int)$anterior->tipo_fecha_id!==(int)$d['tipo'] || $anterior->referencia_contexto!=='Planificación inicial' ||
                 $anterior->hora!==null))) {
                throw ValidationException::withMessages(['fecha'=>'Selecciona una fecha de planificación disponible.']);
            }
            $claseFuente=$d['tipo_referencia_id'] ?? null;
            if ($claseFuente !== null && !$fuentes->contains('id',$claseFuente)) {
                throw ValidationException::withMessages(['tipo_referencia_id'=>'Selecciona un tipo de referencia vigente.']);
            }
            [$anio,$mes,$dia]=array_map('intval',explode('-',$d['fecha']));
            $fechaId=DB::table('fechas')->insertGetId(['entidad_type'=>'acta','entidad_id'=>$acta,'tipo_fecha_id'=>$d['tipo'],
                'anio'=>$anio,'mes'=>$mes,'dia'=>$dia,'origen_oficial'=>(int)($d['origen_oficial'] ?? 0),'referencia_origen'=>$d['referencia_origen'] ?? null,'referencia_contexto'=>'Planificación inicial','rectificada_id'=>$anterior?->id]+(filled($d['descripcion_fecha'] ?? null) ? ['descripcion'=>$d['descripcion_fecha']] : []));
            if ($claseFuente !== null) {
                DB::table('referencias_fecha_acta')->insert(['fecha_id'=>$fechaId,'tipo_referencia_id'=>$claseFuente]);
            }
            $this->auditar($actor,$acta,$empresa,$cabecera->codigo ?? $ficha->referencia,'fecha_acta','Planificación de fecha');
            return redirect()->route('actas.fechas',$ruta)->with('estado','Fecha guardada.');
        },3);
        if ($request->isMethod('post') && $request->header('X-FAVM-Guardar-Salida')==='1'
            && $respuesta instanceof \Illuminate\Http\RedirectResponse
            && in_array('estado',$request->session()->get('_flash.new',[]),true)
            && !in_array('errors',$request->session()->get('_flash.new',[]),true)) {
            return response()->json(['guardado'=>true]);
        }
        return $respuesta;
    }

    private function cambiarPrincipal($seleccion,$equipo,$docentes,$ficha,$acta,$actor,$cabecera): void
    {
        if (array_key_exists('instructor_id',$seleccion) && (int)$seleccion['instructor_id']!==(int)$equipo->first()?->instructor_id) {
            $id=$seleccion['instructor_id'];
            if ($id && !$docentes->contains('id',$id)) throw ValidationException::withMessages(['instructor_id'=>'Selecciona un instructor de esta empresa.']);
            if (!$id && $ficha->estado_codigo!=='2000000001') throw ValidationException::withMessages(['instructor_id'=>'Selecciona el instructor principal del Acta activa.']);
            DB::table('actas_instructores')->where('acta_id',$acta)->whereIn('id',$equipo->pluck('asignacion'))->update(['activo'=>0]);
            if ($id) {
                $funcion=DB::table('tipos')->where('codigo','2114010001')->where('activo',1)->whereNull('deleted_at')->value('id');
                abort_unless($funcion,409);
                $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                DB::table('actas_instructores')->insert(['acta_id'=>$acta,'instructor_id'=>$id,'funcion_id'=>$funcion,'es_responsable'=>1,
                    'contexto_participacion'=>'Docencia principal','referencia_condiciones'=>'Ficha del Acta','referencia_fuente'=>$usuario.' · '.$cabecera->codigo,'fundamento_registro'=>'Asignación expresa desde la ficha']);
            }
        }
    }

    private function auditar($actor,$acta,$empresa,$codigo,$accion,$fundamento): void
    {
            $tipos=[];
            foreach (['accion_auditoria_id'=>'0110000002','origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigoTipo) {
                $tipos[$campo]=DB::table('tipos')->where('codigo',$codigoTipo)->where('activo',1)->whereNull('deleted_at')->value('id');
                abort_unless($tipos[$campo],409,'Revisa el catálogo de auditoría.');
            }
            $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
            DB::table('auditorias')->insert($tipos+['actor_id'=>$actor,'referencia_actor'=>$usuario,'referencia_elemento'=>'acta:'.$acta,
                'contexto_actuacion'=>$accion,'referencia_origen'=>'actas.web.local','referencia_fuente'=>$usuario.' · '.$codigo,
                'referencia_correlacion'=>(string)Str::uuid(),'referencia_condiciones'=>$empresa,'fundamento_registro'=>$fundamento,'created_at'=>now('UTC')]);
    }
}
