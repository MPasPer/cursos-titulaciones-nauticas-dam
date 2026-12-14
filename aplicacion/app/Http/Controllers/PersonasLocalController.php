<?php

namespace App\Http\Controllers;

use App\Services\EscritorioCursos;
use App\Services\DatosPersonaLocal;
use App\Services\ContactosPersonaLocal;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class PersonasLocalController extends Controller
{
    private function contexto(Request $request, string $empresa): array
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $usuario = $request->session()->get('acceso.usuario');
        if (!$usuario) {
            abort(redirect()->route('acceso.formulario'));
        }
        $escritorio = app(EscritorioCursos::class);
        abort_unless($escritorio->admitePersonas($escritorio->perfiles($usuario, $empresa), $empresa), 403);
        $empresaId = DB::table('empresas')->where('codigo', $empresa)->where('activo', 1)->whereNull('deleted_at')->value('id');
        abort_unless($empresaId, 404);
        $acta = null;
        if ($request->filled('desde_alumnado')) {
            $id = $request->validate(['desde_alumnado'=>'required|integer|min:1'])['desde_alumnado'];
            $acta = DB::table('v_actas_alumnado_local_61')->where('usuario_id',$usuario)->where('empresa',$empresa)
                ->where('acta_id',$id)->first(['acta_id','referencia','nombre']);
            abort_unless($acta,404);
        } elseif ($request->filled('acta')) {
            $id = $request->validate(['acta'=>'required|integer|min:1'])['acta'];
            $acta = DB::table('v_borradores_actas_local_41')->where('usuario_id', $usuario)
                ->where('empresa', $empresa)->where('acta_id', $id)->first(['acta_id','referencia','nombre']);
            abort_unless($acta, 404);
        }
        return compact('usuario','empresa','empresaId','acta');
    }

    private function fichas(string $empresa)
    {
        return DB::table('v_fichas_persona_local_53 as f')
            ->leftJoin('seguimiento_consultas_local_57 as c','c.solicitud_id','=','f.id')
            ->where('f.empresa',$empresa)->select('f.*','c.estado as estado_consulta','c.resultado','c.resuelta_at');
    }

    private function titularConsulta(string $empresa,int $id)
    {
        $raiz=DB::table('vinculos_consultas_local_73')->where('consulta_id',$id)->value('ficha_id') ?? $id;
        $titular=$this->fichas($empresa)->where('f.id',$raiz)->first();
        abort_unless($titular,404);
        return $titular;
    }

    private function historialConsultas(string $empresa,int $raiz)
    {
        return $this->fichas($empresa)->whereNotNull('c.estado')->where(function ($q) use ($raiz) {
            $q->where('f.id',$raiz)->orWhereIn('f.id',DB::table('vinculos_consultas_local_73')->where('ficha_id',$raiz)->select('consulta_id'));
        })->orderByDesc('f.fecha_solicitud')->orderByDesc('f.id')->get();
    }

    public function indice(Request $request, string $empresa)
    {
        $contexto = $this->contexto($request, $empresa);
        $datos = $request->validate(['seccion'=>'nullable|in:personas,contactos,alumnos,instructores,consultas','buscar'=>'nullable|string|max:100','pendientes'=>'nullable|in:1','estado'=>'nullable|in:pendiente,resuelta']);
        $lista = $this->fichas($empresa);
        $seccion = $datos['seccion'] ?? ($request->hasAny(['estado','pendientes']) ? 'consultas' : 'personas');
        $directorio=in_array($seccion,['personas','alumnos','instructores','contactos'],true);
        if ($directorio) {
            $lista->whereNotNull('f.persona_id')->addSelect([
                'telefono'=>DB::table('telefonos as tel')->leftJoin('tipos as clase','clase.id','=','tel.tipo_telefono_id')
                    ->whereColumn('tel.entidad_id','f.persona_id')->where('tel.entidad_type','persona')
                    ->where('tel.activo',1)->whereNull('tel.deleted_at')
                    ->orderByRaw("CASE WHEN clase.codigo = ? THEN 0 ELSE 1 END", ['1301000001'])->orderBy('tel.id')->limit(1)->select('tel.numero'),
                'codigo_alumno'=>DB::table('alumnos')->whereColumn('id','f.persona_id')->where('activo',1)->whereNull('deleted_at')->select('codigo_alumno')->limit(1),
                'codigo_instructor'=>DB::table('instructores')->whereColumn('id','f.persona_id')->where('activo',1)->whereNull('deleted_at')->select('codigo_instructor')->limit(1),
            ]);
        }
        if ($seccion === 'personas') $lista->whereNotNull('f.persona_id');
        if ($seccion === 'consultas') $lista=\App\Services\ConsultasInformacion::enEmpresa($empresa);
        if ($seccion === 'contactos') $lista->whereIn('f.persona_id',DB::table('v_contactos_empresa_local_63')->where('empresa',$empresa)->select('persona_id'));
        if ($seccion === 'alumnos') $lista->join('alumnos as a','a.id','=','f.persona_id')->where('a.activo',1)->whereNull('a.deleted_at');
        if ($seccion === 'instructores') $lista->whereIn('f.persona_id',DB::table('v_instructores_catalogo_local_63')->where('empresa',$empresa)->select('id'));
        foreach (preg_split('/\s+/u', trim($datos['buscar'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $palabra) {
            $patron = '%'.strtr($palabra, ['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $lista->where(function ($q) use ($patron,$seccion) {
                $campos=$seccion==='consultas' ? ['titular.nombre','titular.primer_apellido','titular.segundo_apellido','f.pendiente','c.resultado'] : ['f.nombre','f.primer_apellido','f.segundo_apellido','f.numero_documento'];
                if ($seccion==='alumnos') $campos[]='a.codigo_alumno';
                foreach ($campos as $campo) {
                    $q->orWhereRaw("$campo LIKE ? ESCAPE '!'", [$patron]);
                }
            });
        }
        if (!empty($datos['pendientes'])) {
            $lista->where(function ($q) {
                $q->whereNull('f.persona_id')->orWhereNull('f.titulo_id')->orWhereNotNull('f.pendiente');
            });
        }
        if (!empty($datos['estado'])) {
            $lista->where('c.estado',$datos['estado'])->orderBy('f.fecha_solicitud');
        }
        $filas = $lista->orderBy('f.primer_apellido')->orderBy('f.nombre')->orderBy('f.id')->simplePaginate(10)->withQueryString();
        $vista=$directorio ? 'personas.directorio' : 'personas.indice';
        return response()->view($vista, $contexto + compact('filas','seccion'))->header('Cache-Control','private, no-store');
    }

    public function alumno(Request $request,string $empresa,int $id)
    {
        $ctx=$this->contexto($request,$empresa);
        $ficha=$this->fichaAlumno($empresa,$id);
        $editar=$request->query('editar');
        if ($editar !== null) {
            abort_unless(in_array($editar,['academico','titulaciones'],true),404);
            return $this->editorAcademico($request,$ctx,$ficha,$editar,false);
        }
        $actas=DB::table('v_actas_alumnado_local_61 as a')->join('alumnos_acta as p','p.acta_id','=','a.acta_id')
            ->where('a.usuario_id',$ctx['usuario'])->where('a.empresa',$empresa)->where('p.alumno_id',$ficha->persona_id)
            ->whereNull('p.deleted_at')->orderByDesc('a.ejercicio_referencia')->orderBy('a.referencia')->orderByDesc('p.id')
            ->get(['a.acta_id','a.nombre','a.referencia','a.ejercicio_referencia','a.estado','p.codigo_expediente','p.activo']);
        $titulos=DB::table('evidencias_persona_local_70 as e')->join('titulos as t','t.id','=','e.titulo_id')
            ->leftJoin('tipos as m','m.id','=','e.metodo_id')->where('e.empresa_id',$ctx['empresaId'])
            ->where('e.alumno_id',$ficha->persona_id)->where('e.persona_id',$ficha->persona_id)
            ->orderBy('t.nombre')->orderByDesc('e.id')->get(['t.nombre','t.abreviatura','m.nombre as metodo','e.referencia','e.contenido_id','e.id']);
        return response()->view('personas.alumno',$ctx+compact('ficha','actas','titulos'))->header('Cache-Control','private, no-store');
    }

    public function titulacionesInstructor(Request $request,string $empresa,int $id)
    {
        $ctx=$this->contexto($request,$empresa);
        $ficha=$this->fichaInstructor($empresa,$id);
        return $this->editorAcademico($request,$ctx,$ficha,'titulaciones',true);
    }

    private function fichaInstructor(string $empresa,int $id)
    {
        $ficha=$this->fichas($empresa)->join('instructores as i','i.id','=','f.persona_id')
            ->where('f.id',$id)->where('i.activo',1)->whereNull('i.deleted_at')->first();
        abort_unless($ficha,404);
        return $ficha;
    }

    private function editorAcademico(Request $request,array $ctx,$ficha,string $editar,bool $instructor)
    {
        if ($editar === 'titulaciones' && !$request->has('evidencia') && !$request->boolean('nueva')) {
            $titulos=$this->titulacionesFicha($ctx,$ficha,$instructor)->join('titulos as t','t.id','=','evidencias_persona_local_70.titulo_id')
                ->orderBy('t.nombre')->orderBy('evidencias_persona_local_70.id')->get(['evidencias_persona_local_70.id','evidencias_persona_local_70.referencia','t.nombre']);
            return response()->view('personas.titulaciones-alumno',$ctx+compact('ficha','titulos','instructor'))->header('Cache-Control','private, no-store');
        }
        $prueba=null;
        $opciones=$metodos=collect();
        if ($editar === 'titulaciones') {
            if ($request->has('evidencia')) {
                $evidencia=$request->validate(['evidencia'=>'required|integer|min:1'])['evidencia'];
                $prueba=$this->titulacionesFicha($ctx,$ficha,$instructor)->where('id',$evidencia)->first();
                abort_unless($prueba,404);
            }
            $opciones=DB::table('titulos')->where('activo',1)->whereNull('deleted_at')->orderBy('nombre')->get(['id','nombre']);
            $metodos=$this->tipos('712500')->get(['t.id','t.nombre']);
        }
        return response()->view('personas.editar-alumno',$ctx+compact('ficha','editar','prueba','opciones','metodos','instructor'))->header('Cache-Control','private, no-store');
    }

    private function fichaAlumno(string $empresa,int $id)
    {
        $ficha=$this->fichas($empresa)->join('alumnos as a','a.id','=','f.persona_id')
            ->where('f.id',$id)->where('a.activo',1)->whereNull('a.deleted_at')
            ->addSelect('a.codigo_alumno','a.observaciones_academicas')->first();
        abort_unless($ficha,404);
        return $ficha;
    }

    private function titulacionesFicha(array $ctx,$ficha,bool $instructor)
    {
        return DB::table('evidencias_persona_local_70')->where('empresa_id',$ctx['empresaId'])
            ->where('persona_id',$ficha->persona_id)->where($instructor ? 'instructor_id' : 'alumno_id',$ficha->persona_id)->whereNotNull('titulo_id');
    }

    public function guardarFichaAcademica(Request $request,string $empresa,int $id,string $seccion,?int $evidencia=null)
    {
        $ctx=$this->contexto($request,$empresa);
        $instructor=$request->routeIs('instructores.guardar');
        $academico=$seccion === 'academico';
        abort_if(($academico && $evidencia !== null) || (!$academico && $evidencia === null),404);
        $reglas=$academico
            ? ['codigo_alumno'=>'present|nullable|string|max:100','observaciones_academicas'=>'present|nullable|string|max:6000']
            : ['titulo_id'=>'required|integer|min:1','metodo_id'=>'required|integer|min:1','referencia'=>'required|string|max:1500'];
        $datos=$request->validate($reglas+['revision'=>'required|integer|min:1']);
        DB::transaction(function () use ($ctx,$id,$academico,$evidencia,$datos,$instructor) {
            $solicitud=DB::table('solicitudes_persona_local_53')->where('empresa_id',$ctx['empresaId'])->where('id',$id);
            $actual=(clone $solicitud)->lockForUpdate()->first();
            abort_unless($actual,404);
            abort_unless(DB::table($instructor ? 'instructores' : 'alumnos')->where('id',$actual->persona_id)->where('activo',1)->whereNull('deleted_at')->lockForUpdate()->first(['id']),404);
            $ficha=$instructor ? $this->fichaInstructor($ctx['empresa'],$id) : $this->fichaAlumno($ctx['empresa'],$id);
            abort_unless((int)$actual->revision === (int)$datos['revision'],409,'La ficha ha cambiado. Vuelve a abrirla.');
            $revision=$actual->revision+1;
            unset($datos['revision']);
            if ($academico) {
                app(DatosPersonaLocal::class)->guardar($ficha->persona_id,$ctx['empresaId'],$datos);
            } else {
                $fila=$this->titulacionesFicha($ctx,$ficha,$instructor)->where('id',$evidencia);
                abort_unless((clone $fila)->lockForUpdate()->first(),404);
                if (!DB::table('titulos')->where('id',$datos['titulo_id'])->where('activo',1)->whereNull('deleted_at')->exists())
                    throw ValidationException::withMessages(['titulo_id'=>'Selecciona un título vigente.']);
                if (!$this->tipos('712500')->where('t.id',$datos['metodo_id'])->exists())
                    throw ValidationException::withMessages(['metodo_id'=>'Selecciona una forma de acreditación vigente.']);
                $fila->update($datos);
            }
            $solicitud->update(['revision'=>$revision]);
            $this->auditar($ctx,$id,'0110000002',$revision,$academico ? 'datos_academicos' : ($instructor ? 'titulacion_instructor' : 'titulacion_alumno'));
        },3);
        if ($instructor) return $this->volverInstructor($request,$empresa,$id,'Titulación guardada.');
        return redirect()->route('alumnos.ficha',[$empresa,$id]+$request->only('buscar','page','acta'))->with('estado','Cambios guardados.');
    }

    private function volverInstructor(Request $request,string $empresa,int $id,string $mensaje)
    {
        $persona=$this->fichas($empresa)->where('f.id',$id)->value('f.persona_id');
        return redirect()->route('docencia.ficha',['empresa'=>$empresa,'persona'=>$persona]+$request->only('vista','buscar','page'))->with('estado',$mensaje);
    }

    private function tipos(string $padre)
    {
        return DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('g.codigo',$padre)
            ->where('g.activo',1)->whereNull('g.deleted_at')->where('t.activo',1)->whereNull('t.deleted_at')
            ->orderBy('t.orden')->orderBy('t.codigo');
    }

    public function ficha(Request $request, string $empresa, ?string $id = null)
    {
        $contexto = $this->contexto($request,$empresa);
        $ficha = $id ? $this->fichas($empresa)->where('id',$id)->first() : null;
        abort_if($id && !$ficha,404);
        $documentos = $this->tipos('120000')->get(['t.id','t.nombre','t.orden','t.codigo']);
        $sexos = $this->tipos('110100')->get(['t.id','t.nombre','t.orden','t.codigo']);
        $titulos = DB::table('titulos')->where('activo',1)->whereNull('deleted_at')->orderBy('nombre')->get()
            ->each(function ($t) {
                $t->nombre=implode(' · ',array_filter([$t->nombre,$t->abreviatura ?? null]));
            });
        $alta = (bool) ($ficha?->persona_id || $request->query('modo') === 'persona');
        $titular=null;
        if ($ficha) {
            $titular=$this->titularConsulta($empresa,$ficha->id);
            if ($request->query('modo')==='consulta') {
                abort_unless($ficha->estado_consulta,404);
                $alta=false;
            }
            if ($titular->id!=$ficha->id && $alta) {
                return redirect()->route('personas.ficha',['empresa'=>$empresa,'id'=>$titular->id,'modo'=>'persona']+$request->only('acta'));
            }
        } elseif ($request->filled('titular')) {
            $origen=$request->validate(['titular'=>'required|integer|min:1'])['titular'];
            $titular=$this->titularConsulta($empresa,$origen);
            abort_if($alta,422);
        }
        $extras = ['alta'=>$alta,'titular'=>$titular,'consultas'=>$titular ? $this->historialConsultas($empresa,$titular->id) : collect()];
        if ($alta) {
            $persona=$ficha?->persona_id;
            $extras['docente']=$persona ? DB::table('instructores')->where('id',$persona)->where('activo',1)->whereNull('deleted_at')->first(['codigo_instructor','observaciones_docentes']) : null;
            $extras['esAlumno']=$persona && DB::table('alumnos')->where('id',$persona)->where('activo',1)->whereNull('deleted_at')->exists();
            $extras['papelAcademico']=$extras['esAlumno'] || $extras['docente'];
            $extras['metodosTitulo']=$this->tipos('712500')->get(['t.id','t.nombre','t.orden','t.codigo']);
            $extras['obtenidos']=$persona ? DB::table('evidencias_persona_local_70 as e')
                ->leftJoin('titulos as t','t.id','=','e.titulo_id')->leftJoin('tipos as m','m.id','=','e.metodo_id')
                ->where('e.persona_id',$persona)->where('e.empresa_id',$contexto['empresaId'])->orderByDesc('e.id')
                ->get(['e.id','e.titulo_id','t.nombre as titulo','m.nombre as metodo','e.referencia','e.contenido_id']) : collect();
            $extras['canales']=$this->tipos('511100')->get(['t.id','t.nombre','t.orden','t.codigo']);
            $extras['canal']=$persona ? DB::table('canales_persona_local_69')->where('persona_id',$persona)->where('empresa_id',$contexto['empresaId'])->first() : null;
            $extras += app(DatosPersonaLocal::class)->consultar($ficha?->persona_id,$contexto['empresaId']);
            foreach (['tiposFecha'=>'222200','prioridades'=>'511200'] as $clave=>$grupo) {
                $extras[$clave]=$this->tipos($grupo)->get(['t.id','t.nombre','t.codigo','t.orden']);
            }
            $extras += app(ContactosPersonaLocal::class)->consultar($ficha?->persona_id,$contexto['empresaId']);
            foreach (ContactosPersonaLocal::MEDIOS as $medio=>[$tabla,$valor,$campo,$grupo]) {
                $extras['catalogos'][$campo] = $this->tipos($grupo)->when($medio==='direccion', fn ($q)=>$q->whereIn('t.id',ContactosPersonaLocal::direccionesPersonales()))->get(['t.id','t.nombre','t.orden','t.codigo']);
            }
        }
        return response()->view($alta ? 'personas.persona' : 'personas.ficha', $extras + $contexto + compact('ficha','documentos','sexos','titulos'))
            ->header('Cache-Control','private, no-store');
    }

    public function evidencia(Request $request,string $empresa,int $id)
    {
        $ctx=$this->contexto($request,$empresa);
        $datos=$request->validate([
            'titulo_id'=>'nullable|required_if:acreditar_titulo,1|required_without:archivo|integer|min:1',
            'metodo_id'=>'nullable|required_with:titulo_id|integer|min:1',
            'referencia'=>'required|string|max:1500','token'=>'required|uuid',
            'archivo'=>'nullable|file|mimetypes:application/pdf,image/jpeg,image/png|max:2048',
        ]);
        if (empty($datos['titulo_id']) && !empty($datos['metodo_id'])) throw ValidationException::withMessages(['titulo_id'=>'Elige el título para indicar su forma de acreditación.']);
        DB::transaction(function () use ($ctx,$id,$datos,$request) {
            $persona=DB::table('solicitudes_persona_local_53')->where('empresa_id',$ctx['empresaId'])->where('id',$id)->lockForUpdate()->value('persona_id');
            abort_unless($persona && $this->fichas($ctx['empresa'])->where('f.id',$id)->exists(),404);
            $alumno=DB::table('alumnos')->where('id',$persona)->where('activo',1)->whereNull('deleted_at')->exists();
            $docente=DB::table('instructores')->where('id',$persona)->where('activo',1)->whereNull('deleted_at')->exists();
            abort_unless($request->input('origen') === 'alumno' ? ($alumno && !empty($datos['titulo_id'])) : ($alumno || $docente),403);
            if ($request->input('origen') === 'instructor') abort_unless($docente && !empty($datos['titulo_id']),403);
            $clave=['empresa_id'=>$ctx['empresaId'],'persona_id'=>$persona,'token'=>$datos['token']];
            if (DB::table('evidencias_persona_local_70')->where($clave)->exists()) return;
            if (isset($datos['titulo_id']) && !DB::table('titulos')->where('id',$datos['titulo_id'])->where('activo',1)->whereNull('deleted_at')->exists())
                throw ValidationException::withMessages(['titulo_id'=>'Selecciona un título vigente.']);
            if (isset($datos['metodo_id']) && !$this->tipos('712500')->where('t.id',$datos['metodo_id'])->exists())
                throw ValidationException::withMessages(['metodo_id'=>'Selecciona una forma de acreditación vigente.']);
            $contenido=null;
            if ($archivo=$request->file('archivo')) {
                $bytes=$archivo->getContent();
                $contenido=DB::table('contenidos_conservados')->insertGetId(['referencia'=>(string)Str::uuid(),
                    'tipo_medio'=>$archivo->getMimeType(),'contenido'=>$bytes,'longitud_bytes'=>strlen($bytes),
                    'algoritmo_huella'=>'sha256','huella'=>hash('sha256',$bytes),'referencia_fuente'=>$datos['referencia'],
                    'fundamento_conservacion'=>'Documento presentado en la ficha académica']);
            }
            $registro=DB::table('evidencias_persona_local_70')->insertGetId($clave+['alumno_id'=>$alumno ? $persona : null,'instructor_id'=>$docente ? $persona : null,'titulo_id'=>$datos['titulo_id'] ?? null,
                'metodo_id'=>$datos['metodo_id'] ?? null,'referencia'=>$datos['referencia'],'contenido_id'=>$contenido,'actor_id'=>$ctx['usuario']]);
            $this->auditar($ctx,$id,'0110000001',$registro,'evidencia_academica');
        },3);
        if ($request->hasFile('archivo')) {
            $fila=DB::table('evidencias_persona_local_70')->where('empresa_id',$ctx['empresaId'])
                ->where('persona_id',$this->fichas($empresa)->where('f.id',$id)->value('f.persona_id'))->where('token',$datos['token'])->first();
            if ($fila && $fila->contenido_id) app(\App\Services\ArchivoDocumental::class)->conservarAnterior($fila);
        }
        if ($request->input('origen') === 'instructor') return $this->volverInstructor($request,$empresa,$id,'Titulación guardada.');
        return redirect()->route($request->input('origen') === 'alumno' ? 'alumnos.ficha' : 'personas.ficha',[$empresa,$id]+$request->only('buscar','page','acta'))->with('estado','Evidencia guardada.');
    }

    public function adjunto(Request $request,string $empresa,int $id,int $evidencia)
    {
        $ctx=$this->contexto($request,$empresa);
        $persona=$this->fichas($empresa)->where('f.id',$id)->value('f.persona_id');
        abort_unless($persona,404);
        $archivo=DB::table('v_adjuntos_persona_local_70')->where('id',$evidencia)->where('empresa_id',$ctx['empresaId'])
            ->where('persona_id',$persona)->first(['tipo_medio','contenido']);
        abort_unless($archivo,404);
        $extension=match($archivo->tipo_medio){'application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png',default=>abort(409)};
        return response($archivo->contenido)->withHeaders(['Content-Type'=>$archivo->tipo_medio,'Cache-Control'=>'private, no-store',
            'X-Content-Type-Options'=>'nosniff','Content-Disposition'=>'attachment; filename="documento-'.$evidencia.'.'.$extension.'"']);
    }

    private function validarDocumento(?string $numero, ?string $tipo): void
    {
        if ($numero === null || !in_array($tipo,['1200000001','1200000002'],true)) return;
        $nie = $tipo === '1200000002';
        $formato = $nie ? '/^[XYZ][0-9]{7}[A-Z]$/D' : '/^[0-9]{8}[A-Z]$/D';
        if (preg_match($formato,$numero)) {
            $cifras = strtr(substr($numero,0,-1), ['X'=>'0','Y'=>'1','Z'=>'2']);
            if ('TRWAGMYFPDXBNJZSQVHLCKE'[(int)$cifras % 23] === substr($numero,-1)) return;
        }
        $ejemplo = $nie ? 'NIE: X1234567L' : 'DNI: 12345678Z';
        throw ValidationException::withMessages(['numero_documento'=>'Revisa el formato y la letra. Ejemplo de '.$ejemplo.'.']);
    }

    private function datosSeguimiento(Request $request): array
    {
        return $request->validate([
            'estado'=>'sometimes|required|in:pendiente,resuelta',
            'resultado'=>'nullable|required_if:estado,resuelta|string|max:4000',
        ], ['resultado.required_if'=>'Escribe la respuesta antes de marcar la consulta como resuelta.']);
    }

    private function aplicarSeguimiento(int $id, array $datos): void
    {
        $tabla = DB::table('seguimiento_consultas_local_57');
        $previo = (clone $tabla)->where('solicitud_id',$id)->first();
        $estado = $datos['estado'] ?? $previo?->estado ?? 'pendiente';
        $resultado = array_key_exists('resultado',$datos) ? $datos['resultado'] : $previo?->resultado;
        if ($estado === 'resuelta' && trim((string)$resultado) === '') {
            throw ValidationException::withMessages(['resultado'=>'Escribe la respuesta antes de marcar la consulta como resuelta.']);
        }
        $fecha = $estado === 'resuelta' ? ($previo?->resuelta_at ?? now('UTC')) : null;
        $tabla->updateOrInsert(['solicitud_id'=>$id], ['estado'=>$estado,'resultado'=>$resultado,'resuelta_at'=>$fecha]);
    }

    public function seguimiento(Request $request, string $empresa, string $id)
    {
        $ctx = $this->contexto($request,$empresa);
        $datos = $this->datosSeguimiento($request);
        $campos = $request->validate(['revision'=>'required|integer|min:1','pendiente'=>'nullable|string|max:2000',
            'titulo_id'=>'sometimes|nullable|integer|min:1','contacto_solicitud'=>'sometimes|nullable|string|max:255']);
        DB::transaction(function () use ($id,$ctx,$datos,$campos) {
            $consulta = DB::table('solicitudes_persona_local_53')->where('empresa_id',$ctx['empresaId'])->where('id',$id);
            $fila = (clone $consulta)->lockForUpdate()->first();
            abort_unless($fila && $this->fichas($ctx['empresa'])->where('f.id',$id)->exists(),404);
            abort_unless($fila->revision == $campos['revision'],409,'La ficha ha cambiado. Vuelve a abrirla.');
            if (isset($campos['titulo_id']) && $campos['titulo_id']!=$fila->titulo_id &&
                !DB::table('titulos')->where('id',$campos['titulo_id'])->where('activo',1)->whereNull('deleted_at')->exists()) {
                throw ValidationException::withMessages(['titulo_id'=>'Elige un título vigente.']);
            }
            $this->aplicarSeguimiento((int)$id,$datos);
            $consulta->update(array_intersect_key($campos,array_flip(['pendiente','contacto_solicitud','titulo_id']))+['revision'=>$fila->revision+1]);
            $this->auditar($ctx,$id,'0110000002',$fila->revision+1,'seguimiento_consulta');
        },3);
        return redirect()->route('personas.ficha',array_filter(['empresa'=>$empresa,'acta'=>$ctx['acta']?->acta_id,'id'=>$id])+$request->only('modo','buscar','estado_lista','page'))
            ->with('estado','Seguimiento de la consulta guardado.');
    }

    public function guardar(Request $request, string $empresa, ?string $id = null)
    {
        $ctx = $this->contexto($request,$empresa);
        $anterior = $id ? $this->fichas($empresa)->where('id',$id)->first() : null;
        abort_if($id && !$anterior,404);
        $vincular=$request->input('titular');
        if ($vincular!==null) {
            $request->validate(['titular'=>'required|integer|min:1']);
            abort_if($id || $request->input('accion')!=='guardar',422);
        }
        if ($id && $request->input('accion')==='identificar') {
            abort_if($this->titularConsulta($empresa,(int)$id)->id!=$id,409,'Abre el alta desde la ficha principal de la persona interesada.');
        }
        $completa = $anterior?->persona_id || $request->input('accion') === 'identificar';
        $identificacion = $completa ? 'required' : 'nullable';
        $d = $request->validate([
            'accion'=>'required|in:guardar,identificar', 'token_alta'=>$id ? 'nullable|uuid' : 'required|uuid',
            'revision'=>$id ? 'required|integer|min:1' : 'nullable',
            'nombre'=>'required|string|max:255', 'primer_apellido'=>[$identificacion,'string','max:255'],
            'segundo_apellido'=>'nullable|string|max:255','numero_documento'=>[$identificacion,'string','max:100'],
            'tipo_documento_id'=>[$identificacion,'integer','min:1'],'sexo_id'=>[$identificacion,'integer','min:1'],
            'titulo_id'=>'nullable|integer|min:1','contacto_solicitud'=>'nullable|string|max:255','pendiente'=>'nullable|string|max:2000',
        ], [
            'primer_apellido.required'=>'Introduce el primer apellido.',
            'tipo_documento_id.required'=>'Selecciona el tipo de documento.',
            'sexo_id.required'=>'Selecciona el sexo registrado.',
            'numero_documento.required'=>'Introduce el número del documento seleccionado.',
            'numero_documento.max'=>'El documento admite hasta 100 caracteres. Ejemplos de formato: DNI 12345678Z y NIE X1234567L.',
        ]);
        if ($completa) {
            $d += $request->validate([
                'sin_segundo_apellido'=>'sometimes|boolean',
                'canal_preferido'=>'nullable|string|max:30','otro_canal'=>'nullable|required_if:canal_preferido,otro|string|max:255',
                'prioridad_id'=>'nullable|integer|min:1','codigo_alumno'=>'nullable|string|max:100',
                'observaciones_academicas'=>'nullable|string|max:6000','fechas_personales'=>'sometimes|array',
                'fechas_personales.*'=>'nullable|date_format:Y-m-d',
                'fecha_tipo'=>'nullable|required_with:fecha_valor|integer|min:1','fecha_valor'=>'nullable|required_with:fecha_tipo|date_format:Y-m-d',
                'guardados'=>'sometimes|array:telefono,correo,direccion',
                'guardados.telefono'=>'sometimes|array',
                'guardados.telefono.*'=>'array:sello,tipo,retirar,numero,extension,observaciones',
                'guardados.telefono.*.retirar'=>'sometimes|boolean','guardados.telefono.*.tipo'=>'sometimes|required|integer|min:1',
                'guardados.telefono.*.sello'=>'required|string|size:64',
                'guardados.telefono.*.numero'=>'nullable|string|max:100|regex:/^\+?[0-9][0-9 ()-]{4,}[0-9]$/D',
                'guardados.telefono.*.extension'=>'nullable|string|max:100',
                'guardados.telefono.*.observaciones'=>'nullable|string|max:6000',
                'guardados.correo'=>'sometimes|array',
                'guardados.correo.*'=>'array:sello,tipo,retirar,email,observaciones',
                'guardados.correo.*.retirar'=>'sometimes|boolean','guardados.correo.*.tipo'=>'sometimes|required|integer|min:1',
                'guardados.correo.*.sello'=>'required|string|size:64',
                'guardados.correo.*.email'=>'nullable|email:rfc|max:320',
                'guardados.correo.*.observaciones'=>'nullable|string|max:6000',
                'guardados.direccion'=>'sometimes|array',
                'guardados.direccion.*'=>'array:sello,tipo,retirar,via,numero,bloque,portal,piso,puerta,codigo_postal,localidad,provincia,pais,referencia_localizacion,observaciones',
                'guardados.direccion.*.retirar'=>'sometimes|boolean','guardados.direccion.*.tipo'=>'sometimes|required|integer|min:1',
                'guardados.direccion.*.sello'=>'required|string|size:64',
                'guardados.direccion.*.via'=>'nullable|string|max:255',
                'guardados.direccion.*.numero'=>'nullable|string|max:100',
                'guardados.direccion.*.bloque'=>'nullable|string|max:100',
                'guardados.direccion.*.portal'=>'nullable|string|max:100',
                'guardados.direccion.*.piso'=>'nullable|string|max:100',
                'guardados.direccion.*.puerta'=>'nullable|string|max:100',
                'guardados.direccion.*.codigo_postal'=>'nullable|string|max:100',
                'guardados.direccion.*.localidad'=>'nullable|string|max:255',
                'guardados.direccion.*.provincia'=>'nullable|string|max:255',
                'guardados.direccion.*.pais'=>'nullable|string|max:255',
                'guardados.direccion.*.referencia_localizacion'=>'nullable|string|max:2000',
                'guardados.direccion.*.observaciones'=>'nullable|string|max:6000',
                'adicionales'=>'sometimes|array:telefono,correo,direccion',
                'adicionales.telefono'=>'sometimes|array',
                'adicionales.telefono.*.valor'=>'nullable|regex:/^\+?[0-9][0-9 ()-]{4,}[0-9]$/D|max:100',
                'adicionales.telefono.*.tipo'=>'nullable|integer|min:1',
                'adicionales.correo'=>'sometimes|array',
                'adicionales.correo.*.valor'=>'nullable|email:rfc|max:320',
                'adicionales.correo.*.tipo'=>'nullable|integer|min:1',
                'adicionales.direccion'=>'sometimes|array',
                'adicionales.direccion.*.valor'=>'nullable|string|max:255',
                'adicionales.direccion.*.tipo'=>'nullable|integer|min:1',
                'dir_bloque'=>'nullable|string|max:100',
                'adicionales.direccion.*.bloque'=>'nullable|string|max:100',
                'dir_portal'=>'nullable|string|max:100',
                'adicionales.direccion.*.portal'=>'nullable|string|max:100',
                'dir_piso'=>'nullable|string|max:100',
                'adicionales.direccion.*.piso'=>'nullable|string|max:100',
                'dir_puerta'=>'nullable|string|max:100',
                'adicionales.direccion.*.puerta'=>'nullable|string|max:100',
                'dir_referencia_localizacion'=>'nullable|string|max:100',
                'adicionales.direccion.*.referencia_localizacion'=>'nullable|string|max:100',
                'adicionales.*.*.notas'=>'nullable|string|max:2000','tel_extension'=>'nullable|string|max:100','adicionales.telefono.*.extension'=>'nullable|string|max:100',
                'adicionales.direccion.*.numero'=>'nullable|string|max:100',
                'adicionales.direccion.*.codigo_postal'=>'nullable|string|max:100',
                'adicionales.direccion.*.localidad'=>'nullable|string|max:100',
                'adicionales.direccion.*.provincia'=>'nullable|string|max:100',
                'adicionales.direccion.*.pais'=>'nullable|string|max:100',

                'observaciones'=>'nullable|string|max:6000',
                'telefono'=>['nullable','string','max:100','regex:/^\+?[0-9][0-9 ()-]{4,}[0-9]$/D'],
                'correo'=>'nullable|email:rfc|max:320','direccion'=>'nullable|string|max:255',
                'tipo_telefono_id'=>'nullable|required_with:telefono|integer|min:1',
                'tipo_email_id'=>'nullable|required_with:correo|integer|min:1',
                'tipo_direccion_id'=>'nullable|required_with:direccion|integer|min:1',
                'dir_numero'=>'nullable|string|max:100','dir_codigo_postal'=>'nullable|string|max:100',
                'dir_localidad'=>'nullable|string|max:255','dir_provincia'=>'nullable|string|max:255','dir_pais'=>'nullable|string|max:255',
                'automatico'=>'required|string|max:100','manual'=>'required|string|max:100',
            ],['guardados.telefono.*.numero.regex'=>'Ejemplo: +34 600 000 000.', 'guardados.correo.*.email.email'=>'Ejemplo: nombre@example.org.', 'adicionales.telefono.*.valor.regex'=>'Ejemplo de teléfono: +34 600 000 000.', 'adicionales.correo.*.valor.email'=>'Ejemplo de correo: nombre@example.org.', 'telefono.regex'=>'Ejemplo de teléfono: +34 600 000 000.','correo.email'=>'Ejemplo de correo: nombre@example.org.',
               'automatico.required'=>'Indica tu preferencia para avisos automáticos.','manual.required'=>'Indica tu preferencia para mensajes manuales.']);
            if (!empty($d['fecha_valor'])) $d['fechas_personales'][$d['fecha_tipo']]=$d['fecha_valor'];
            if (empty($d['segundo_apellido']) === empty($d['sin_segundo_apellido'])) {
                throw ValidationException::withMessages(['segundo_apellido'=>'Introduce el segundo apellido o marca «No tiene segundo apellido».']);
            }
            if (empty($d['direccion']) && array_filter(array_intersect_key($d,array_flip(['dir_numero','dir_codigo_postal','dir_localidad','dir_provincia','dir_pais'])))) {
                throw ValidationException::withMessages(['direccion'=>'Completa la vía para guardar esta dirección.']);
            }
        }
        $seguimiento = $completa ? [] : $this->datosSeguimiento($request);
        try {
            $destino = DB::transaction(function () use ($ctx,$id,$completa,$d,$seguimiento,$vincular) {
                $empresaId = $ctx['empresaId'];
                $existente = DB::table('solicitudes_persona_local_53')->where('empresa_id',$empresaId);
                if ($id) {
                    $solicitud = $existente->where('id',$id)->lockForUpdate()->first();
                    abort_unless($solicitud,404);
                    abort_unless($solicitud->revision == $d['revision'],409,'La ficha ha cambiado. Vuelve a abrirla.');
                } else {
                    $solicitud = null;
                    $previa = $existente->where('token_alta',$d['token_alta'])->value('id');
                    if ($previa) {
                        $this->comprobarReintento((int)$previa,$vincular);
                        return $previa;
                    }
                }
                foreach (['tipo_documento_id'=>'120000','sexo_id'=>'110100'] as $campo=>$grupo) {
                    if (isset($d[$campo]) && !$this->tipos($grupo)->where('t.id',$d[$campo])->exists()) {
                        throw ValidationException::withMessages([$campo=>'Elige un valor vigente del grupo indicado.']);
                    }
                }
                if (isset($d['titulo_id']) && !DB::table('titulos')->where('id',$d['titulo_id'])->where('activo',1)->whereNull('deleted_at')->exists()) {
                    throw ValidationException::withMessages(['titulo_id'=>'El título elegido ya no está disponible.']);
                }
                $tipo = isset($d['tipo_documento_id']) ? $this->tipos('120000')->where('t.id',$d['tipo_documento_id'])->value('t.codigo') : null;
                $numero = $d['numero_documento'] ?? null;
                if ($numero !== null && in_array($tipo,['1200000001','1200000002'],true)) $numero = strtoupper($numero);
                $this->validarDocumento($numero,$tipo);
                $identidad = ['nombre'=>$d['nombre'],'primer_apellido'=>$d['primer_apellido'] ?? null,
                    'segundo_apellido'=>$d['segundo_apellido'] ?? null,'tipo_documento_id'=>$d['tipo_documento_id'] ?? null,
                    'numero_documento'=>$numero,'sexo_id'=>$d['sexo_id'] ?? null];
                if ($vincular!==null) {
                    $titular=$this->titularConsulta($ctx['empresa'],(int)$vincular);
                    abort_unless((int)$titular->id===(int)$vincular,409);
                    foreach (['nombre','primer_apellido','segundo_apellido'] as $campo) $identidad[$campo]=$titular->$campo;
                }
                $persona = $solicitud->persona_id ?? null;
                if ($completa) {
                    $identidad['sin_segundo_apellido'] = !empty($d['sin_segundo_apellido']);
                    $identidad['observaciones'] = $d['observaciones'] ?? null;
                    if ($persona) {
                        $p = DB::table('personas')->where('id',$persona)->where('activo',1)->whereNull('deleted_at');
                        abort_unless((clone $p)->lockForUpdate()->first(['id']),409);
                        $p->update($identidad);
                    } else {
                        $persona = DB::table('personas')->insertGetId($identidad);
                    }
                }
                if ($completa) {
                    app(ContactosPersonaLocal::class)->guardar($persona,$d,$ctx);
                    app(DatosPersonaLocal::class)->guardar($persona,$empresaId,$d);
                    if (array_key_exists('canal_preferido',$d)) {
                        $canal=$d['canal_preferido'];
                        $clave=['persona_id'=>$persona,'empresa_id'=>$empresaId];
                        $tabla=DB::table('canales_persona_local_69');
                        if ($canal===null) $tabla->where($clave)->delete();
                        else {
                            if ($canal!=='otro' && (!ctype_digit($canal) || (!$this->tipos('511100')->where('t.id',$canal)->exists() && (clone $tabla)->where($clave)->value('canal_id')!=$canal))) {
                                throw ValidationException::withMessages(['canal_preferido'=>'Selecciona un canal vigente.']);
                            }
                            $tabla->updateOrInsert($clave,['canal_id'=>$canal==='otro' ? null : (int)$canal,
                                'observaciones'=>$canal==='otro' ? $d['otro_canal'] : null]);
                        }
                    }
                    unset($identidad['sin_segundo_apellido'],$identidad['observaciones']);
                }
                $parcial = $completa ? array_fill_keys(array_keys($identidad),null) : $identidad;
                $parcial['nombre_contacto'] = $parcial['nombre'];
                unset($parcial['nombre']);
                if (!$completa && $solicitud) {
                    foreach (['primer_apellido','segundo_apellido','numero_documento','tipo_documento_id','sexo_id'] as $campo) {
                        if (!array_key_exists($campo,$d)) unset($parcial[$campo]);
                    }
                }
                $fila = $parcial + ['persona_id'=>$persona,'titulo_id'=>$d['titulo_id'] ?? null,
                    'contacto_solicitud'=>$d['contacto_solicitud'] ?? null,'pendiente'=>$d['pendiente'] ?? null,
                    'revision'=>($solicitud->revision ?? 0)+1];
                if ($id) {
                    if ($completa) {
                        foreach (['titulo_id','contacto_solicitud','pendiente'] as $campo) {
                            if (!array_key_exists($campo,$d)) unset($fila[$campo]);
                        }
                    }
                    DB::table('solicitudes_persona_local_53')->where('id',$id)->update($fila);
                    $destino = $id;
                } else {
                    $destino = DB::table('solicitudes_persona_local_53')->insertGetId($fila + ['empresa_id'=>$empresaId,
                        'token_alta'=>$d['token_alta'],'fecha_solicitud'=>now('Europe/Madrid')->toDateString()]);
                }
                if ($vincular!==null) DB::table('vinculos_consultas_local_73')->insert(['ficha_id'=>$vincular,'consulta_id'=>$destino]);
                if (!$completa) $this->aplicarSeguimiento((int)$destino,$seguimiento);
                $this->auditar($ctx,$destino,$id ? '0110000002':'0110000001',$fila['revision']);
                return $destino;
            },3);
        } catch (UniqueConstraintViolationException $error) {
            if (!$id && ($previa = DB::table('solicitudes_persona_local_53')->where('empresa_id',$ctx['empresaId'])
                ->where('token_alta',$d['token_alta'])->value('id'))) {
                $this->comprobarReintento((int)$previa,$vincular);
                $destino = $previa;
            } else {
                $numero = $d['numero_documento'] ?? null;
                $ambito = $this->fichas($empresa)->whereNotNull('persona_id')->where('tipo_documento_id',$d['tipo_documento_id'] ?? null);
                $equivalente = $numero ? $ambito->whereIn('numero_documento',array_unique([$numero,strtoupper($numero)]))->first()?->id : null;
                if ($equivalente) {
                    return back()->withInput()->withErrors(['numero_documento'=>'Ya existe una ficha identificada con este documento. Revisa la coincidencia.'])
                        ->with('persona_equivalente',$equivalente);
                }
                throw ValidationException::withMessages(['numero_documento'=>'Existe una identidad con ese documento. Busca su ficha en la empresa o solicita la revisión de la vinculación.']);
            }
        }
        if (!$id && $completa && $request->query('origen')==='docencia' && !$ctx['acta']) {
            $persona=$this->fichas($empresa)->where('f.id',$destino)->value('f.persona_id');
            return redirect()->route('docencia.ficha',['empresa'=>$empresa,'persona'=>$persona,'vista'=>'alta'])
                ->with('estado','Persona guardada. Completa ahora el alta docente.');
        }
        if ($request->filled('desde_alumnado') && $completa) {
            $persona = $this->fichas($empresa)->where('f.id',$destino)->value('persona_id');
            return redirect()->route('actas.alumnado.local',['empresa'=>$empresa,'acta'=>$ctx['acta']->acta_id,'persona'=>$persona])
                ->with('estado','Ficha guardada. Confirma la incorporación al Acta.');
        }
        return redirect()->route('personas.ficha',array_filter(['empresa'=>$empresa,'id'=>$destino,'acta'=>$ctx['acta']?->acta_id])+ $request->only('seccion','vista','buscar','page','estado_lista','origen')+(!$completa && $request->query('modo')==='consulta' ? ['modo'=>'consulta'] : []))
            ->with('estado','Ficha guardada.');
    }

    private function comprobarReintento(int $consulta,$titular): void
    {
        $anterior=DB::table('vinculos_consultas_local_73')->where('consulta_id',$consulta)->value('ficha_id');
        abort_unless((int)$anterior===(int)$titular,409,'El envío ya pertenece a otra ficha.');
    }

    private function auditar(array $ctx, $id, string $accion, int $revision, string $operacion = 'ficha_persona'): void
    {
        $actor = DB::table('usuarios')->where('id',$ctx['usuario'])->value('username');
        $clasificacion = [];
        foreach (['accion_auditoria_id'=>$accion,'origen_auditoria_id'=>'0113000001','resultado_auditoria_id'=>'0118000001'] as $campo=>$codigo) {
            $valor = $this->tipos(substr($codigo,0,6))->where('t.codigo',$codigo)->value('t.id');
            abort_unless($valor,409,'Revisa el catálogo de auditoría.');
            $clasificacion[$campo] = $valor;
        }
        DB::table('auditorias')->insert($clasificacion + [
            'actor_id'=>$ctx['usuario'],'referencia_actor'=>$actor,'referencia_elemento'=>'solicitud_persona:'.$id,
            'contexto_actuacion'=>$operacion,'referencia_origen'=>'personas.web.local',
            'referencia_fuente'=>trim($actor.' '.($ctx['acta']?->referencia ?? '')),
            'referencia_correlacion'=>(string) Str::uuid(),'referencia_condiciones'=>'empresa:'.$ctx['empresa'],
            'fundamento_registro'=>'Guardado de ficha de Persona. Revisión '.$revision,'created_at'=>now('UTC'),
        ]);
    }
}
