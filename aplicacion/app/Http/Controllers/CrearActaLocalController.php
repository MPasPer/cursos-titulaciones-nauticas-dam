<?php

namespace App\Http\Controllers;

use App\Support\PlantillaActaLocal;
use App\Support\FechasPreparacionActa;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class CrearActaLocalController extends Controller
{
    private function autorizar(Request $request, string $empresa)
    {
        abort_unless(app()->environment('local', 'testing'), 404);
        abort_unless(app()->environment('testing') || config('session.driver') === 'file', 503);
        $actor = $request->session()->get('acceso.usuario');
        if (!$actor) {
            abort(redirect()->route('acceso.formulario'));
        }
        abort_unless(DB::table('v_preparacion_acta_local_39')->where('usuario_id', $actor)
            ->where('empresa', $empresa)->exists(), 403);

        return $actor;
    }

    private function conflictos(int $actor,string $empresa, array $datos): array
    {
        $consulta=DB::table('v_identificadores_acta_90')->selectRaw('1')->where('usuario_id',$actor)->where('empresa',$empresa);
        $errores=[];
        foreach (['codigo'=>'El código interno','referencia'=>'La referencia'] as $campo=>$nombre) {
            if (filled($datos[$campo] ?? null) && (clone $consulta)->where($campo,$datos[$campo])->exists()) {
                $errores[$campo]=$nombre.' ya existe en un Acta de esta empresa.';
            }
        }
        return $errores;
    }

    public function comprobar(Request $request,string $empresa)
    {
        $actor=$this->autorizar($request,$empresa);
        $datos=$request->validate(['codigo'=>'nullable|string|max:100','referencia'=>'nullable|string|max:100']);
        return response()->json(['errores'=>(object)$this->conflictos($actor,$empresa,$datos)])->header('Cache-Control','private, no-store');
    }

    public function __invoke(Request $request, string $empresa)
    {
        $actor=$this->autorizar($request,$empresa);
        $reglas = [
            'estado_inicial'=>'sometimes|in:2000000001',
            'descripcion_inicio'=>'nullable|string|max:6000',
            'instructor_id'=>'nullable|integer|min:1',
            'hitos'=>'sometimes|array|max:200',
            'hitos.*'=>'required|array:tipo,fecha,descripcion',
            'hitos.*.tipo'=>'required|integer|min:1',
            'hitos.*.fecha'=>['nullable','date_format:Y-m-d','after_or_equal:0001-01-01'],
            'hitos.*.descripcion'=>'nullable|string|max:6000',
            'titulo_id' => ['required', 'integer', 'min:1'],
            'plantilla_id' => ['nullable','integer','min:1'],
            'huella' => ['required_with:plantilla_id','nullable','string','size:64'],
            'ejercicio' => ['required', 'integer', 'between:1,9999'],
            'solicitud' => ['required','uuid'],
            'descripcion' => ['nullable','string','max:6000'],
            'observaciones' => ['nullable','string','max:6000'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_acta_id' => ['required','integer','min:1'],
            'codigo' => ['required','string','max:100'],
            'fechas' => ['nullable','array'],
            'fechas.*' => ['nullable','date_format:Y-m-d','after_or_equal:0001-01-01'],
            'motivo' => ['nullable', 'string', 'max:500'],
        ];
        $volver = route('actas.preparar.local', ['empresa' => $empresa]);
        $validacion = validator($request->all(), $reglas);
        if ($validacion->fails()) {
            return redirect($volver)->withErrors($validacion)->withInput();
        }
        $datos = $validacion->validated();
        $token=hash('sha256',$actor.'|'.$empresa.'|'.$datos['solicitud']);
        $previa=DB::table('actas')->where('solicitud_alta',$token)->value('id');
        if ($previa) return redirect()->route('actas.fechas',[$empresa,$previa]);
        $errores=$this->conflictos($actor,$empresa,$datos);
        if ($errores) {
            $yaCreada=DB::table('actas')->where('solicitud_alta',$token)->value('id');
            if ($yaCreada) return redirect()->route('actas.fechas',[$empresa,$yaCreada]);
            return redirect($volver)->withInput()->withErrors($errores);
        }
        try {
            $id = DB::transaction(function () use ($datos, $actor, $empresa) {
                $plantilla = null;
                if (isset($datos['plantilla_id'])) {
                    $plantilla = PlantillaActaLocal::consulta($empresa)->where('id',$datos['plantilla_id'])->sharedLock()->first();
                    if (!$plantilla
                        || !hash_equals(PlantillaActaLocal::huella($plantilla), $datos['huella'])) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'plantilla_id'=>'La plantilla ha cambiado. Vuelve a revisar su propuesta antes de guardar.',
                        ])->redirectTo(route('actas.preparar.local',['empresa'=>$empresa,'modo'=>'plantillas']));
                    }
                }
                $creadas = DB::affectingStatement(<<<'SQL'
INSERT INTO actas (solicitud_alta,descripcion,observaciones,tipo_acta_id,codigo,empresa_id, titulo_id, estado_acta_id, ejercicio_referencia, referencia, nombre, motivo_iniciativa, plantilla_origen_id, procedencia_iniciativa, contexto_condiciones)
SELECT ?, ?, ?, clase.id, ?, e.id, t.id, estado.id, ?, ?, ?, ?, ?, ?, ?
FROM v_preparacion_acta_local_39 permiso
JOIN empresas e ON e.codigo=permiso.empresa AND e.activo=1 AND e.deleted_at IS NULL
LEFT JOIN titulos t ON t.id=? AND t.activo=1 AND t.deleted_at IS NULL
JOIN v_tipos_alta_acta clase ON clase.id=?
JOIN tipos grupo ON grupo.codigo='200000' AND grupo.activo=1 AND grupo.deleted_at IS NULL
JOIN tipos estado ON estado.padre_id=grupo.id AND estado.id=clase.estado_inicial_id
 AND estado.activo=1 AND estado.deleted_at IS NULL
WHERE permiso.usuario_id=? AND permiso.empresa=? AND (? IS NULL OR t.id IS NOT NULL)
SQL, [hash('sha256',$actor.'|'.$empresa.'|'.$datos['solicitud']),$datos['descripcion'] ?? null,$datos['observaciones'] ?? null,$datos['codigo'],$datos['ejercicio'], $datos['referencia'] ?? null, $datos['nombre'], $datos['motivo'] ?? null, $plantilla?->id,
                    $plantilla ? $plantilla->nombre.' · '.$plantilla->referencia_fuente : null, $plantilla?->condiciones_materializacion,
                    $datos['titulo_id'] ?? null, $datos['tipo_acta_id'], $actor, $empresa, $datos['titulo_id'] ?? null]);
                abort_unless($creadas === 1, 409, 'Revisa el título, el estado Borrador y el permiso de empresa.');
                $id = (int) DB::connection()->getPdo()->lastInsertId();
                if (isset($datos['instructor_id'])) {
                    $docente=DB::table('v_instructores_empresa_local_60')->where('empresa',$empresa)->where('id',$datos['instructor_id'])->first(['id']);
                    if (!$docente) throw \Illuminate\Validation\ValidationException::withMessages(['instructor_id'=>'Selecciona un instructor de esta empresa.']);
                    $funcion=DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')->where('t.codigo','2114010001')
                        ->where('g.codigo','211401')->where('g.activo',1)->where('t.activo',1)->whereNull('g.deleted_at')->whereNull('t.deleted_at')->value('t.id');
                    abort_unless($funcion,409,'Revisa el tipo de instructor principal.');
                    $usuario=DB::table('usuarios')->where('id',$actor)->value('username');
                    DB::table('actas_instructores')->insert(['acta_id'=>$id,'instructor_id'=>$docente->id,'funcion_id'=>$funcion,
                        'es_responsable'=>1,'contexto_participacion'=>'Docencia principal','referencia_condiciones'=>'Preparación inicial',
                        'referencia_fuente'=>$usuario.' · '.$datos['codigo'],'fundamento_registro'=>'Asignación expresa al crear el Acta']);
                }
                FechasPreparacionActa::guardar($id,$datos['fechas'] ?? [],$datos['hitos'] ?? [],$datos['descripcion_inicio'] ?? null);
                $tipos = DB::table('tipos as t')->join('tipos as g','g.id','=','t.padre_id')
                    ->whereIn('t.codigo',['0110000001','0113000001','0118000001'])
                    ->where('t.activo',1)->whereNull('t.deleted_at')->where('g.activo',1)->whereNull('g.deleted_at')
                    ->select(['t.id','t.codigo','g.codigo as grupo'])->get()->keyBy('codigo');
                $clasificacion = [];
                foreach (['0110000001'=>'011000','0113000001'=>'011300','0118000001'=>'011800'] as $codigo=>$grupo) {
                    $tipo = $tipos->get($codigo);
                    if (!$tipo || $tipo->grupo !== $grupo) {
                        throw new RuntimeException('Catálogo de auditoría incompleto.');
                    }
                    $clasificacion[] = $tipo->id;
                }
                DB::table('auditorias')->insert([
                    'actor_id'=>$actor, 'referencia_actor'=>DB::table('usuarios')->where('id',$actor)->value('username'),
                    'referencia_elemento'=>'acta:'.$id, 'contexto_actuacion'=>'crear_acta',
                    'referencia_origen'=>'actas.web.local', 'referencia_fuente'=>DB::table('usuarios')->where('id',$actor)->value('username').' · '.$datos['codigo'],
                    'referencia_correlacion'=>(string) Str::uuid(), 'referencia_condiciones'=>'empresa:'.$empresa,
                    'fundamento_registro'=>'Creación del contexto inicial en borrador',
                    'accion_auditoria_id'=>$clasificacion[0], 'origen_auditoria_id'=>$clasificacion[1],
                    'resultado_auditoria_id'=>$clasificacion[2], 'created_at'=>now('UTC'),
                ]);
                return $id;
            }, 3);
        } catch (UniqueConstraintViolationException $error) {
            $previa = DB::table('actas')->where('solicitud_alta',hash('sha256',$actor.'|'.$empresa.'|'.$datos['solicitud']))->value('id');
            if ($previa) {
                return redirect()->route('actas.fechas',['empresa'=>$empresa,'acta'=>$previa]);
            }
            $errores=$this->conflictos($actor,$empresa,$datos);
            if (!$errores) throw $error;
            return redirect($volver)->withInput()->withErrors($errores);
        }
        return redirect()->route('actas.fechas', ['empresa'=>$empresa, 'acta'=>$id])->with('acta_creada', $datos['codigo']);
    }
}
